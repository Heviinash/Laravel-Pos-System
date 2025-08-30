@extends('layouts.merchant.merchant')
@section('title', 'Stock Activities Log')

@section('content')
    <div class="container">

        <h1>
            Stock Activities Log
        </h1>
        <!-- Check if there are stock activities -->
        @if($activities->isEmpty())
            <p>No stock activities found.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Quantity</th>
                        <th>Unit Cost</th>
                        <th>Stock Entry product</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($activities as $activity)
                    <tr>
                        <td>{{ $activity->action }}</td>
                        <td>{{ $activity->quantity }}</td>
                        <td>RM {{ $activity->unit_cost }}</td>
                        <td>{{ $activity->stockEntry->product->short_name }}</td> <!-- Display the product name -->
                        <td>{{ $activity->created_at->format('Y-m-d H:i:s') }}</td> <!-- Display the created_at field -->
                    </tr>
                @endforeach

                </tbody>
            </table>
        @endif
    </div>
@endsection
