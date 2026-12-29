<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Events</h2></x-slot>
    <div class="mx-auto max-w-6xl p-4">
        @include('events._flash')

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('events.index') }}" class="flex flex-wrap items-center gap-2">
                <input name="search" value="{{ $search }}" placeholder="Name or location" class="rounded border-gray-300">
                <button class="rounded border px-3 py-2">Search</button>
                @if ($search !== '') <a href="{{ route('events.index') }}">Clear</a> @endif
            </form>
            <a href="{{ route('events.create') }}" class="rounded bg-[#65745B] px-4 py-2 text-white">Add event</a>
        </div>

        <div class="overflow-x-auto border bg-white">
            <table class="w-full text-left text-sm">
                <tr class="border-b">
                    @foreach (['Event', 'Location', 'Date', 'Time', 'Status', 'Actions'] as $heading)
                        <th class="p-3">{{ $heading }}</th>
                    @endforeach
                </tr>
                @forelse ($events as $event)
                    <tr class="border-b">
                        <td class="p-3">{{ $event->name }}</td>
                        <td class="p-3">{{ $event->location }}</td>
                        <td class="whitespace-nowrap p-3">{{ $event->event_date->format('M d, Y') }}</td>
                        <td class="whitespace-nowrap p-3">{{ substr($event->start_time, 0, 5) }} to {{ substr($event->end_time, 0, 5) }}</td>
                        <td class="p-3">{{ $event->status }}</td>
                        <td class="whitespace-nowrap p-3">
                            <a href="{{ route('events.show', $event) }}" class="mr-2 underline">View</a>
                            <a href="{{ route('events.edit', $event) }}" class="mr-2 underline">Edit</a>
                            @if (auth()->user()->role === 'admin')
                                <form method="POST" action="{{ route('events.destroy', $event) }}" class="delete-form inline" data-name="{{ $event->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-700 underline">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-500">No events found.</td></tr>
                @endforelse
            </table>
        </div>
        <div class="mt-4">{{ $events->links() }}</div>
    </div>
    <script src="{{ asset('js/events.js') }}"></script>
</x-app-layout>
