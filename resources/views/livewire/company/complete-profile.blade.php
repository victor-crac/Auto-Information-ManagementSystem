<div class="max-w-4xl mx-auto p-6 bg-white dark:bg-gray-900 shadow rounded-xl">
    <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-6">Complete Company Profile</h2>

    @if (session()->has('success'))
        {{-- <x-alert class="mb-4" variant="success">
            {{ session('success') }}
        </x-alert> --}}
    @endif

    @php
    $company = Auth::user()->company;

@endphp

    <form wire:submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Company Name (readonly) --}}
        {{-- <x-input label="Company Name" :value=" $company->name" readonly /> --}}
            <x-input label="Company Name" :value="$company ? $company->name : 'No Company Assigned'" readonly />

        {{-- Email (readonly) --}}
        <x-input label="Email" :value="Auth::user()->email" readonly />

        {{-- License Number --}}
        <x-input label="License Number" wire:model.defer="license_number" placeholder="e.g. LIC123456" />
        @error('license_number') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- Registration Number --}}
        <x-input label="Registration Number" wire:model.defer="registration_number" placeholder="e.g. REG987654" />
        @error('registration_number') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- Website --}}
        <x-input label="Website" wire:model.defer="website" placeholder="https://example.com" />
        @error('website') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- Contact Phone --}}
        <x-input label="Contact Phone" wire:model.defer="contact_phone" placeholder="+256..." />
        @error('contact_phone') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- Physical Address --}}
        <x-input label="Physical Address" wire:model.defer="physical_address" />
        @error('physical_address') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- Category --}}
        <x-input label="Category" wire:model.defer="category" placeholder="Full Member, Associate Member.." readonly/>
        @error('category') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- District --}}
        {{-- <div class="col-span-2">
            <x-select label="District" wire:model.defer="district_id">
                <option value="">-- Select District --</option>
                @foreach($districts as $id => $district)
                    <option value="{{ $id }}">{{ $district }}</option>
                @endforeach
            </x-select>
            @error('district_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div> --}}

        {{-- Membership Start Date --}}
        <x-input type="date" label="Membership Start Date" wire:model.defer="membership_start_date" />
        @error('membership_start_date') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- Tourism Start Date --}}
        <x-input type="date" label="Tourism Start Date" wire:model.defer="tourism_start_date" />
        @error('tourism_start_date') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- Paid Up Year --}}
        <x-input type="number" label="Paid Up Year" wire:model.defer="paid_up_year" placeholder="e.g. 2025" />
        @error('paid_up_year') <span class="text-red-600 text-sm col-span-2">{{ $message }}</span> @enderror

        {{-- Additional Notes --}}
        <div class="col-span-2">
            <x-textarea label="Additional Notes" wire:model.defer="additional_notes" placeholder="Enter any relevant details..." rows="4" />
            @error('additional_notes') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Submit Button --}}
        <div class="col-span-2 flex justify-end">
            <x-button type="submit" class="bg-primary text-white">Save Profile</x-button>
        </div>
    </form>
</div>
