@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Category</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf @method('PUT')
        @include('categories.partials.form', ['category' => $category])
        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>
@endsection
