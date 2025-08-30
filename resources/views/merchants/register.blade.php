@extends('layouts.merchant.register')

@section('title', 'Merchant Registration')

@section('content')
    <h2 class="text-center mb-4">Merchant Registration</h2>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('merchants.store') }}">
        @csrf

        <div class="form-group mb-3">
            <label for="name" class="form-label">Merchant Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
            @error('name') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
            @error('email') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="phone_number" class="form-label">Phone Number</label>
            <input type="text" name="phone_number" id="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
            @error('phone_number') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$" 
                   title="Password must be at least 8 characters long, include an uppercase letter, a lowercase letter, a number, and a special character.">
            @error('password') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea name="address" id="address" class="form-control">{{ old('address') }}</textarea>
            @error('address') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="text-center mb-3">
            <button type="submit" class="btn btn-primary btn-lg w-100">Register</button>
        </div>
    </form>

    <div class="text-center">
        <p class="mb-0">Already a member? <a href="{{ url('/merchant/login') }}" class="text-primary">Login here</a></p>
    </div>
@endsection
