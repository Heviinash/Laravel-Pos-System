<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    // Method to display all users
    public function index()
    {
        // Retrieve all users from the database
        $users = User::all(); 

        // Return a view to display the users
        return view('users.index', compact('users'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully');
    }

    public function create()
    {
        // Get all roles (if needed for assigning roles to the user)
        $roles = \Spatie\Permission\Models\Role::all(); 

        // Return a view for creating a new user
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'required|array',  // Make sure to pass roles
        ]);

        // Create a new user
        $user = new \App\Models\User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);  // Hash the password
        $user->save();

        // Assign roles to the user
        $user->assignRole($request->roles);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit($id)
    {
        // Get the user to edit
        


        $user = User::findOrFail($id);
        $roles = Role::all();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validate the request
        $validated = $request->validate([
            'role' => 'required|exists:roles,id', // Ensure a valid role ID is passed
        ]);

        // Find the role name using the role ID
        $roleName = Role::findOrFail($request->role)->name;

        // Assign the role by name
        $user->syncRoles([$roleName]);

        return redirect()->route('users.index')->with('success', 'User role updated successfully.');
    }




}
