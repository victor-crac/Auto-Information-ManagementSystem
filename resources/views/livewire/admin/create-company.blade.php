<div class="pt-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-6 sm:p-8 rounded-lg shadow-md dark:shadow-xl transition-colors duration-200">
        <div class="flex items-center justify-center mb-6">
            <flux:icon name="building-office" class="w-8 h-8 text-blue-600 dark:text-blue-400 mr-3" />
            <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-gray-100">Add Company</h2>
        </div>

        @if (session()->has('success'))
            <div class="bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-500 text-green-700 dark:text-green-300 px-4 py-3 rounded-md mb-4 flex items-center">
                <flux:icon name="check-circle" class="w-5 h-5 mr-2 flex-shrink-0" />
                <span class="text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-500 text-red-700 dark:text-red-300 px-4 py-3 rounded-md mb-4 flex items-center">
                <flux:icon name="exclamation-circle" class="w-5 h-5 mr-2 flex-shrink-0" />
                <span class="text-sm">{{ session('error') }}</span>
            </div>
        @endif

        <form wire:submit.prevent="submit" class="space-y-6">
            <div class="space-y-2">
                <label for="company_name" class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    <flux:icon name="building-office-2" class="w-4 h-4 mr-2" />
                    Company Name
                </label>
                <input
                    type="text"
                    id="company_name"
                    wire:model="company_name"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-md
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                           placeholder-gray-500 dark:placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400
                           focus:border-transparent transition-colors duration-200
                           text-sm sm:text-base"
                    placeholder="Enter company name"
                    required
                >
                @error('company_name')
                    <div class="flex items-center mt-1">
                        <flux:icon name="exclamation-triangle" class="w-4 h-4 text-red-500 mr-1" />
                        <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="email" class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    <flux:icon name="envelope" class="w-4 h-4 mr-2" />
                    Email Address
                </label>
                <input
                    type="email"
                    id="email"
                    wire:model="email"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-md
                           bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                           placeholder-gray-500 dark:placeholder-gray-400
                           focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400
                           focus:border-transparent transition-colors duration-200
                           text-sm sm:text-base"
                    placeholder="Enter email address"
                    required
                >
                @error('email')
                    <div class="flex items-center mt-1">
                        <flux:icon name="exclamation-triangle" class="w-4 h-4 text-red-500 mr-1" />
                        <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="category" class="flex items-center text-sm font-medium text-gray-700 dark:text-gray-300">
                    <flux:icon name="tag" class="w-4 h-4 mr-2" />
                    Category
                </label>
                <div class="relative">
                    <select
                        id="category"
                        wire:model="category"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-md
                               bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100
                               focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400
                               focus:border-transparent transition-colors duration-200
                               text-sm sm:text-base appearance-none pr-10"
                        required
                    >
                        <option value="" class="text-gray-500 dark:text-gray-400">Select category</option>
                        <option value="Full Member" class="text-gray-900 dark:text-gray-100">Full Member</option>
                        <option value="Associate Member" class="text-gray-900 dark:text-gray-100">Associate Member</option>
                        <option value="Corporate Member" class="text-gray-900 dark:text-gray-100">Corporate Member</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <flux:icon name="chevron-down" class="w-4 h-4 text-gray-400 dark:text-gray-500" />
                    </div>
                </div>
                @error('category')
                    <div class="flex items-center mt-1">
                        <flux:icon name="exclamation-triangle" class="w-4 h-4 text-red-500 mr-1" />
                        <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                    </div>
                @enderror
            </div>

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
                    Invite Company
                </span>
                <span wire:loading class="flex items-center">
                    <div class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent mr-2"></div>
                    Creating...
                </span>
            </button>
        </form>

        <!-- Test Email Button (for development) -->
        {{-- @if(config('app.env') === 'local')
        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-600">
            <button
                wire:click="submit"
                class="w-full bg-gray-600 hover:bg-gray-700 dark:bg-gray-500 dark:hover:bg-gray-600
                       text-white font-medium py-3 px-6 rounded-md
                       focus:outline-none focus:ring-2 focus:ring-gray-500 dark:focus:ring-gray-400
                       focus:ring-offset-2 dark:focus:ring-offset-gray-800
                       transition duration-200 ease-in-out transform hover:scale-[1.02] active:scale-[0.98]
                       disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none
                       text-sm sm:text-base flex items-center justify-center"
                wire:loading.attr="disabled"
            >
                <span wire:loading.remove wire:target="submit" class="flex items-center">
                    <flux:icon name="paper-airplane" class="w-4 h-4 mr-2" />
                    Send Test Email
                </span>
                <span wire:loading wire:target="submit" class="flex items-center">
                    <div class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent mr-2"></div>
                    Sending...
                </span>
            </button> --}}
            {{-- <div class="flex items-center justify-center mt-3">
                <flux:icon name="information-circle" class="w-4 h-4 text-gray-400 dark:text-gray-500 mr-1" />
                <p class="text-xs text-gray-500 dark:text-gray-400 text-center">
                    Invitation email
                </p>
            </div>
        </div>
        @endif --}}
    </div>
</div>
