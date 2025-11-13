<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of the events.
     */
    public function index()
    {
        $events = Event::with(['category', 'department'])->latest()->get();
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $categories = Category::all();
        $departments = Department::all();
        return view('events.create', compact('categories', 'departments'));
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'time' => 'nullable',
            'venue' => 'nullable|string|max:255',
            'status' => 'required|in:upcoming,completed,cancelled',
            'expected_participants' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'department_id' => 'nullable|exists:departments,id',
            // 'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $adminId = auth('admin')->check() ? auth('admin')->id() : null;
        $validated['created_by'] = $adminId;

        $event = Event::create($validated);

        // Automatically create a schedule for the event
        if ($event->date && $event->time) {
            $event->schedules()->create([
                'activity_name' => $event->title,
                'start_time' => $event->time,
                'end_time' => null, // Can be set later
            ]);
        }

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        $event->load(['category', 'department', 'schedules', 'reports']);
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $categories = Category::all();
        $departments = Department::all();
        return view('events.edit', compact('event', 'categories', 'departments'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'nullable|date',
            'time' => 'nullable',
            'venue' => 'nullable|string|max:255',
            'status' => 'required|in:upcoming,completed,cancelled',
            'expected_participants' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'department_id' => 'nullable|exists:departments,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy(Event $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

    /**
     * Fetch events for FullCalendar.
     */
    public function fetch()
    {
        $events = Event::select('id', 'title', 'date', 'status')
            ->whereNotNull('date')
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'start' => $event->date,
                    'backgroundColor' => $event->status === 'cancelled' ? '#dc3545' :
                                        ($event->status === 'completed' ? '#198754' : '#0d6efd'),
                    'borderColor' => $event->status === 'cancelled' ? '#dc3545' :
                                    ($event->status === 'completed' ? '#198754' : '#0d6efd'),
                ];
            });

        return response()->json($events);
    }
}
