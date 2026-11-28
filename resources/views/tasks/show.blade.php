@extends('layouts.app')
@section('title', 'Task Details')
@section('breadcrumb', 'Task Details')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>Task details<span class="heading-dot">.</span></h1><p>A little clarity for your next step.</p></div></div>
<section class="panel form-panel"><span class="badge {{ $task->status === 'done' ? 'badge-completed' : 'badge-pending' }}">{{ ucfirst($task->status) }}</span><h2 class="detail-title">{{ $task->title }}</h2><p>Scheduled for {{ $task->task_date->format('l, F j, Y') }}</p><div class="form-actions"><a class="button secondary" href="{{ route('tasks.index') }}">All tasks</a>@auth<a class="button" href="{{ route('tasks.edit', $task) }}">Edit task</a>@if($task->status !== 'done')<form method="post" action="{{ route('tasks.update', $task) }}">@csrf @method('PUT')<input type="hidden" name="title" value="{{ $task->title }}"><input type="hidden" name="task_date" value="{{ $task->task_date->toDateString() }}"><input type="hidden" name="status" value="done"><button class="button" type="submit">Mark as done</button></form>@endif @endauth</div></section>
@auth<details class="panel archive-panel"><summary>Archive this task</summary><p>It will leave the public schedule. Its database record will be preserved.</p><form method="post" action="{{ route('tasks.destroy', $task) }}">@csrf @method('DELETE')<button class="button danger" type="submit">Confirm archive</button></form></details>@endauth
@endsection
