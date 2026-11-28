<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Mail\TaskCompleted;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::active()->orderBy('task_date')->orderBy('id')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function show(Task $task): View
    {
        abort_if($task->is_archived, 404);

        return view('tasks.show', compact('task'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $task = $request->user()->tasks()->create($request->validated());

        return to_route('tasks.show', $task)->with('success', 'Task created.');
    }

    public function edit(Task $task): View
    {
        abort_if($task->is_archived, 404);

        return view('tasks.edit', compact('task'));
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        // Read the current status under a row lock to avoid duplicate transition emails.
        [$saved, $completed] = DB::transaction(function () use ($request, $task) {
            $current = Task::lockForUpdate()->findOrFail($task->id);
            abort_if($current->is_archived, 404);
            $previous = $current->status;
            $current->update($request->validated());

            return [$current, $previous !== 'done' && $current->status === 'done'];
        }, 3);
        if ($completed) {
            try {
                Mail::to(config('tasks.completion_recipient'))->send(new TaskCompleted($saved));
            } catch (Throwable $exception) {
                report($exception);

                return to_route('tasks.show', $saved)->with('warning', 'Task saved, but its completion email could not be sent. Contact the workspace administrator.');
            }
        }

        return to_route('tasks.show', $saved)->with('success', $completed ? 'Task completed. Notification sent to the configured mail transport.' : 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->is_archived, 404);
        $task->is_archived = true;
        $task->save();

        return to_route('tasks.index')->with('success', 'Task archived. Its record has been preserved.');
    }
}
