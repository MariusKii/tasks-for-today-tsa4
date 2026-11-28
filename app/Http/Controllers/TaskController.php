<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use App\Services\TaskCompletionNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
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

    public function update(TaskRequest $request, Task $task, TaskCompletionNotifier $notifier): RedirectResponse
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
                $notifier->send($saved);
            } catch (Throwable $exception) {
                report($exception);

                return to_route('tasks.show', $saved)->with('warning', 'Task saved, but one or more completion emails could not be sent. Contact the workspace administrator.');
            }
        }

        $message = 'Task updated.';
        if ($completed) {
            $message = config('mail.default') === 'log'
                ? 'Task completed. Completion email recorded in the application logs.'
                : 'Task completed. Completion emails accepted by the mail service.';
        }

        return to_route('tasks.show', $saved)->with('success', $message);
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->is_archived, 404);
        $task->is_archived = true;
        $task->save();

        return to_route('tasks.index')->with('success', 'Task archived. Its record has been preserved.');
    }
}
