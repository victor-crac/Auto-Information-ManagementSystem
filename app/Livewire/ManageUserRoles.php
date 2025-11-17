<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;


class ManageUserRoles extends Component


   {
    public $selectedUserId;
    public $selectedRoles = [];

    public function updatedSelectedUserId()
    {
        $user = User::find($this->selectedUserId);
        $this->selectedRoles = $user ? $user->roles->pluck('name')->toArray() : [];
    }

    public function updateUserRoles()
    {
        $this->validate([
            'selectedUserId' => 'required|exists:users,id',
            'selectedRoles' => 'array',
        ]);

        $user = User::findOrFail($this->selectedUserId);
        $user->syncRoles($this->selectedRoles);

        session()->flash('message', 'Roles updated successfully.');
    }

    public function render()
    {
        return view('livewire.manage-user-roles', [
            'users' => User::all(),
            'roles' => Role::all(),
        ]);
    }
}
