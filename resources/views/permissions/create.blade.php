@extends('layouts.adminstrator.admin')

@section('title', 'Create Permission')

@section('content_header')
    <h1>Create a New Permission</h1>
@stop

@section('content')
    <!-- Tab-like Navigation Buttons -->
    <div class="mb-4">
        <a href="/permissions/create" class="btn btn-primary">
            <i class="fas fa-shield-alt"></i> Manage Permissions
        </a>
        <a href="/roles/manage" class="btn btn-secondary">
            <i class="fas fa-user-tag"></i> Role Permission Assign
        </a>
    </div>

    <div class="row">
        <!-- Permission Creation Form -->
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Create Permission</h3>
                </div>
                <div class="card-body">
                    <form action="/permissions" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="permission_name">Permission Name:</label>
                            <input type="text" name="permission_name" id="permission_name" class="form-control" placeholder="Enter Permission Name" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Create Permission</button>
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

    <!-- Displaying Registered Permissions -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Registered Permissions</h3>
                </div>
                <div class="card-body">
                    @if($permissions->isEmpty())
                        <p class="text-muted">No permissions found.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" style="background-color: #f9f9f9;">
                                <thead>
                                    <tr>
                                        <th>Permission Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($permissions as $permission)
                                        <tr>
                                            <td>{{ $permission->name }}</td>
                                            <td>
                                                <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this permission?')">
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
        /* Styling for Navigation Buttons */
        .btn {
            margin-right: 10px;
        }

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
