@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Pasien</h2>
    <form method="POST" action="{{ route('pasien.update',$pasien->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Pasien</label>
            <input type="text" name="nama" class="form-control" value="{{ $pasien->nama }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $pasien->alamat }}</textarea>
        </div>
        <div class="mb-3">
            <label>No Telp</label>
            <input type="text" name="no_telp" class="form-control" value="{{ $pasien->no_telp }}">
        </div>
        <div class="mb-3">
            <label>Rumah Sakit</label>
            <select name="rumah_sakit_id" class="form-select" required>
                @foreach($rumahSakits as $rs)
                    <option value="{{ $rs->id }}" {{ $pasien->rumah_sakit_id==$rs->id?'selected':'' }}>
                        {{ $rs->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
