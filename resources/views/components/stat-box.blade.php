@props(['title', 'value', 'color' => 'blue'])

<div class="bg-white rounded-lg shadow-md p-4 border-l-4 border-{{ $color }}-500">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-600">{{ $title }}</p>
            <p class="text-2xl font-bold text-{{ $color }}-600">{{ $value }}</p>
        </div>
        <div class="p-3 bg-{{ $color }}-100 rounded-full">
            <svg class="h-6 w-6 text-{{ $color }}-600" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
            </svg>
        </div>
    </div>
</div>
