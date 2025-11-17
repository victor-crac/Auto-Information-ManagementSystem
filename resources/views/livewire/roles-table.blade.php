<section class="w-full">

        <flux:heading>ROLES AND PERMISSION</flux:heading>

       <flux:button variant="filled">
            <a href="{{ route('roles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Create Role
            </a>
        </flux:button>
         <br/>
    <div class="flex gap-4 mb-4">
        <input type="text" wire:model.live="search" class="border p-2 w-full" placeholder="Search roles...">
        <select wire:model.live="perPage" class="border p-2">
            <option value="10">10 per page</option>
            <option value="25">25 per page</option>
        </select>
    </div>

    {{-- Table --}}
   <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Role Name
                </th>
                <th scope="col" class="px-6 py-3">
                    Permissions
                </th>
                <th scope="col" class="px-6 py-3 text-right">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse($roles as $role)
                <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ $role->name }}
                    </th>
                    <td class="px-6 py-4 space-x-1">
                        @foreach($role->permissions as $permission)
                            <span class="inline-block bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100 text-xs font-medium px-2.5 py-0.5 rounded">
                                {{ $permission->name }}
                            </span>
                        @endforeach
                    </td>
                   <td class="px-6 py-4 text-right flex justify-end items-center space-x-2">
                <flux:button> <a href="{{ route('roles.edit', $role) }}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                   Edit
                </a>
                </flux:button>
              <flux:button wire:click="confirmDelete({{ $role->id }})" class="font-medium text-red-600 dark:text-red-500 hover:underline">
                  Delete
               </flux:button>
                     </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-gray-500 dark:text-gray-300">
                        No roles found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


    <div class="mt-4">
        {{ $roles->links() }}
    </div>
</section>
