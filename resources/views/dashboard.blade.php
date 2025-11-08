@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Event Dashboard</h1>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Events</h5>
                    <p class="display-6 text-primary">{{ \App\Models\Event::count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Upcoming</h5>
                    <p class="display-6 text-success">{{ \App\Models\Event::where('status', 'upcoming')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Completed</h5>
                    <p class="display-6 text-secondary">{{ \App\Models\Event::where('status', 'completed')->count() }}</p>
                </div>
            </div>
        </div>

        {{-- <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Cancelled</h5>
                    <p class="display-6 text-danger">{{ \App\Models\Event::where('status', 'cancelled')->count() }}</p>
                </div>
            </div>
        </div> --}}
    </div>

    <hr class="my-5">

    <h4>📅 Event Calendar</h4>
    <div id="calendar" class="mt-4"></div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let calendarEl = document.getElementById('calendar');

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        events: '{{ route('dashboard.events') }}',
        eventClick: function(info) {
            alert('Event: ' + info.event.title + '\nDate: ' + info.event.start.toLocaleDateString());
        }
    });

    calendar.render();
});
</script>
@endpush
