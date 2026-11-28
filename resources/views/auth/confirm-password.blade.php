@extends('layouts.app')
@section('title', 'Confirm Password')
@section('breadcrumb', 'Confirm Password')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>Confirm it is you<span class="heading-dot">.</span></h1><p>Enter your password to continue.</p></div></div>
<form class="panel form-panel auth-panel" method="post" action="{{ route('password.confirm') }}">@csrf<div class="field"><label for="password">Password</label><input id="password" name="password" type="password"  required autocomplete="current-password" autofocus></div><button class="button" type="submit">Confirm password</button></form>
@endsection
