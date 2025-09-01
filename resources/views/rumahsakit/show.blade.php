@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Rumah Sakit</h2>
    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $rs->id }}</p>
            <p><strong>Nama:</strong> {{ $rs->nama }}</p>
            <p><strong>Alamat:</strong> {{ $rs->alamat }}</p>
            <p><strong>Email:</strong> {{ $rs->email }}</p>
            <p><strong>Telepon:</strong> {{ $rs->telepon }}</p>
        </div>
    </div>
    <a href="{{ route('rumah-sakit.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
