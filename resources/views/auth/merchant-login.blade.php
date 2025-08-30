@extends('layouts.merchant.login')

@section('title', 'Merchant Login')

@section('content')
    <h2 class="text-center mb-4">Merchant Login</h2>


    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Login Form -->
    <form method="POST" action="{{ route('merchants.login') }}">
        @csrf

        <!-- Email Input -->
        <div class="form-group mb-3">
            <label for="email" class="form-label">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                class="form-control @error('email') is-invalid @enderror" 
                value="{{ old('email') }}" 
                required 
                autofocus>
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password Input -->
        <div class="form-group mb-3">
            <label for="password" class="form-label">Password</label>
            <input 
                type="password" 
                name="password" 
                id="password" 
                class="form-control @error('password') is-invalid @enderror" 
                required>
            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Remember Me Checkbox -->
        <div class="form-group form-check mb-4">
            <input 
                type="checkbox" 
                name="remember" 
                id="remember" 
                class="form-check-input" 
                {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Remember Me</label>
        </div>

        <!-- Submit Button -->
        <div class="text-center mb-3">
            <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>
        </div>
    </form>

    <!-- Additional Links -->
    <div class="text-center">
        <p class="mb-0">Not a member? <a href="{{ url('/merchant/register') }}" class="text-primary">Register here</a></p>
    </div>
@endsection
