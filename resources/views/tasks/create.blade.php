@extends('layouts.app')
@section('title', 'Create Task')
@section('breadcrumb', 'Create Task')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>Create a task<span class="heading-dot">.</span></h1><p>Give your next step a name and a date.</p></div></div>
<form class="panel form-panel" method="post" action="{{ route('tasks.store') }}">@csrf @include('tasks._form', ['submitLabel' => 'Create task'])</form>
@endsection
