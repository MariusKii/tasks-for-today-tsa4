@extends('layouts.app')
@section('title', 'Group Profile')
@section('breadcrumb', 'Profile')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">THE TEAM BEHIND THE PLAN</div>
        <h1>Group Profile<span class="heading-dot">.</span></h1>
        <p>Meet the team behind Tasks for Today.</p>
    </div>
</div>
@if($user)
<section class="profile-card panel" aria-labelledby="profile-name">
    <div class="profile-cover"><span>OUR WORKSPACE PROFILE</span><x-icon name="spark" size="50"/></div>
    <div class="profile-body">
        <div class="profile-avatar" aria-hidden="true">{{ Str::of($user->full_name)->explode(' ')->filter()->take(2)->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))->implode('') }}</div>
        <div class="profile-intro"><h2 id="profile-name">{{ $user->full_name }}</h2><p>Workspace profile</p></div>
        <div class="profile-details">
            <div><span><x-icon name="user" size="18"/> Group name</span><strong>{{ $user->full_name }}</strong></div>
            <div><span><x-icon name="code" size="18"/> Username</span><strong>{{ $user->username }}</strong></div>
            <div><span><x-icon name="mail" size="18"/> Public email</span><strong>{{ $user->email }}</strong></div>
        </div>
        @if($user->members)
        <section class="group-members" aria-labelledby="members-title">
            <div class="members-heading"><h2 id="members-title">Group members</h2><p>Project responsibilities</p></div>
            <dl class="member-list">
                @foreach($user->members as $member)
                <div class="member-row"><dt>{{ $member['name'] }}</dt><dd>{{ $member['role'] }}</dd></div>
                @endforeach
            </dl>
        </section>
        @endif
    </div>
</section>
@else
<section class="panel"><div class="empty-state"><span class="empty-icon"><x-icon name="user" size="30"/></span><h2>No profile available yet</h2><p>Your profile will appear here once it has been added to the database.</p></div></section>
@endif
@endsection
