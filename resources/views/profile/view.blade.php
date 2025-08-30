@extends('layouts.adminstrator.admin')

@section('title','Profile')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4>My Profile</h4>
                </div>
                <div class="card-body">
                    <!-- Profile Picture Section -->
                    <div class="text-center mb-4">
                        <i class="fas fa-user-circle fa-5x"></i> <!-- Font Awesome Profile Icon -->
                        <h5 class="mt-3">{{ Auth::user()->name }}</h5>
                        <p class="text-muted">{{ Auth::user()->email }}</p>
                    </div>

                    <!-- Personal Information -->
                    <div class="mb-4">
                        <h5>Personal Information</h5>
                        <ul class="list-group">
                            <li class="list-group-item">
                                <strong>Name:</strong> {{ Auth::user()->name }}
                            </li>
                            <li class="list-group-item">
                                <strong>Email:</strong> {{ Auth::user()->email }}
                            </li>
                        </ul>
                    </div>

                    <!-- Edit Profile Button -->
                    <div class="text-center mb-4">
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                    </div>

                    <!-- Change Password Section -->
                    <div class="mb-4">
                        <h5>Change Password</h5>
                        <p>If you would like to change your password, please click the button below.</p>
                        <a href="{{ route('profile.edit') }}" class="btn btn-warning">
                            <i class="fas fa-lock"></i> Change Password
                        </a>
                    </div>

                    <!-- Delete Account Section -->
                    <div class="text-center">
                        <h5>Delete Account</h5>
                        <p>This will permanently delete your account and all its data. Please proceed with caution.</p>
                        <form method="POST" action="{{ route('profile.destroy') }}" class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash-alt"></i> Delete Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
