<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Edit event</h2></x-slot>
    <div class="mx-auto max-w-2xl p-4">
        <form method="POST" action="{{ route('events.update', $event) }}" class="border bg-white p-6">
            @method('PUT')
            @include('events._form')
        </form>
    </div>
</x-app-layout>
