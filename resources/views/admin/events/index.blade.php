@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Daftar Event</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.events.create') }}" class="btn btn-primary mb-3">➕ Tambah Event</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Waktu Mulai</th>
                <th>Status</th>
                <th>Publik</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($events as $event)
            <tr>
                <td>{{ $event->name }}</td>
                <td>{{ $event->start_time }}</td>
                <td>{{ $event->status }}</td>
                <td>{{ $event->is_public ? 'Ya' : 'Tidak' }}</td>
                <td>
                    <a href="{{ route('admin.events.show', $event) }}" class="btn btn-info btn-sm">Lihat</a>
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus event ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $events->links() }}
</div>
@endsection
