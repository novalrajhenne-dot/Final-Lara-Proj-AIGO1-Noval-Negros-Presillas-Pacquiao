<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use App\Models\OrganizationEvent;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventRegistrationController extends Controller
{
    // Display all registrations.
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $registrations = EventRegistration::with('organizationEvent')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_name', 'like', "%{$search}%")
                      ->orWhere('student_id', 'like', "%{$search}%")
                      ->orWhereHas('organizationEvent', function ($eventQuery) use ($search) {
                          $eventQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('registrations.index', compact('registrations', 'search'));
    }

    // Show the registration form.
    public function create()
    {
        $events = OrganizationEvent::orderBy('name')->get();

        return view('registrations.create', compact('events'));
    }

    // Save a new registration.
    public function store(Request $request)
    {
        EventRegistration::create($this->validated($request));

        return redirect()->route('registrations.index')
            ->with('success', 'Student registration added successfully.');
    }

    // Display one registration.
    public function show(EventRegistration $registration)
    {
        $registration->load('organizationEvent');

        return view('registrations.show', compact('registration'));
    }

    // Show the edit form.
    public function edit(EventRegistration $registration)
    {
        $events = OrganizationEvent::orderBy('name')->get();

        return view('registrations.edit', compact('registration', 'events'));
    }

    // Update registration details and attendance.
    public function update(Request $request, EventRegistration $registration)
    {
        $registration->update($this->validated($request, $registration));

        return redirect()->route('registrations.show', $registration)
            ->with('success', 'Registration updated successfully.');
    }

    // Delete a registration. Only Admin may delete.
    public function destroy(Request $request, EventRegistration $registration)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $registration->delete();

        return redirect()->route('registrations.index')
            ->with('success', 'Registration deleted successfully.');
    }

    // Validate registration information.
    private function validated(
        Request $request,
        ?EventRegistration $registration = null
    ): array {
        return $request->validate([
            'organization_event_id' => [
                'required',
                'exists:organization_events,id',
            ],

            'student_name' => [
                'required',
                'string',
                'max:255',
            ],

            'student_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('event_registrations', 'student_id')
                    ->where(function ($query) use ($request) {
                        return $query->where(
                            'organization_event_id',
                            $request->input('organization_event_id')
                        );
                    })
                    ->ignore($registration?->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'registration_date' => [
                'required',
                'date',
            ],

            'attendance_status' => [
                'required',
                Rule::in(['Registered', 'Present', 'Absent', 'Excused']),
            ],

            'remarks' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);
    }
}
