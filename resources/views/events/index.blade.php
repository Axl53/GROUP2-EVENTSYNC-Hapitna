@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Events</h1>

    @auth('admin')
        <a href="{{ route('events.create') }}" class="btn btn-primary mb-3">Add Event</a>
    @endauth

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Date</th>
                <th>Venue</th>
                <th>Status</th>
                <th>Category</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($events as $event)
            <tr>
                <td>{{ $event->id }}</td>
                <td>{{ $event->title }}</td>
                <td>{{ $event->date }}</td>
                <td>{{ $event->venue }}</td>
                <td>{{ ucfirst($event->status) }}</td>
                <td>{{ $event->category->name ?? 'N/A' }}</td>
                <td>{{ $event->department->name ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('events.show', $event) }}" class="btn btn-info btn-sm">View</a>
                    @auth('admin')
                        <a href="{{ route('events.edit', $event) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    @endauth
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
