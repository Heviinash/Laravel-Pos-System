<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;


class RoleController extends Controller
{
    public function create()
    {
        // Fetch all roles from the database
        $roles = Role::all();

        // Pass roles to the view
        return view('roles.create', compact('roles'));
    }

    public function store(Request $request)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'role_name' => 'required|string|max:255|unique:roles,name',
        ]);
        
        // Create the new role
        Role::create(['name' => $validated['role_name']]);

        // Redirect back with a success message
        return redirect()->route('roles.create')->with('success', 'Role created successfully!');
    }

    // Method to delete a role
    public function destroy($id)
    {
        // Find the role by ID
        $role = Role::findOrFail($id);

        // Delete the role
        $role->delete();

        // Redirect back with a success message
        return redirect()->route('roles.create')->with('success', 'Role deleted successfully!');
    }

    public function showRolesWithPermissions()
    {
        // Fetch all roles with their permissions
        $roles = Role::with('permissions')->get();

        // Pass roles to the view
        return view('roles.permissions', compact('roles'));
    }

    public function manageRolesPermissions()
    {
        // Fetch all roles with their permissions
        $roles = \Spatie\Permission\Models\Role::with('permissions')->get();

        // Fetch all permissions
        $permissions = \Spatie\Permission\Models\Permission::all();

        // Pass data to the view
        return view('roles.manage', compact('roles', 'permissions'));
    }

    public function assignPermissions(Request $request)
    {
        $validated = $request->validate([
            'role' => 'required|exists:roles,name',
            'permissions' => 'array',
        ]);

        $role = \Spatie\Permission\Models\Role::findByName($validated['role']);

        // Sync permissions with the role
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('roles.manage')->with('success', 'Permissions assigned successfully!');
    }
    public function removePermission(Request $request)
    {
        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permission_id' => 'required|exists:permissions,id',
        ]);

        $role = \Spatie\Permission\Models\Role::findOrFail($validated['role_id']);
        $permission = \Spatie\Permission\Models\Permission::findOrFail($validated['permission_id']);

        // Remove the specific permission from the role
        $role->revokePermissionTo($permission);

        return redirect()->route('roles.manage')->with('success', 'Permission removed successfully!');
    }

}
