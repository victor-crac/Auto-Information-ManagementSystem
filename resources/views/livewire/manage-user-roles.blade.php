<section class="w-full">

    <flux:heading>Assign Roles to Users</flux:heading>

    @if (session()->has('message'))
        <div class="text-green-600 mb-4">{{ session('message') }}</div>
    @endif

    <div class="mb-4">
        <label class="block mb-1 font-medium text-sm text-gray-700 dark:text-white">Select User:</label>
        <select wire:model.live="selectedUserId" class="w-full border rounded p-2 dark:bg-gray-700 dark:text-white">
            <option value="">-- Choose a user --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
        </select>
    </div>


    @if ($selectedUserId)
        <div class="mb-4">
            <label class="block mb-1 font-medium text-sm text-gray-700 dark:text-white">Assign Roles:</label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                @foreach($roles as $role)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" wire:model.live="selectedRoles" value="{{ $role->name }}" class="rounded">
                        <span class="text-sm text-gray-900 dark:text-white">{{ $role->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <flux:button variant="filled" wire:click="updateUserRoles">
            Update Roles
        </flux:button>
    @endif

</section>
