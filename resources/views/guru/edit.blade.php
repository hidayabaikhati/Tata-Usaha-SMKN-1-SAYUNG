@extends('layouts.app')

@section('content')

<div class="container">

<h3>Edit Peserta Didik</h3>

<form action="{{ route('peserta-didik.update', $pesertaDidik->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="{{ $pesertaDidik->nama }}">
</div>

<div class="mb-3">
<label>NIPD</label>
<input type="text" name="nipd" class="form-control" value="{{ $pesertaDidik->nipd }}">
</div>

<div class="mb-3">
<label>NISN</label>
<input type="text" name="nisn" class="form-control" value="{{ $pesertaDidik->nisn }}">
</div>

<div class="mb-3">
<label>NIK</label>
<input type="text" name="nik" class="form-control" value="{{ $pesertaDidik->nik }}">
</div>

<div class="mb-3">
<label>Jenis Kelamin</label>
<select name="jk" class="form-control">
<option value="L" {{ $pesertaDidik->jk == 'L' ? 'selected' : '' }}>Laki Laki</option>
<option value="P" {{ $pesertaDidik->jk == 'P' ? 'selected' : '' }}>Perempuan</option>
</select>
</div>

<div class="mb-3">
<label>Tempat Lahir</label>
<input type="text" name="tempat_lahir" class="form-control" value="{{ $pesertaDidik->tempat_lahir }}">
</div>

<div class="mb-3">
<label>Tanggal Lahir</label>
<input type="date" name="tanggal_lahir" class="form-control" value="{{ $pesertaDidik->tanggal_lahir }}">
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('peserta-didik.index') }}" class="btn btn-secondary">Kembali</a>

</form>

</div>

@endsection