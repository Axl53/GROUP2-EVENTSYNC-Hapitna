@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Department Details</h1>

    <div class="card">
        <div class="card-body">
            <h4>{{ $department->name }}</h4>
            <p><strong>Head:</strong> {{ $department->head_name ?? 'N/A' }}</p>
            <p><strong>Contact Info:</strong> {{ $department->contact_info ?? 'N/A' }}</p>
        </div>
    </div>

    <a href="{{ route('departments.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
