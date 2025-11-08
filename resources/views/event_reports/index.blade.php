@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Event Reports</h1>
    <a href="{{ route('event_reports.create') }}" class="px-4 py-2 rounded bg-blue-600 text-white">New Report</a>
  </div>

  @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
  @endif

  <table class="w-full border text-left text-sm">
    <thead class="bg-gray-100">
      <tr>
        <th class="p-2 border">#</th>
        <th class="p-2 border">Event</th>
        <th class="p-2 border">Actual Attendees</th>
        <th class="p-2 border">Remarks</th>
        <th class="p-2 border">Created At</th>
        <th class="p-2 border text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($event_reports as $report)
        <tr>
          <td class="p-2 border">{{ $report->id }}</td>
          <td class="p-2 border">{{ $report->event->title ?? '—' }}</td>
          <td class="p-2 border">{{ $report->actual_attendees }}</td>
          <td class="p-2 border">{{ Str::limit($report->remarks, 50) }}</td>
          <td class="p-2 border">{{ $report->created_at->format('Y-m-d H:i') }}</td>
          <td class="p-2 border text-center">
            <a href="{{ route('event_reports.show', $report) }}" class="text-blue-600 hover:underline">View</a> |
            <a href="{{ route('event_reports.edit', $report) }}" class="text-green-600 hover:underline">Edit</a> |
            <form action="{{ route('event_reports.destroy', $report) }}" method="POST" class="inline" onsubmit="return confirm('Delete this report?')">
              @csrf @method('DELETE')
              <button type="submit" class="text-red-600 hover:underline">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="p-4 text-center text-gray-500">No event reports found.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-4">
    {{ $event_reports->links() }}
  </div>
</div>
@endsection
