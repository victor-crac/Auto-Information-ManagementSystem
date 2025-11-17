<div class="max-w-2xl mx-auto py-8">
    <h2 class="text-2xl font-bold mb-4">Edit Role: {{ $role->name }}</h2>

    @if (session()->has('message'))
        <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="updateRole" class="space-y-6">
        <div>
            <label class="block mb-1 font-medium">Role Name</label>
            <input type="text" wire:model="name" class="w-full p-2 border rounded" />
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block mb-2 font-medium">Permissions</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                @foreach ($allPermissions as $permission)
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="permissions" value="{{ $permission }}" class="mr-2">
                        {{ $permission }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Update Role
            </button>
            <a href="{{ route('roles.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
