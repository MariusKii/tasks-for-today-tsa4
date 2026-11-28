@extends('layouts.app')
@section('title', 'Register')
@section('breadcrumb', 'Register')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>Make room for progress<span class="heading-dot">.</span></h1><p>Create your account to manage the shared task board.</p></div></div>
<form class="panel form-panel auth-panel" method="post" action="{{ route('register') }}">@csrf<div class="field"><label for="name">Full name</label><input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" autofocus></div><div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"></div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password"  required autocomplete="new-password" minlength="8"></div><div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password"  required autocomplete="new-password"></div><p class="form-note">Use at least 8 characters for your password.</p><div class="form-actions"><button class="button" type="submit">Create account</button><a class="text-link" href="{{ route('login') }}">Already registered?</a></div></form>
@endsection
