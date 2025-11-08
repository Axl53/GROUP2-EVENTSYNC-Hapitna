@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Category Details</h1>

    <div class="card">
        <div class="card-body">
            <h4>{{ $category->name }}</h4>
            <p><strong>Description:</strong> {{ $category->description ?? 'N/A' }}</p>
        </div>
    </div>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
