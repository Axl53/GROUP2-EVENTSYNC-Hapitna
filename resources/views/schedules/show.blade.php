@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Schedule Details</h1>

  <div class="bg-white border rounded p-4 space-y-3">
    <p><strong>ID:</strong> {{ $schedule->id }}</p>
    <p><strong>Event:</strong> {{ $schedule->event->title ?? '—' }}</p>
    <p><strong>Activity Name:</strong> {{ $schedule->activity_name }}</p>
    <p><strong>Start Time:</strong> {{ $schedule->start_time }}</p>
    <p><strong>End Time:</strong> {{ $schedule->end_time }}</p>
    <p><strong>Created at:</strong> {{ $schedule->created_at->format('Y-m-d H:i') }}</p>
  </div>

  <div class="mt-4">
    <a href="{{ route('schedules.index') }}" class="text-blue-600 hover:underline">← Back to list</a>
  </div>
</div>
@endsection
