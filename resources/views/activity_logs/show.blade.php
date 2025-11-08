@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Activity Log Details</h1>

  <div class="bg-white border rounded p-4 space-y-3">
    <p><strong>ID:</strong> {{ $activity_log->id }}</p>
    <p><strong>Admin:</strong> {{ $activity_log->admin->name ?? '—' }}</p>
    <p><strong>Action:</strong> {{ $activity_log->action }}</p>
    <p><strong>Details:</strong><br>{{ $activity_log->details ?? 'No details' }}</p>
    <p><strong>Created at:</strong> {{ $activity_log->created_at->format('Y-m-d H:i') }}</p>
  </div>

  <div class="mt-4">
    <a href="{{ route('activity_logs.index') }}" class="text-blue-600 hover:underline">← Back to list</a>
  </div>
</div>
@endsection
