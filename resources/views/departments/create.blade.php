@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Department</h1>

    <form action="{{ route('departments.store') }}" method="POST">
        @csrf
        @include('departments.partials.form', ['department' => new App\Models\Department])
        <button type="submit" class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
