@extends('layouts.merchant.merchant')

@section('title', 'Update Profile')

@section('content')
    <div class="container-fluid">
        <!-- Profile Update Form -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Update Profile</h3>
            </div>

            <form method="POST" action="{{ route('merchants.updateProfile') }}" enctype="multipart/form-data" >
                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="form-group text-center">
                        <label for="current_logo">Current Logo</label>
                        <div>
                            @if(auth()->guard('merchant')->user()->merchant_logo)
                                <img src="{{ asset('storage/' . auth()->guard('merchant')->user()->merchant_logo) }}" 
                                     alt="Merchant Logo" 
                                     class="img-fluid rounded" 
                                     style="max-width: 150px; max-height: 150px;">
                            @else
                                <p class="text-muted">No logo uploaded</p>
                            @endif
                        </div>
                    </div>


                    <!-- Name -->
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name" value="{{ old('name', auth()->guard('merchant')->user()->name) }}" required>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email" id="email" value="{{ old('email', auth()->guard('merchant')->user()->email) }}" required>
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone_number">Phone Number</label>
                        <input type="text" class="form-control" name="phone_number" id="phone_number" value="{{ old('phone_number', auth()->guard('merchant')->user()->phone_number) }}">
                    </div>

                    <!-- Address -->
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" name="address" id="address">{{ old('address', auth()->guard('merchant')->user()->address) }}</textarea>
                    </div>

                    <!-- New Password -->
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" class="form-control" name="password" id="password">
                    </div>

                    <!-- Confirm New Password -->
                    <div class="form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input type="password" class="form-control" name="password_confirmation" id="password_confirmation">
                    </div>


                    <div class="form-group">
                        <label for="merchant_logo">Upload New Logo</label>
                        <input type="file" class="form-control-file" name="merchant_logo" id="merchant_logo" accept="image/*">
                        <small class="form-text text-muted">Supported formats: jpeg, png, jpg. Max size: 2MB.</small>
                    </div>



                </div>

                <!-- Card Footer -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
@endsection
