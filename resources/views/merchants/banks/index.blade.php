@extends('layouts.merchant.merchant')
@section('title', 'Bank Accounts')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container mt-3">
    <!-- Bank Accounts Table -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Bank Accounts List</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('merchants.banks.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Create Bank
            </a>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Bank Name</th>
                        <th>Account Number</th>
                        <th>Branch</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($banks as $bank)
                        <tr>
                            <td>{{ $bank->bank_name }}</td>
                            <td>{{ $bank->bank_account_number }}</td>
                            <td>{{ $bank->bank_branch }}</td>
                            <td class="text-center">
                                <a href="{{ route('merchants.banks.edit', $bank) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('merchants.banks.destroy', $bank) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this bank account?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
