<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Add Event Registration</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl p-4">

        @include('events._flash')

        <div class="rounded-lg border bg-white p-6">

            <form method="POST" action="{{ route('registrations.store') }}">
                @include('registrations._form')
            </form>

        </div>
    </div>
</x-app-layout>