@extends('layouts.main')

@section('content')
<h4 class="mb-3">Profile</h4>

<div class="card p-4 mb-3">
    @include('profile.partials.update-profile-information-form')
</div>

<div class="card p-4 mb-3">
    @include('profile.partials.update-password-form')
</div>

<div class="card p-4">
    @include('profile.partials.delete-user-form')
</div>
@endsection