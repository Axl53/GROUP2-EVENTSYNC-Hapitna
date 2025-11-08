<div class="grid grid-cols-1 gap-4">
  <div>
    <label class="block text-sm font-medium">Event</label>
    <select name="event_id" class="w-full border rounded p-2">
      <option value="">-- Select Event --</option>
      @foreach($events ?? \App\Models\Event::all() as $event)
        <option value="{{ $event->id }}" @selected(old('event_id', $event_report->event_id ?? '') == $event->id)>
          {{ $event->title }}
        </option>
      @endforeach
    </select>
    @error('event_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium">Actual Attendees</label>
    <input type="number" name="actual_attendees" min="0" value="{{ old('actual_attendees', $event_report->actual_attendees ?? 0) }}" class="w-full border rounded p-2">
    @error('actual_attendees') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium">Remarks</label>
    <textarea name="remarks" rows="4" class="w-full border rounded p-2">{{ old('remarks', $event_report->remarks ?? '') }}</textarea>
    @error('remarks') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>
</div>
