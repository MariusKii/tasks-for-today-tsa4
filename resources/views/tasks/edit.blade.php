@extends('layouts.app')
@section('title', 'Edit Task')
@section('breadcrumb', 'Edit Task')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>Edit your task<span class="heading-dot">.</span></h1><p>Keep your plan up to date.</p></div></div>
<form class="panel form-panel" method="post" action="{{ route('tasks.update', $task) }}">@csrf @method('PUT') @include('tasks._form', ['submitLabel' => 'Save changes'])</form>
@endsection
