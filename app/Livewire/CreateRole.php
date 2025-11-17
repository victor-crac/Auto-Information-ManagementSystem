<?php

namespace App\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateRole extends Component
{
    public $name = '';
    public $selectedPermissions = [];

    protected $rules = [
        'name' => 'required|string|unique:roles,name',
        'selectedPermissions' => 'array'
    ];

    public function createRole()
    {
        $this->validate();

        $role = Role::create(['name' => $this->name]);
        $role->syncPermissions($this->selectedPermissions);

        session()->flash('message', 'Role created successfully.');

        $this->reset(['name', 'selectedPermissions']);
        // $this->emit('roleCreated'); // optional: for refreshing other components
    }

    public function render()
    {
        return view('livewire.create-role', [
            'permissions' => Permission::all()
        ]);
    }

}
