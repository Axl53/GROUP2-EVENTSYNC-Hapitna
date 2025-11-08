@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Event</h1>

    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('events.partials.form', ['event' => new App\Models\Event])
        <button type="submit" class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
