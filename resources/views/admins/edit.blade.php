@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Admin</h1>

    <form action="{{ route('admins.update', $admin) }}" method="POST">
        @csrf @method('PUT')
        @include('admins.partials.form', ['admin' => $admin])
        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>
@endsection
