@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        Tambah Data Guru
    </div>

    <div class="card-body">
        <form action="{{ route('guru.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control">
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control">
                    <option>Pria</option>
                    <option>Wanita</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Bidang Studi</label>
                <input type="text" name="bidang_studi" class="form-control">
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="/guru" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
</div>

@endsection