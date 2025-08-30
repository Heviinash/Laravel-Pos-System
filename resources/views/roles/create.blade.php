@extends('layouts.adminstrator.admin')

@section('title', 'Create Role')

@section('content_header')
    <h1>Create a New Role</h1>
@stop

@section('content')
    <div class="row">
        <!-- Role Creation Form -->
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Create Role</h3>
                </div>
                <div class="card-body">
                    <form action="/roles" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="role_name">Role Name:</label>
                            <input type="text" name="role_name" id="role_name" class="form-control" placeholder="Enter Role Name" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Create Role</button>
                    </form>

                    @if(session('success'))
                        <div class="alert alert-success mt-3">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Displaying Registered Roles Below the Form -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Registered Roles</h3>
                </div>
                <div class="card-body">
                    @if($roles->isEmpty())
                        <p class="text-muted">No roles found.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" style="background-color: #f9f9f9;">
                                <thead>
                                    <tr>
                                        <th>Role Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td>{{ $role->name }}</td>
                                            <td>
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this role?')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

@push('css')
    <style>
        /* Ensure the form is well-spaced and aligned */
        .content-wrapper {
            min-height: 100vh;
        }

        .card-body {
            padding: 20px;
        }

        .btn-block {
            width: 100%;
        }

        .table-responsive {
            max-height: 300px;
            overflow-y: auto;
        }

        .table {
            background-color: #ffffff;
        }

        .alert {
            margin-top: 20px;
        }

        .table th, .table td {
            padding: 10px;
        }

        /* Make the form input fields look more compact */
        .form-group label {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .form-control {
            font-size: 14px;
            padding: 10px;
        }

        .card-header {
            background-color: #f4f6f9;
            font-weight: bold;
        }

    </style>
@endpush
