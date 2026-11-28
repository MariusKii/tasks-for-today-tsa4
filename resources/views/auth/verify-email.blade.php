@extends('layouts.app')
@section('title', 'Verify Email')
@section('breadcrumb', 'Verify Email')
@section('content')
<div class="page-heading"><div><div class="eyebrow">YOUR SHARED WORKSPACE</div><h1>Verify your email<span class="heading-dot">.</span></h1><p>Request a verification link for your account.</p></div></div>
<form class="panel form-panel" method="post" action="{{ route('verification.send') }}">@csrf<button class="button" type="submit">Send verification link</button></form>
@endsection
