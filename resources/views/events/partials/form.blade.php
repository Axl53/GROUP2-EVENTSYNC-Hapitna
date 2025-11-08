<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $event->title) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $event->description) }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="{{ old('date', $event->date) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Time</label>
        <input type="time" name="time" class="form-control" value="{{ old('time', $event->time) }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Venue</label>
    <input type="text" name="venue" class="form-control" value="{{ old('venue', $event->venue) }}">
</div>

<div class="mb-3">
    <label class="form-label">Expected Participants</label>
    <input type="number" name="expected_participants" class="form-control"
        value="{{ old('expected_participants', $event->expected_participants) }}">
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        @foreach (['upcoming', 'completed', 'cancelled'] as $status)
            <option value="{{ $status }}" {{ old('status', $event->status) == $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select">
        <option value="">Select Category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Department</label>
    <select name="department_id" class="form-select">
        <option value="">Select Department</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" {{ old('department_id', $event->department_id) == $department->id ? 'selected' : '' }}>
                {{ $department->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- <div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control">
    @if($event->image)
        <img src="{{ asset('storage/'.$event->image) }}" alt="Event Image" class="mt-2" width="100">
    @endif
</div> --}}
