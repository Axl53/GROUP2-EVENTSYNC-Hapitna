@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Admin</h1>

    <form action="{{ route('admins.store') }}" method="POST">
        @csrf
        @include('admins.partials.form', ['admin' => new App\Models\Admin])
        <button type="submit" class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
