<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $permissions = Permission::all();

        return view('permissions.index', compact('roles', 'permissions'));
    }

    public function assignRole(Request $request)
    {
        $request->validate([
            'role' => 'required|exists:roles,name',
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::findByName($request->role);
        $role->syncPermissions($request->permissions);

        return redirect()->route('permissions.index')->with('success', 'Permissions assigned to role successfully!');
    }



    public function create()
    {

        $permissions = \Spatie\Permission\Models\Permission::all();

        // Return the view and pass the permissions to it
        return view('permissions.create', compact('permissions'));
    }

    // Store the newly created permission
    public function store(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'permission_name' => 'required|string|max:255|unique:permissions,name',
        ]);

        // Create the new permission
        Permission::create(['name' => $validated['permission_name']]);

        // Redirect back with a success message
        return redirect()->route('permissions.create')->with('success', 'Permission created successfully!');
    }


    public function destroy($id)
    {
        // Find the permission by ID
        $permission = \Spatie\Permission\Models\Permission::findOrFail($id);

        // Delete the permission
        $permission->delete();

        // Redirect back with a success message
        return redirect()->route('permissions.create')->with('success', 'Permission deleted successfully!');
    }


}
