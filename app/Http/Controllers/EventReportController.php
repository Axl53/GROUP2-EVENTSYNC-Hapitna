<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// app/Http/Controllers/EventReportController.php
namespace App\Http\Controllers;

use App\Models\EventReport;
use App\Models\Event;
use Illuminate\Http\Request;

class EventReportController extends Controller
{
    public function index()
    {
        $event_reports = EventReport::with('event')->latest()->paginate(10);
        return view('event_reports.index', compact('event_reports'));
    }

    public function create()
    {
        $events = Event::all();
        return view('event_reports.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'actual_attendees' => 'required|integer|min:0',
            'remarks' => 'nullable|string',
        ]);

        EventReport::create($request->all());

        return redirect()->route('event_reports.index')->with('success', 'Event report created successfully.');
    }

    public function show(EventReport $event_report)
    {
        $event_report->load('event');
        return view('event_reports.show', compact('event_report'));
    }

    public function edit(EventReport $event_report)
    {
        $events = Event::all();
        return view('event_reports.edit', compact('event_report', 'events'));
    }

    public function update(Request $request, EventReport $event_report)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'actual_attendees' => 'required|integer|min:0',
            'remarks' => 'nullable|string',
        ]);

        $event_report->update($request->all());

        return redirect()->route('event_reports.index')->with('success', 'Event report updated successfully.');
    }

    public function destroy(EventReport $event_report)
    {
        $event_report->delete();
        return redirect()->route('event_reports.index')->with('success', 'Event report deleted.');
    }
}


// class EventReportController extends Controller
// {
//     //
// }
