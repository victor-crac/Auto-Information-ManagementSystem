<section class="w-full">

    <flux:heading>CREATE NEW ROLE</flux:heading>

    <flux:button variant="outline">
        <a href="{{ route('roles.index') }}" class="text-blue-600 hover:underline">
            ← Back to Role List
        </a>
    </flux:button>

    <div class="mt-6 bg-white dark:bg-gray-800 shadow-md sm:rounded-lg p-6">
        <form wire:submit.prevent="createRole" class="space-y-6">
            <div>
                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Role Name
                </label>
                <input type="text" wire:model.live="name"
                       id="name"
                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500
                              focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600
                              dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                       placeholder="Enter role name" required>
                @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                    Assign Permissions
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                    @foreach($permissions as $permission)
                        <label class="flex items-center space-x-2 dark:text-white text-sm">
                            <input type="checkbox" wire:model.live="selectedPermissions" value="{{ $permission->name }}"
                                   class="text-blue-600 focus:ring-blue-500 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                            <span>{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('selectedPermissions') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end space-x-2">
                <flux:button type="submit" icon="circle-stack" variant="filled">
                    Create Role
                </flux:button>
            </div>
        </form>
    </div>
</section>
