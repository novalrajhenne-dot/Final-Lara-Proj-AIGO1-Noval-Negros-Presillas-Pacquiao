<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Registration Details</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl p-4">

        @include('events._flash')

        <div class="rounded-lg border bg-white p-6">

            <div class="mb-4">
                <p class="text-sm text-gray-500">Student Name</p>
                <p class="font-semibold">{{ $registration->student_name }}</p>
            </div>

            <div class="mb-4">
                <p class="text-sm text-gray-500">Student ID</p>
                <p class="font-semibold">{{ $registration->student_id }}</p>
            </div>

            <div class="mb-4">
                <p class="text-sm text-gray-500">Email Address</p>
                <p class="font-semibold">{{ $registration->email }}</p>
            </div>

            <div class="mb-4">
                <p class="text-sm text-gray-500">Organization Event</p>
                <p class="font-semibold">{{ $registration->organizationEvent->name }}</p>
            </div>

            <div class="mb-4">
                <p class="text-sm text-gray-500">Registration Date</p>
                <p class="font-semibold">
                    {{ $registration->registration_date->format('M d, Y') }}
                </p>
            </div>

            <div class="mb-4">
                <p class="text-sm text-gray-500">Attendance Status</p>
                <p class="font-semibold">{{ $registration->attendance_status }}</p>
            </div>

            <div class="mb-6">
                <p class="text-sm text-gray-500">Remarks</p>
                <p class="font-semibold">{{ $registration->remarks ?: 'No remarks' }}</p>
            </div>

            <a href="{{ route('registrations.edit', $registration) }}"
                class="rounded bg-[#65745B] px-4 py-2 text-white">
                Edit Registration
            </a>

            <a href="{{ route('registrations.index') }}"
                class="ml-3 text-gray-600 underline">
                Back to Registrations
            </a>

        </div>
    </div>
</x-app-layout>