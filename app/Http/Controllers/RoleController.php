<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;

class RoleController extends Controller
{
    //

    // public function createIndex():View
    // {
    //      $permissions = Permission::all();

    //      return view('roles.create', compact('permissions'));
    // }

    public function store(Request $request):RedirectResponse
    {
        $validated = $request->validate([
        'name' => ['required', 'string', 'unique:roles,name'],
        'permissions' => ['array', 'nullable'],
        'permissions.*' => ['exists:permissions,name'],
    ]);

    $role = Role::create(['name' => $validated['name']]);

    if (!empty($validated['permissions'])) {
        $role->syncPermissions($validated['permissions']);
    }

    return redirect()->route('roles.index')->with('success', 'Role created successfully.');


    }

    public function edit(Role $role):View
    {
        $permissions = Permission::all();
    $rolePermissions = $role->permissions->pluck('name')->toArray();

    return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }


    public function update(Request $request, Role $role):RedirectResponse
    {
        $validated = $request->validate([
        'name' => ['required', 'string', Rule::unique('roles', 'name')->ignore($role->id)],
        'permissions' => ['array', 'nullable'],
        'permissions.*' => ['exists:permissions,name'],
    ]);

    $role->update(['name' => $validated['name']]);

    $role->syncPermissions($validated['permissions'] ?? []);

    return redirect()->route('roles.index')->with('success', 'Role updated successfully.');

    }


   }
