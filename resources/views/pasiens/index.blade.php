@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Pasien</h2>
    <div class="mb-3">
        <label>Filter Rumah Sakit</label>
        <select id="filterRs" class="form-select">
            <option value="">-- Semua Rumah Sakit --</option>
            @foreach($rumahSakits as $rs)
                <option value="{{ $rs->id }}" {{ $rumahSakitId==$rs->id?'selected':'' }}>
                    {{ $rs->nama }}
                </option>
            @endforeach
        </select>
    </div>
    <a href="{{ route('pasien.create') }}" class="btn btn-primary mb-3">Tambah Pasien</a>

    <table class="table table-bordered" id="pasienTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th>Rumah Sakit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="pasienBody">
            @foreach($data as $pasien)
            <tr id="row-{{ $pasien->id }}">
                <td>{{ $pasien->id }}</td>
                <td>{{ $pasien->nama }}</td>
                <td>{{ $pasien->alamat }}</td>
                <td>{{ $pasien->no_telp }}</td>
                <td>{{ $pasien->rumahSakit->nama }}</td>
                <td>
                    <a href="{{ route('pasien.show',$pasien->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('pasien.edit',$pasien->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm deleteBtn" data-id="{{ $pasien->id }}">Hapus</button>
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
            if(confirm("Yakin hapus pasien?")) {
                fetch(`/pasien/${id}`, {
                    method: "DELETE",
                    headers: {"X-CSRF-TOKEN": "{{ csrf_token() }}"}
                }).then(res => res.json())
                  .then(data => {
                    if(data.success) {
                        document.getElementById(`row-${id}`).remove();
                    }
                });
            }
        });
    });

    document.getElementById("filterRs").addEventListener("change", function(){
        let rsId = this.value;
        fetch(`/pasien?rumah_sakit_id=${rsId}`, {
            headers: {"X-Requested-With":"XMLHttpRequest"}
        }).then(res => res.text())
          .then(html => {
            let parser = new DOMParser();
            let doc = parser.parseFromString(html,"text/html");
            let newTbody = doc.querySelector("#pasienBody");
            document.getElementById("pasienBody").innerHTML = newTbody.innerHTML;
          });
    });
});
</script>
@endsection
