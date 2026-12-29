<?php

namespace App\Http\Controllers;

use App\Models\OrganizationEvent;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrganizationEventController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $events = OrganizationEvent::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->orderBy('event_date')
            ->paginate(8)
            ->withQueryString(); // keeps the search on page 2, 3...

        return view('events.index', compact('events', 'search'));
    }

    public function create()
    {
        return view('events.create', ['event' => new OrganizationEvent()]);
    }

    public function store(Request $request)
    {
        OrganizationEvent::create($this->validated($request));

        return redirect()->route('events.index')->with('success', 'Event added.');
    }

    public function show(OrganizationEvent $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit(OrganizationEvent $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, OrganizationEvent $event)
    {
        $event->update($this->validated($request));

        return redirect()->route('events.show', $event)->with('success', 'Event updated.');
    }

    public function destroy(Request $request, OrganizationEvent $event)
    {
        // Server-side check: Staff get "403 Forbidden"
        abort_unless($request->user()->role === 'admin', 403);

        // Don't delete events that already have registrations
        if (class_exists(\App\Models\EventRegistration::class) && $event->registrations()->exists()) {
            return back()->with('error', 'This event has registrations and cannot be deleted.');
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'status' => ['required', Rule::in(OrganizationEvent::STATUSES)],
        ]);
    }
}

Route::resource('events', OrganizationEventController::class)
    ->parameters(['events' => 'event'])->middleware('auth');