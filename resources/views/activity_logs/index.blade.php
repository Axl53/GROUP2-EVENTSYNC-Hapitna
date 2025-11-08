@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Activity Logs</h1>
    <a href="{{ route('activity_logs.create') }}" class="px-4 py-2 rounded bg-blue-600 text-white">New Log</a>
  </div>

  @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
  @endif

  <table class="w-full border text-left text-sm">
    <thead class="bg-gray-100">
      <tr>
        <th class="p-2 border">#</th>
        <th class="p-2 border">Admin</th>
        <th class="p-2 border">Action</th>
        <th class="p-2 border">Details</th>
        <th class="p-2 border">Created At</th>
        <th class="p-2 border text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($activity_logs as $log)
        <tr>
          <td class="p-2 border">{{ $log->id }}</td>
          <td class="p-2 border">{{ $log->admin->name ?? '—' }}</td>
          <td class="p-2 border">{{ $log->action }}</td>
          <td class="p-2 border">{{ Str::limit($log->details, 50) }}</td>
          <td class="p-2 border">{{ $log->created_at->format('Y-m-d H:i') }}</td>
          <td class="p-2 border text-center">
            <a href="{{ route('activity_logs.show', $log) }}" class="text-blue-600 hover:underline">View</a> |
            <a href="{{ route('activity_logs.edit', $log) }}" class="text-green-600 hover:underline">Edit</a> |
            <form action="{{ route('activity_logs.destroy', $log) }}" method="POST" class="inline" onsubmit="return confirm('Delete this log?')">
              @csrf @method('DELETE')
              <button type="submit" class="text-red-600 hover:underline">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="p-4 text-center text-gray-500">No activity logs found.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="mt-4">
    {{ $activity_logs->links() }}
  </div>
</div>
@endsection
