@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Event</h1>

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.events.form')
        <button type="submit" class="btn btn-success mt-3">Simpan</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
@endsection
