@extends('layouts.app')

@section('content')
<div class="card p-4 shadow">
    <h3>Selamat Datang, {{ auth()->user()->name }}</h3>
    <p>Username: {{ auth()->user()->username }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger">Logout</button>
    </form>
</div>
@endsection
