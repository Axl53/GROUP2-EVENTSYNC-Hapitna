@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Event</h1>

    <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('events.partials.form', ['event' => $event])
        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>
@endsection
 