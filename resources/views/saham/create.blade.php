@extends('layouts.app')

@section('content')
<h4>Tambah Data Saham</h4>

<form action="/saham/store" method="POST">
@csrf
<div class="mb-3">
    <input type="text" name="nama" class="form-control" placeholder="Nama" required>
</div>
<div class="mb-3">
    <input type="text" name="perusahaan" class="form-control" placeholder="Perusahaan" required>
</div>
<div class="mb-3">
    <input type="text" name="tentang" class="form-control" placeholder="Tentang" required>
</div>
<button class="btn btn-success">Simpan</button>
<a href="/saham" class="btn btn-secondary">Kembali</a>
</form>
@endsection
