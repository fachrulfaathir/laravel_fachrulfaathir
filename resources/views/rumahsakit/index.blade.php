@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Rumah Sakit</h2>
    <a href="{{ route('rumah-sakit.create') }}" class="btn btn-primary mb-3">Tambah Rumah Sakit</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered" id="rsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $rs)
            <tr id="row-{{ $rs->id }}">
                <td>{{ $rs->id }}</td>
                <td>{{ $rs->nama }}</td>
                <td>{{ $rs->alamat }}</td>
                <td>{{ $rs->email }}</td>
                <td>{{ $rs->telepon }}</td>
                <td>
                    <a href="{{ route('rumah-sakit.show',$rs->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('rumah-sakit.edit',$rs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm deleteBtn" data-id="{{ $rs->id }}">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".deleteBtn").forEach(btn => {
        btn.addEventListener("click", function(){
            let id = this.dataset.id;
            if(confirm("Yakin hapus data?")) {
                fetch(`/rumah-sakit/${id}`, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                }).then(res => res.json())
                  .then(data => {
                    if(data.success) {
                        document.getElementById(`row-${id}`).remove();
                    }
                });
            }
        });
    });
});
</script>
@endsection
