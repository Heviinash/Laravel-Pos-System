@extends('layouts.adminstrator.admin')

@section('title', 'Admin Dashboard')

@section('content_header')
    <h1 class="text-center text-primary">Winxbs App - Dashboard</h1>
@endsection

@section('content')
    <div id="success-message" class="alert alert-success">
        <h4>Welcome to Winxbs App</h4>
        <p>You're logged in!</p>
    </div>
@endsection
@section('js')
    <script>
        // Display the success message for 3 seconds, then fade it out
        setTimeout(function() {
            $('#success-message').fadeOut();
        }, 3000); // 3000 milliseconds = 3 seconds
    </script>
@endsection