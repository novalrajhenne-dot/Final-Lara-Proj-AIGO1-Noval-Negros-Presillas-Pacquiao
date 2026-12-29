<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">{{ $event->name }}</h2></x-slot>
    <div class="mx-auto max-w-2xl p-4">
        @include('events._flash')
        <div class="space-y-3 border bg-white p-6">
            <p><strong>Status:</strong> {{ $event->status }}</p>
            <p><strong>Location:</strong> {{ $event->location }}</p>
            <p><strong>Date:</strong> {{ $event->event_date->format('F d, Y') }}</p>
            <p><strong>Time:</strong> {{ substr($event->start_time, 0, 5) }} to {{ substr($event->end_time, 0, 5) }}</p>
            <p class="whitespace-pre-line">{{ $event->description }}</p>
            <a href="{{ route('events.edit', $event) }}" class="mr-3 underline">Edit</a>
            <a href="{{ route('events.index') }}" class="underline">Back to events</a>
        </div>
    </div>
</x-app-layout>
