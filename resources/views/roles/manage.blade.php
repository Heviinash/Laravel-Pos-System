@extends('layouts.adminstrator.admin')

@section('title', 'Manage Roles & Permissions')

@section('content_header')
    <h1>Manage Roles & Permissions</h1>
@stop

@section('content')
    <!-- Tab-like Navigation Buttons -->
    <div class="mb-4">
        <a href="/permissions/create" class="btn btn-secondary">
            <i class="fas fa-shield-alt"></i> Manage Permissions
        </a>
        <a href="/roles/manage" class="btn btn-primary">
            <i class="fas fa-user-tag"></i> Role Permission Assign
        </a>
    </div>

    <!-- Form to Assign Permissions to Roles -->
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Assign Permissions to Roles</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('permissions.assign') }}" method="POST">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="role" class="font-weight-bold">Select Role:</label>
                            <select name="role" id="role" class="form-control" required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="permissions" class="font-weight-bold">Select Permissions:</label>
                            <div class="border p-3 rounded" style="background-color: #f8f9fa;">
                                @foreach($permissions as $permission)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="permission-{{ $permission->id }}">
                                        <label class="form-check-label" for="permission-{{ $permission->id }}">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block mt-4">Assign Permissions</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Roles with Permissions Table -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title">Roles & Their Permissions</h3>
                </div>
                <div class="card-body">
                    @if($roles->isEmpty())
                        <p>No roles found.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="text-center">Role</th>
                                        <th class="text-center">Permissions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        <tr>
                                            <td class="text-center align-middle">
                                                <strong>{{ $role->name }}</strong>
                                            </td>
                                            <td>
                                                @if($role->permissions->isEmpty())
                                                    <span class="text-muted">No permissions assigned.</span>
                                                @else
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach($role->permissions as $permission)
                                                            <li class="d-flex justify-content-between align-items-center mb-2">
                                                                <span>{{ $permission->name }}</span>
                                                                <form action="{{ route('permissions.remove') }}" method="POST" class="d-inline-block">
                                                                    @csrf
                                                                    <input type="hidden" name="role_id" value="{{ $role->id }}">
                                                                    <input type="hidden" name="permission_id" value="{{ $permission->id }}">
                                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this permission?')">
                                                                        Remove
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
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
