<div>
    <h2>Upcoming Events</h2>
    @if($events->isEmpty())
        <p>No upcoming events found.</p>
    @else
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Title</th>
                    <th class="border p-2">Type</th>
                    <th class="border p-2">Slots</th>
                    <th class="border p-2">Start Date</th>
                    <th class="border p-2">End Date</th>
                    <th class="border p-2">Venue</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                    <tr>
                        <td class="border p-2">{{ $event->title }}</td>
                        <td class="border p-2">{{ $event->type }}</td>
                        <td class="border p-2">{{ $event->slots }}</td>
                        <td class="border p-2">{{ $event->start_datetime }}</td>
                        <td class="border p-2">{{ $event->end_datetime }}</td>
                        <td class="border p-2">{{ $event->venue ?: 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
