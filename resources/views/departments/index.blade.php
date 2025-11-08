@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Departments</h1>

    <a href="{{ route('departments.create') }}" class="btn btn-primary mb-3">Add Department</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Head</th>
                <th>Contact Info</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($departments as $department)
            <tr>
                <td>{{ $department->id }}</td>
                <td>{{ $department->name }}</td>
                <td>{{ $department->head_name ?? 'N/A' }}</td>
                <td>{{ $department->contact_info ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('departments.show', $department) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('departments.edit', $department) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
