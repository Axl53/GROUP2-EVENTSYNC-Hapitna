@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Edit Activity Log</h1>

  <form action="{{ route('activity_logs.update', $activity_log) }}" method="POST">
    @csrf
    @method('PUT')
    @include('activity_logs._form')

    <div class="mt-4">
      <button class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
      <a href="{{ route('activity_logs.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
  </form>
</div>
@endsection
