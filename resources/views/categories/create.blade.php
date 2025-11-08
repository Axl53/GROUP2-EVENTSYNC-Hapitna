@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Category</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        @include('categories.partials.form', ['category' => new App\Models\Category])
        <button type="submit" class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
