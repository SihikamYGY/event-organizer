@extends('layouts.app')
@section('content')
    <div class="container">
        <h1 style="color: black">Welcome to the Toy Dashboard</h1>
        <p>Hello, {{ Auth::user()->name }} ({{ Auth::user()->role }})</p>
    </div>
@endsection
