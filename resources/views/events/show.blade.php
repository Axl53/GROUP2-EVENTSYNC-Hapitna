@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">{{ $event->title }}</h1>
            <p class="text-muted mb-0">Created {{ $event->created_at->diffForHumans() }}</p>
        </div>
        <div class="d-flex gap-2">
            @auth('admin')
                <a href="{{ route('events.edit', $event) }}" class="btn btn-warning">
                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                </a>
            @endauth
            <a href="{{ route('events.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i>Back to Events
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white fw-semibold">
                    Event Overview
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Description</dt>
                        <dd class="col-sm-8">{{ $event->description ?? 'No description provided.' }}</dd>

                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-{{ $event->status === 'cancelled' ? 'danger' : ($event->status === 'completed' ? 'success' : 'primary') }}">
                                {{ ucfirst($event->status) }}
                            </span>
                        </dd>

                        <dt class="col-sm-4 text-muted">Scheduled Date</dt>
                        <dd class="col-sm-8">{{ $event->date ? \Carbon\Carbon::parse($event->date)->format('F d, Y') : 'Not set' }}</dd>

                        <dt class="col-sm-4 text-muted">Time</dt>
                        <dd class="col-sm-8">{{ $event->time ? \Carbon\Carbon::parse($event->time)->format('g:i A') : 'All day' }}</dd>

                        <dt class="col-sm-4 text-muted">Venue</dt>
                        <dd class="col-sm-8">{{ $event->venue ?? 'To be announced' }}</dd>

                        @if ($event->image)
                            <dt class="col-sm-4 text-muted">Event Poster</dt>
                            <dd class="col-sm-8">
                                <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}" class="img-fluid rounded border">
                            </dd>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 fw-semibold">
                    Schedules
                </div>
                <div class="card-body">
                    @if ($event->schedules->isEmpty())
                        <p class="text-muted mb-0">No schedules have been created for this event yet.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($event->schedules as $schedule)
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 fw-semibold">{{ $schedule->activity_name }}</h6>
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('g:i A') }}
                                            @if ($schedule->end_time)
                                                - {{ \Carbon\Carbon::parse($schedule->end_time)->format('g:i A') }}
                                            @endif
                                        </small>
                                    </div>
                                    <a href="{{ route('schedules.show', $schedule) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-0 fw-semibold">
                    Quick Info
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted">Category</dt>
                        <dd class="col-sm-7">{{ $event->category->name ?? 'Unassigned' }}</dd>

                        <dt class="col-sm-5 text-muted">Department</dt>
                        <dd class="col-sm-7">{{ $event->department->name ?? 'Unassigned' }}</dd>

                        <dt class="col-sm-5 text-muted">Expected Participants</dt>
                        <dd class="col-sm-7">{{ $event->expected_participants ?? 'Not specified' }}</dd>

                        <dt class="col-sm-5 text-muted">Created By</dt>
                        <dd class="col-sm-7">{{ optional($event->admin)->name ?? 'System' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 fw-semibold">
                    Reports
                </div>
                <div class="card-body">
                    @if ($event->reports->isEmpty())
                        <p class="text-muted mb-0">No reports have been uploaded for this event yet.</p>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach ($event->reports as $report)
                                <a href="{{ route('event_reports.show', $report) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 fw-semibold">{{ $report->title }}</h6>
                                        <small class="text-muted">{{ $report->created_at->format('F d, Y') }}</small>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-muted"></i>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
