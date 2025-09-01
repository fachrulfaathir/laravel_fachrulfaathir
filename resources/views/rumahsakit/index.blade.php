@extends('layouts.app')

@section('content')
<div class="card p-4 shadow">
    <h3>Data Rumah Sakit</h3>
    <form method="POST" action="{{ route('rumah-sakit.store') }}">
        @csrf
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="alamat" placeholder="Alamat" required>
        <input type="text" name="email" placeholder="Email">
        <input type="text" name="telepon" placeholder="Telepon">
        <button class="btn btn-primary">Tambah</button>
    </form>
    <hr>
    <table class="table table-bordered">
        <tr><th>Nama</th><th>Alamat</th><th>Email</th><th>Telepon</th><th>Aksi</th></tr>
        @foreach($data as $rs)
        <tr id="row-{{ $rs->id }}">
            <td>{{ $rs->nama }}</td>
            <td>{{ $rs->alamat }}</td>
            <td>{{ $rs->email }}</td>
            <td>{{ $rs->telepon }}</td>
            <td>
                <button class="btn btn-danger btn-sm" onclick="hapus({{ $rs->id }})">Hapus</button>
            </td>
        </tr>
        @endforeach
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function hapus(id){
    if(confirm("Yakin hapus?")){
        $.ajax({
            url: '/rumahsakit/'+id,
            type: 'DELETE',
            data: {_token:'{{ csrf_token() }}'},
            success: function(res){
                $('#row-'+id).remove();
            }
        });
    }
}
</script>
@endsection
