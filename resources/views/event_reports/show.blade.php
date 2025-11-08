@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Event Report Details</h1>

  <div class="bg-white border rounded p-4 space-y-3">
    <p><strong>ID:</strong> {{ $event_report->id }}</p>
    <p><strong>Event:</strong> {{ $event_report->event->title ?? '—' }}</p>
    <p><strong>Actual Attendees:</strong> {{ $event_report->actual_attendees }}</p>
    <p><strong>Remarks:</strong><br>{{ $event_report->remarks ?? 'No remarks' }}</p>
    <p><strong>Created at:</strong> {{ $event_report->created_at->format('Y-m-d H:i') }}</p>
  </div>

  <div class="mt-4">
    <a href="{{ route('event_reports.index') }}" class="text-blue-600 hover:underline">← Back to list</a>
  </div>
</div>
@endsection
