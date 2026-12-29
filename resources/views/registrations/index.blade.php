<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Event Registrations and Attendance</h2>
    </x-slot>

    <div class="mx-auto max-w-6xl p-4">

        @include('events._flash')

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

            <form method="GET" action="{{ route('registrations.index') }}"
                class="flex flex-wrap items-center gap-2">

                <input
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search student or event"
                    class="rounded border-gray-300"
                >

                <button class="rounded border px-3 py-2">
                    Search
                </button>

                @if ($search !== '')
                    <a href="{{ route('registrations.index') }}">Clear</a>
                @endif
            </form>

            <a href="{{ route('registrations.create') }}"
                class="rounded bg-[#65745B] px-4 py-2 text-white">
                Add Registration
            </a>
        </div>

        <div class="overflow-x-auto border bg-white">
            <table class="w-full text-left text-sm">

                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-3">Student Name</th>
                        <th class="p-3">Student ID</th>
                        <th class="p-3">Event</th>
                        <th class="p-3">Registration Date</th>
                        <th class="p-3">Attendance</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($registrations as $registration)
                        <tr class="border-b">

                            <td class="p-3">
                                {{ $registration->student_name }}
                            </td>

                            <td class="p-3">
                                {{ $registration->student_id }}
                            </td>

                            <td class="p-3">
                                {{ $registration->organizationEvent->name }}
                            </td>

                            <td class="whitespace-nowrap p-3">
                                {{ $registration->registration_date->format('M d, Y') }}
                            </td>

                            <td class="p-3">
                                {{ $registration->attendance_status }}
                            </td>

                            <td class="whitespace-nowrap p-3">
                                <a href="{{ route('registrations.show', $registration) }}"
                                    class="mr-2 underline">
                                    View
                                </a>

                                <a href="{{ route('registrations.edit', $registration) }}"
                                    class="mr-2 underline">
                                    Edit
                                </a>

                                @if (auth()->user()->role === 'admin')
                                    <form
                                        method="POST"
                                        action="{{ route('registrations.destroy', $registration) }}"
                                        class="delete-form inline"
                                        data-name="{{ $registration->student_name }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="text-red-700 underline">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                No registrations found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-4">
            {{ $registrations->links() }}
        </div>

    </div>
</x-app-layout>
