<div id="calendar"></div>

@push('scripts')
<script>
    // Make the Livewire $events array available globally for app.js
    window.calendarEvents = @js($events);
</script>
@endpush
