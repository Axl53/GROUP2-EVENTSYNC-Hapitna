<div class="grid grid-cols-1 gap-4">
  <div>
    <label class="block text-sm font-medium">Admin</label>
    <select name="admin_id" class="w-full border rounded p-2">
      <option value="">-- Select Admin --</option>
      @foreach($admins ?? \App\Models\Admin::all() as $admin)
        <option value="{{ $admin->id }}" @selected(old('admin_id', $activity_log->admin_id ?? '') == $admin->id)>
          {{ $admin->name }}
        </option>
      @endforeach
    </select>
    @error('admin_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium">Action</label>
    <input type="text" name="action" value="{{ old('action', $activity_log->action ?? '') }}" class="w-full border rounded p-2">
    @error('action') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>

  <div>
    <label class="block text-sm font-medium">Details</label>
    <textarea name="details" rows="4" class="w-full border rounded p-2">{{ old('details', $activity_log->details ?? '') }}</textarea>
    @error('details') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
  </div>
</div>
