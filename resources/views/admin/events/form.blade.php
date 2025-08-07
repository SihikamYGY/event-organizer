@php
    $event = $event ?? null;
@endphp

<div class="mb-3">
    <label for="name" class="form-label">Nama Event</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $event->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control">{{ old('description', $event->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="start_time" class="form-label">Waktu Mulai</label>
    <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time', isset($event) ? \Carbon\Carbon::parse($event->start_time)->format('Y-m-d\TH:i') : '') }}" required>
</div>

<div class="mb-3">
    <label for="end_time" class="form-label">Waktu Selesai</label>
    <input type="datetime-local" name="end_time" class="form-control" value="{{ old('end_time', isset($event) && $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('Y-m-d\TH:i') : '') }}">
</div>

<div class="mb-3">
    <label for="location" class="form-label">Lokasi</label>
    <input type="text" name="location" class="form-control" value="{{ old('location', $event->location ?? '') }}">
</div>

<div class="mb-3">
    <label for="organizer" class="form-label">Penyelenggaraan</label>
    <input type="text" name="organizer" class="form-control" value="{{ old('organizer', $event->organizer ?? '') }}">
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" class="form-select">
        <option value="scheduled" {{ old('status', $event->status ?? '') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
        <option value="ongoing" {{ old('status', $event->status ?? '') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
        <option value="completed" {{ old('status', $event->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
    </select>
</div>

<div class="mb-3">
    <label for="capacity" class="form-label">Kapasitas</label>
    <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $event->capacity ?? '') }}">
</div>

<div class="mb-3">
    <label for="tags" class="form-label">Tags (pisahkan dengan koma)</label>
    <input type="text" name="tags" class="form-control" value="{{ old('tags', $event->tags ?? '') }}">
</div>

<div class="mb-3">
    <label for="category" class="form-label">Kategori</label>
    <input type="text" name="category" class="form-control" value="{{ old('category', $event->category ?? '') }}">
</div>

<div class="mb-3">
    <label for="is_public" class="form-label">Publik?</label>
    <select name="is_public" class="form-select">
        <option value="1" {{ old('is_public', $event->is_public ?? true) ? 'selected' : '' }}>Ya</option>
        <option value="0" {{ old('is_public', $event->is_public ?? false) == false ? 'selected' : '' }}>Tidak</option>
    </select>
</div>

<div class="mb-3">
    <label for="image" class="form-label">Gambar (opsional)</label>
    <input type="file" name="image" class="form-control">
    @if (!empty($event->image))
        <img src="{{ asset('storage/' . $event->image) }}" alt="Event Image" class="mt-2" width="150">
    @endif
</div>
