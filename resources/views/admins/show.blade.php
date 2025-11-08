@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Admin Details</h1>

    <div class="card">
        <div class="card-body">
            <h4>{{ $admin->name }}</h4>
            <p><strong>Email:</strong> {{ $admin->email }}</p>
        </div>
    </div>

    <a href="{{ route('admins.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
