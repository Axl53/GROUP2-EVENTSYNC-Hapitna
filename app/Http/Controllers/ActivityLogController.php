<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Admin;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        $activity_logs = ActivityLog::with('admin')->latest()->paginate(10);
        return view('activity_logs.index', compact('activity_logs'));
    }

    public function create()
    {
        $admins = Admin::all();
        return view('activity_logs.create', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'admin_id' => 'required|exists:admins,id',
            'action' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        ActivityLog::create($request->all());

        return redirect()->route('activity_logs.index')->with('success', 'Activity Log created successfully.');
    }

    public function show(ActivityLog $activity_log)
    {
        $activity_log->load('admin');
        return view('activity_logs.show', compact('activity_log'));
    }

    public function edit(ActivityLog $activity_log)
    {
        $admins = Admin::all();
        return view('activity_logs.edit', compact('activity_log', 'admins'));
    }

    public function update(Request $request, ActivityLog $activity_log)
    {
        $request->validate([
            'admin_id' => 'required|exists:admins,id',
            'action' => 'required|string|max:255',
            'details' => 'nullable|string',
        ]);

        $activity_log->update($request->all());

        return redirect()->route('activity_logs.index')->with('success', 'Activity Log updated successfully.');
    }

    public function destroy(ActivityLog $activity_log)
    {
        $activity_log->delete();
        return redirect()->route('activity_logs.index')->with('success', 'Activity Log deleted.');
    }
}

// class ActivityLogController extends Controller
// {
//     //
// }
