@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Rumah Sakit</h2>
    <form method="POST" action="{{ route('rumah-sakit.update',$rs->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Rumah Sakit</label>
            <input type="text" name="nama" class="form-control" value="{{ $rs->nama }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $rs->alamat }}</textarea>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $rs->email }}">
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="{{ $rs->telepon }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
