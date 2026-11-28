<?php

namespace App\Services;

use App\Mail\TaskCompleted;
use App\Models\Task;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class TaskCompletionNotifier
{
    public function send(Task $task): void
    {
        $configured = config('tasks.completion_recipients', []);
        if ($configured === []) {
            $configured = [config('tasks.completion_recipient')];
        }
        $recipients = array_values(array_unique(array_map(
            fn ($address) => strtolower(trim((string) $address)),
            $configured,
        )));
        // Validate the whole list before sending any notification.
        if ($recipients === [] || array_any($recipients, fn ($address) => ! filter_var($address, FILTER_VALIDATE_EMAIL))) {
            throw new InvalidArgumentException('Configure valid task completion recipient addresses.');
        }
        foreach ($recipients as $recipient) {
            // Separate messages keep the other recipients' addresses private.
            Mail::to($recipient)->send(new TaskCompleted($task));
        }
    }
}
