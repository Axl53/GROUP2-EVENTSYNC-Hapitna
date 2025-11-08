<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// app/Http/Controllers/ScheduleController.php
namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Event;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('event')->latest()->paginate(10);
        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        $events = Event::all();
        return view('schedules.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'activity_name' => 'required|string|max:255',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
        ]);

        Schedule::create($request->all());

        return redirect()->route('schedules.index')->with('success', 'Schedule created successfully.');
    }

    public function show(Schedule $schedule)
    {
        $schedule->load('event');
        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        $events = Event::all();
        return view('schedules.edit', compact('schedule', 'events'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'activity_name' => 'required|string|max:255',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
        ]);

        $schedule->update($request->all());

        return redirect()->route('schedules.index')->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Schedule deleted.');
    }
}


// class ScheduleController extends Controller
// {
//     //
// }
