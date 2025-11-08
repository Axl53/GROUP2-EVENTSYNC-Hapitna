@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Schedules</h1>
    <a href="{{ route('schedules.create') }}" class="px-4 py-2 rounded bg-blue-600 text-white">Add Schedule</a>
  </div>

  @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
  @endif

  <table class="w-full border text-left text-sm">
    <thead class="bg-gray-100">
      <tr>
        <th class="p-2 border">#</th>
        <th class="p-2 border">Event</th>
        <th class="p-2 border">Activity Name</th>
        <th class="p-2 border">Start Time</th>
        <th class="p-2 border">End Time</th>
        <th class="p-2 border text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($schedules as $schedule)
        <tr>
          <td class="p-2 border">{{ $schedule->id }}</td>
          <td class="p-2 border">{{ $schedule->event->title ?? '—' }}</td>
          <td class="p-2 border">{{ $schedule->activity_name }}</td>
          <td class="p-2 border">{{ $schedule->start_time }}</td>
          <td class="p-2 border">{{ $schedule->end_time }}</td>
          <td class="p-2 border text-center">
            <a href="{{ route('schedules.show', $schedule) }}" class="text-blue-600 hover:underline">View</a> |
            <a href="{{ route('schedules.edit', $schedule) }}" class="text-green-600 hover:underline">Edit</a> |
            <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="inline" onsubmit="return confirm('Delete this schedule?')">
              @csrf @method('DELETE')
              <button type="submit" class="text-red-600 hover:underline">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="p-4 text-center text-gray-500">No schedules found.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-4">
    {{ $schedules->links() }}
  </div>
</div>
@endsection
