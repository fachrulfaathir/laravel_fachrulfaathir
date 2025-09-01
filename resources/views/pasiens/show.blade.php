@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Pasien</h2>
    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $pasien->id }}</p>
            <p><strong>Nama:</strong> {{ $pasien->nama }}</p>
            <p><strong>Alamat:</strong> {{ $pasien->alamat }}</p>
            <p><strong>No Telp:</strong> {{ $pasien->no_telp }}</p>
            <p><strong>Rumah Sakit:</strong> {{ $pasien->rumahSakit->nama }}</p>
        </div>
    </div>
    <a href="{{ route('pasien.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
