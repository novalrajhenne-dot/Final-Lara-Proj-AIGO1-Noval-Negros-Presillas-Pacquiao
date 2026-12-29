<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Add event</h2></x-slot>
    <div class="mx-auto max-w-2xl p-4">
        <form method="POST" action="{{ route('events.store') }}" class="border bg-white p-6">
            @include('events._form')
        </form>
    </div>
</x-app-layout>
