@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Event</h1>

    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.events.form', ['event' => $event])

        <button type="submit" class="btn btn-primary mt-3">Update</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>
</div>
@endsection
