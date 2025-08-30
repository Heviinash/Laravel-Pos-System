
@extends('layouts.merchant.merchant')
@section('title','Credit Sales Report')
@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg" style="margin-top: -30px;">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Generate Credit Sales Report</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('credit.sales.report.generate') }}" method="POST">
                            @csrf


                            <div class="form-group">
                                <label for="customer_name" class="font-weight-semibold">Select Customer:</label>
                                <select id="customer_name" name="customer_name" class="form-control" required>
                                    <option value="" disabled selected>Select a customer</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer }}">{{ $customer }}</option>
                                    @endforeach
                                </select>
                            </div>


                            <!-- Date Range Inputs -->
                            <div class="form-group">
                                <label for="start_date" class="font-weight-semibold">Start Date:</label>
                                <input type="date" id="start_date" name="start_date" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="end_date" class="font-weight-semibold">End Date:</label>
                                <input type="date" id="end_date" name="end_date" class="form-control" required>
                            </div>

                            <!-- Report Type Selection -->
                            <div class="form-group">
                                <label for="report_type" class="font-weight-semibold">Report Type:</label>
                                <select id="report_type" name="report_type" class="form-control" required>
                                    <option value="summary">Summary Report</option>
                                    <option value="detailed">Detailed Report</option>
                                </select>
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-success btn-lg btn-block">
                                    <strong>Generate Report</strong>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-bottom: 2px solid #ddd;
        }

        .card-body {
            padding: 35px;
        }

        .form-group label {
            font-weight: 600;
            font-size: 1rem;
        }

        .form-group input, .form-group select {
            border-radius: 8px;
            padding: 10px;
            font-size: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            font-size: 1.1rem;
            padding: 12px;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .btn-lg {
            font-size: 1.2rem;
            padding: 15px;
        }

        .container {
            max-width: 100%;
        }

        .card-header h4 {
            font-size: 1.5rem;
            font-weight: bold;
        }
    </style>
@endsection
