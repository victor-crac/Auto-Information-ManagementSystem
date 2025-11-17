<div class="pt-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-6 sm:p-8 rounded-lg shadow-md dark:shadow-xl transition-colors duration-200">
        <div class="flex items-center justify-center mb-6">
            <flux:icon name="users" class="w-8 h-8 text-blue-600 dark:text-blue-400 mr-3" />
            <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-gray-100">Add Director</h2>
        </div>

        @if (session()->has('success'))
            <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-500 text-green-700 dark:text-green-300 px-4 py-3 rounded-md mb-4 flex items-center">
                <flux:icon name="check-circle" class="w-5 h-5 mr-2 flex-shrink-0" />
                <span class="text-sm">{{ session('success') }}</span>
            </div>
        @endif


        <form wire:submit.prevent="submit" class="space-y-6">

            <!-- Name -->
            <div class="space-y-2">
                <label for="name" class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    <flux:icon name="user" class="w-4 h-4 mr-2" />
                    Full Name
                </label>
                <input
                    type="text"
                    id="name"
                    wire:model.defer="name"
                    placeholder="Enter director's name"
                    required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-md
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                           placeholder-gray-500 dark:placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400
                           focus:border-transparent transition-colors duration-200
                           text-sm sm:text-base"
                >
                @error('name')
                    <div class="flex items-center mt-1">
                        <flux:icon name="exclamation-triangle" class="w-4 h-4 text-red-500 mr-1" />
                        <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                    </div>
                @enderror
            </div>


            <!-- Email -->
            <div class="space-y-2">


                <label for="email" class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    <flux:icon name="envelope" class="w-4 h-4 mr-2" />
                    Email Address
                </label>
                <input
                    type="email"
                    id="email"
                    wire:model.defer="email"
                    placeholder="Enter email"
                    required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-md
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                           placeholder-gray-500 dark:placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400
                           focus:border-transparent transition-colors duration-200
                           text-sm sm:text-base"
                >
                @error('email')
                    <div class="flex items-center mt-1">
                        <flux:icon name="exclamation-triangle" class="w-4 h-4 text-red-500 mr-1" />
                        <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Phone -->
            <div class="space-y-2">
                <label for="phone_number" class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    <flux:icon name="phone" class="w-4 h-4 mr-2" />
                    Phone Number
                </label>
                <input
                    type="text"
                    id="phone_number"
                    wire:model.defer="phone_number"
                    placeholder="e.g. +2567XXXXXXX"
                    required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-md
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                           placeholder-gray-500 dark:placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400
                           focus:border-transparent transition-colors duration-200
                           text-sm sm:text-base"
                >
                @error('phone_number')
                    <div class="flex items-center mt-1">
                        <flux:icon name="exclamation-triangle" class="w-4 h-4 text-red-500 mr-1" />
                        <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Shares -->
            <div class="space-y-2">
                <label for="number_of_shares" class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    <flux:icon name="scale" class="w-4 h-4 mr-2" />
                    Number of Shares
                </label>
                <input
                    type="number"
                    id="number_of_shares"
                    wire:model.defer="number_of_shares"
                    placeholder="e.g. 100"
                    required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-md
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                           placeholder-gray-500 dark:placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400
                           focus:border-transparent transition-colors duration-200
                           text-sm sm:text-base"
                >
                @error('number_of_shares')
                    <div class="flex items-center mt-1">
                        <flux:icon name="exclamation-triangle" class="w-4 h-4 text-red-500 mr-1" />
                        <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600
                       text-white font-medium py-3 px-6 rounded-md
                       focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400
                       focus:ring-offset-2 dark:focus:ring-offset-gray-800
                       transition duration-200 ease-in-out transform hover:scale-[1.02] active:scale-[0.98]
                       disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none
                       text-sm sm:text-base flex items-center justify-center"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove class="flex items-center">
                    <flux:icon name="plus" class="w-4 h-4 mr-2" />
                    Add Director
                </span>
                <span wire:loading class="flex items-center">
                    <div class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent mr-2"></div>
                    Saving...
                </span>
            </button>
        </form>
    </div>
</div>
