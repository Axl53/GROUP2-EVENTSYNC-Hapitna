@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Edit Event Report</h1>

  <form action="{{ route('event_reports.update', $event_report) }}" method="POST">
    @csrf
    @method('PUT')
    @include('event_reports._form')

    <div class="mt-4">
      <button class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
      <a href="{{ route('event_reports.index') }}" class="ml-2 text-gray-600">Cancel</a>
    </div>
  </form>
</div>
@endsection
