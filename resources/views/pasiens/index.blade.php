@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Data Pasien</h1>
    <a href="{{ route('pasiens.create') }}" class="btn btn-primary mb-3">Tambah Pasien</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Tanggal Lahir</th>
            <th>Aksi</th>
        </tr>
        @foreach ($pasiens as $pasien)
        <tr>
            <td>{{ $pasien->id }}</td>
            <td>{{ $pasien->nama }}</td>
            <td>{{ $pasien->alamat }}</td>
            <td>{{ $pasien->telepon }}</td>
            <td>{{ $pasien->tanggal_lahir }}</td>
            <td>
                <a href="{{ route('pasiens.show', $pasien->id) }}" class="btn btn-info btn-sm">Lihat</a>
                <a href="{{ route('pasiens.edit', $pasien->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('pasiens.destroy', $pasien->id) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    {{ $pasiens->links() }}
</div>
@endsection
