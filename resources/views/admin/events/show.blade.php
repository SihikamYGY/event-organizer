@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $event->name }}</h1>

    @if ($event->image)
        <img src="{{ asset('storage/' . $event->image) }}" alt="Gambar" class="mb-3" width="300">
    @endif

    <p><strong>Deskripsi:</strong> {{ $event->description }}</p>
    <p><strong>Mulai:</strong> {{ $event->start_time }}</p>
    <p><strong>Selesai:</strong> {{ $event->end_time }}</p>
    <p><strong>Lokasi:</strong> {{ $event->location }}</p>
    <p><strong>Penyelenggara:</strong> {{ $event->organizer }}</p>
    <p><strong>Kategori:</strong> {{ $event->category }}</p>
    <p><strong>Tags:</strong> {{ $event->tags }}</p>
    <p><strong>Status:</strong> {{ $event->status }}</p>
    <p><strong>Publik:</strong> {{ $event->is_public ? 'Ya' : 'Tidak' }}</p>

    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary mt-3">⬅ Kembali</a>
</div>
@endsection
