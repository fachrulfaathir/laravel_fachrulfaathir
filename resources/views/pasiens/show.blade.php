@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Pasien</h1>
    <p><strong>Nama:</strong> {{ $pasien->nama }}</p>
    <p><strong>Alamat:</strong> {{ $pasien->alamat }}</p>
    <p><strong>Telepon:</strong> {{ $pasien->telepon }}</p>
    <p><strong>Tanggal Lahir:</strong> {{ $pasien->tanggal_lahir }}</p>
    <a href="{{ route('pasiens.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
