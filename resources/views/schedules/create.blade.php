@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Add Schedule</h1>

  <form action="{{ route('schedules.store') }}" method="POST">
    @csrf
    @include('schedules._form')

    <div class="mt-4">
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
      <a href="{{ route('schedules.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
  </form>
</div>
@endsection
