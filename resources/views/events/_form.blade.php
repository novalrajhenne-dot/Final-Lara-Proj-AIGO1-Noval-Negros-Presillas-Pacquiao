@csrf
@php($input = 'mt-1 w-full rounded border-gray-300')

@foreach (['name' => ['Event name', 'text'], 'location' => ['Location', 'text'], 'event_date' => ['Date', 'date'], 'start_time' => ['Start time', 'time'], 'end_time' => ['End time', 'time']] as $field => [$label, $type])
    @php($value = match ($field) {
        'event_date' => $event->event_date?->format('Y-m-d'),
        'start_time', 'end_time' => substr((string) $event->$field, 0, 5),
        default => $event->$field,
    })
    <label class="mb-4 block">{{ $label }}
        <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field, $value) }}" class="{{ $input }}" required>
        @error($field) <span class="text-sm text-red-700">{{ $message }}</span> @enderror
    </label>
@endforeach

<label class="mb-4 block">Status
    <select name="status" class="{{ $input }}">
        @foreach (\App\Models\OrganizationEvent::STATUSES as $status)
            <option @selected(old('status', $event->status) === $status)>{{ $status }}</option>
        @endforeach
    </select>
    @error('status') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</label>

<label class="mb-4 block">Description
    <textarea name="description" rows="4" class="{{ $input }}" required>{{ old('description', $event->description) }}</textarea>
    @error('description') <span class="text-sm text-red-700">{{ $message }}</span> @enderror
</label>

<button class="rounded bg-[#65745B] px-4 py-2 text-white hover:bg-[#526148]">Save event</button>
<a href="{{ route('events.index') }}" class="ml-3 text-gray-600">Cancel</a>
