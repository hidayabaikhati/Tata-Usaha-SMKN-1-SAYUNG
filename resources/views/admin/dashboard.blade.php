@extends('layouts.app') <!-- Bukan layouts.app -->

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin SKANSAY</h4>
        </div>
        <div class="card-body">
            <h5>Selamat Datang, {{ Auth::guard('admin')->user()->username }}!</h5>
            <p>Anda berhasil masuk ke sistem kendali Admin.</p>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5>Admin</h5>
                            <h2>{{ Auth::guard('admin')->user()->username }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
