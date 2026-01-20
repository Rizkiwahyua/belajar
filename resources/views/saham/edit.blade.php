@extends('layouts.app')

@section('content')
<h4>Edit Data Saham</h4>

<form action="/saham/update/{{ $saham->id }}" method="POST">
@csrf
<div class="mb-3">
    <input type="text" name="nama" class="form-control" value="{{ $saham->nama }}" required>
</div>
<div class="mb-3">
    <input type="text" name="perusahaan" class="form-control" value="{{ $saham->perusahaan }}" required>
</div>
<div class="mb-3">
    <input type="text" name="tentang" class="form-control" value="{{ $saham->tentang }}" required>
</div>
<button class="btn btn-warning">Update</button>
<a href="/saham" class="btn btn-secondary">Kembali</a>
</form>
@endsection
