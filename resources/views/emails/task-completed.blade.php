<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Task completed</title></head>
<body style="font-family:Arial,sans-serif;color:#20243b;line-height:1.7;padding:32px;background:#f7f8fc">
<div style="max-width:560px;margin:auto;background:white;padding:32px;border-radius:16px">
<p style="color:#5145cd">TASKS FOR TODAY</p><h1>A task is complete.</h1>
<p><strong>{{ $task->title }}</strong> has been marked as done.</p>
<p>Scheduled date: {{ $task->task_date->format('F j, Y') }}<br>Status: Done</p>
<p><a href="{{ route('tasks.show', $task) }}">View task details</a></p>
<p>One step further along. Keep up the progress.</p></div></body></html>
