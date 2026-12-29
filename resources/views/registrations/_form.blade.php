
@csrf

@php($input = 'mt-1 w-full rounded border-gray-300')

<label class="mb-4 block">
    Organization Event
    <select name="organization_event_id" class="{{ $input }}" required>
        <option value="">Select an event</option>

        @foreach ($events as $event)
            <option value="{{ $event->id }}"
                @selected(old('organization_event_id', $registration->organization_event_id ?? '') == $event->id)>
                {{ $event->name }} - {{ $event->event_date->format('M d, Y') }}
            </option>
        @endforeach
    </select>
    @error('organization_event_id')
        <span class="text-sm text-red-700">{{ $message }}</span>
    @enderror
</label>

<label class="mb-4 block">
    Student Name
    <input type="text" name="student_name"
        value="{{ old('student_name', $registration->student_name ?? '') }}"
        class="{{ $input }}" required>
    @error('student_name')
        <span class="text-sm text-red-700">{{ $message }}</span>
    @enderror
</label>

<label class="mb-4 block">
    Student ID
    <input type="text" name="student_id"
        value="{{ old('student_id', $registration->student_id ?? '') }}"
        class="{{ $input }}" required>
    @error('student_id')
        <span class="text-sm text-red-700">{{ $message }}</span>
    @enderror
</label>

<label class="mb-4 block">
    Email Address
    <input type="email" name="email"
        value="{{ old('email', $registration->email ?? '') }}"
        class="{{ $input }}" required>
    @error('email')
        <span class="text-sm text-red-700">{{ $message }}</span>
    @enderror
</label>

<label class="mb-4 block">
    Registration Date
    <input type="date" name="registration_date"
        value="{{ old('registration_date', isset($registration) ? $registration->registration_date?->format('Y-m-d') : now()->toDateString()) }}"
        class="{{ $input }}" required>
    @error('registration_date')
        <span class="text-sm text-red-700">{{ $message }}</span>
    @enderror
</label>

<label class="mb-4 block">
    Attendance Status
    <select name="attendance_status" class="{{ $input }}" required>
        @foreach (['Registered', 'Present', 'Absent', 'Excused'] as $status)
            <option value="{{ $status }}"
                @selected(old('attendance_status', $registration->attendance_status ?? 'Registered') === $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>
    @error('attendance_status')
        <span class="text-sm text-red-700">{{ $message }}</span>
    @enderror
</label>

<label class="mb-4 block">
    Remarks (Optional)
    <textarea name="remarks" rows="3" class="{{ $input }}">{{ old('remarks', $registration->remarks ?? '') }}</textarea>
    @error('remarks')
        <span class="text-sm text-red-700">{{ $message }}</span>
    @enderror
</label>

<button class="rounded bg-[#65745B] px-4 py-2 text-white hover:bg-[#526148]">
    Save Registration
</button>

<a href="{{ route('registrations.index') }}" class="ml-3 text-gray-600">
    Cancel
</a>
