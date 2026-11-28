@extends('layouts.app')
@section('title', 'Reset Password')
@section('breadcrumb', 'Reset Password')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>A fresh start<span class="heading-dot">.</span></h1><p>Enter your email and we will send a password reset link.</p></div></div>
<form class="panel form-panel auth-panel" method="post" action="{{ route('password.email') }}">@csrf<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" autofocus></div><button class="button" type="submit">Send reset link</button></form>
@endsection
