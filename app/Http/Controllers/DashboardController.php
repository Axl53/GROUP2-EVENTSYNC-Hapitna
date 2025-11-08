<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    // API endpoint for FullCalendar
    public function events()
    {
        $events = Event::select('id', 'title', 'date', 'status', 'venue')
            ->whereNotNull('date')
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title . ' (' . ucfirst($event->status) . ')',
                    'start' => $event->date,
                    'color' => $event->status === 'cancelled' ? '#dc3545' : 
                               ($event->status === 'completed' ? '#198754' : '#0d6efd'),
                ];
            });

        return response()->json($events);
    }
}

