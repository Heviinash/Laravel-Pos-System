@extends('layouts.adminstrator.admin')

@section('title', 'Roles and Permissions')

@section('content_header')
    <h1>Roles and Permissions</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Roles and Permissions</h3>
        </div>
        <div class="card-body">
            @if($roles->isEmpty())
                <p>No roles found.</p>
            @else
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Permissions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td>{{ $role->name }}</td>
                                <td>
                                    @if($role->permissions->isEmpty())
                                        <span class="badge badge-danger">No permissions assigned</span>
                                    @else
                                        @foreach($role->permissions as $permission)
                                            <span class="badge badge-success">{{ $permission->name }}</span>
                                        @endforeach
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@stop
