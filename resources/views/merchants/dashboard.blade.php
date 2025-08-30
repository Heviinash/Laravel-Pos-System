
<!--- Remember any merchant related interface need to extends layouts --->
<!--- look under layouts folder --->


@extends('layouts.merchant.merchant')

@section('title', 'Merchant Dashboard')



@section('content')
<div id="welcome-message" class="alert alert-info">
    <strong>Welcome, {{ Auth::user()->name }}!</strong>
</div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Welcome to the Merchant Dashboard</h3>
                </div>
                <div class="card-body">
                    <p>Your dashboard is now ready. Here you can manage your products, orders, and settings.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Hide the welcome message after 5 seconds
        setTimeout(function() {
            document.getElementById('welcome-message').style.display = 'none';
        }, 5000);
    </script>
@stop



