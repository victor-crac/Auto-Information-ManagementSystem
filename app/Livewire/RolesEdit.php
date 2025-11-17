<?php

namespace App\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesEdit extends Component
{
    public Role $role;
    public $name;
    public $permissions = [];
    public $allPermissions = [];

    public function mount(Role $role)
    {
        $this->role = $role;
        $this->name = $role->name;
        $this->permissions = $role->permissions->pluck('name')->toArray();
        $this->allPermissions = Permission::pluck('name')->toArray();
    }

    public function updateRole()
    {
        $this->validate([
            'name' => 'required|string|unique:roles,name,' . $this->role->id,
            'permissions' => 'array',
        ]);

        $this->role->update(['name' => $this->name]);
        $this->role->syncPermissions($this->permissions);

        session()->flash('message', 'Role updated successfully.');
        return redirect()->route('roles.index');
    }

    public function render()
    {
        return view('livewire.roles-edit');
    }
}
