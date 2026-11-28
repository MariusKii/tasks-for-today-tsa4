@extends('layouts.app')
@section('title', 'Log In')
@section('breadcrumb', 'Log In')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>Welcome back<span class="heading-dot">.</span></h1><p>Log in to create tasks and keep your schedule moving.</p></div></div>
<form class="panel form-panel auth-panel" method="post" action="{{ route('login') }}">@csrf<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" autofocus></div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password"  required autocomplete="current-password"></div><label class="check-label"><input type="checkbox" name="remember"> Remember me</label><div class="form-actions"><button class="button" type="submit">Log in</button><a class="text-link" href="{{ route('password.request') }}">Forgot password?</a></div><p class="form-note">New here? <a class="text-link" href="{{ route('register') }}">Create an account</a></p></form>
@endsection
