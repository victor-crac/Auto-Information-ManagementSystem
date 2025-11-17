<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class RolesTable extends Component
{
      use WithPagination;

    public $search = '';
    public $perPage = 10;

    public function updatingSearch() {
        $this->resetPage();
    }

    public function confirmDelete($roleId)
    {
        Role::findOrFail($roleId)->delete();
        session()->flash('message', 'Role deleted.');
    }

    public function render()
    {
       $roles = Role::with('permissions')
            ->where('name', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);

        return view('livewire.roles-table', [
            'roles' => $roles
        ]);

    }


}
