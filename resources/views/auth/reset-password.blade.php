@extends('layouts.app')
@section('title', 'Reset Password')
@section('breadcrumb', 'Reset Password')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>Choose a new password<span class="heading-dot">.</span></h1><p>Secure your account with a fresh password.</p></div></div>
<form class="panel form-panel auth-panel" method="post" action="{{ route('password.store') }}">@csrf<input type="hidden" name="token" value="{{ $request->route('token') }}"><div class="field"><label for="email">Email address</label><input type="email" name="email" id="email" value="{{ old('email', $request->email) }}" required autocomplete="username"></div><div class="field"><label for="password">New password</label><input id="password" name="password" type="password"  required autocomplete="new-password"></div><div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password"  required autocomplete="new-password"></div><button class="button" type="submit">Reset password</button></form>
@endsection
