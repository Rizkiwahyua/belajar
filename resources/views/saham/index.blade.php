@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Data Saham</h4>
    <a href="/saham/create" class="btn btn-primary">+ Tambah Data</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-success">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Perusahaan</th>
            <th>Tentang</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($saham as $shm)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $shm->nama }}</td>
            <td>{{ $shm->perusahaan }}</td>
            <td>{{ $shm->tentang }}</td>
            <td>
                <a href="/saham/edit/{{ $shm->id }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="/saham/delete/{{ $shm->id }}" class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin mau hapus bestie?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
<div class="mt-3">
    {{ $saham->links() }}
</div>
