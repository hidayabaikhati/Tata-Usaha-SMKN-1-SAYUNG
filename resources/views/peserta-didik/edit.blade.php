@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container py-4" style="background-color: #f4f7f6; min-height: 100vh;">
    <form action="{{ route('peserta-didik.update', $pesertaDidik->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-11 mx-auto">
                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold text-dark mb-0">Update Data Siswa</h3>
                        <p class="text-muted">Hanya kolom identitas dasar dan domisili yang dapat diubah.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('peserta-didik.show', $pesertaDidik->id) }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>

                <div class="row g-4">
                    {{-- BAGIAN 1: DATA YANG BISA DIEDIT --}}
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="border-left: 5px solid #0d6efd !important;">
                            <h5 class="fw-bold mb-4 text-primary"><i class="fas fa-edit me-2"></i>Data Pribadi (Bisa Diedit)</h5>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">Nama Lengkap</label>
                                    <input type="text" class="form-control editable-input" name="nama" value="{{ $pesertaDidik->nama }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Jenis Kelamin</label>
                                    <select class="form-select editable-input" name="jk">
                                        <option value="L" {{ $pesertaDidik->jk == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ $pesertaDidik->jk == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Agama</label>
                                    <input type="text" class="form-control editable-input" name="agama" value="{{ $pesertaDidik->agama }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Tempat Lahir</label>
                                    <input type="text" class="form-control editable-input" name="tempat_lahir" value="{{ $pesertaDidik->tempat_lahir }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Anak Ke-</label>
                                    <input type="number" class="form-control editable-input" name="anak_ke" value="{{ $pesertaDidik->anak_ke }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Jml Saudara</label>
                                    <input type="number" class="form-control editable-input" name="jumlah_saudara_kandung" value="{{ $pesertaDidik->jumlah_saudara_kandung }}">
                                </div>
                            </div>

                            <h5 class="fw-bold mb-4 mt-5 text-success"><i class="fas fa-map-marked-alt me-2"></i>Alamat & Domisili (Bisa Diedit)</h5>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">Alamat Jalan</label>
                                    <input type="text" class="form-control editable-input" name="alamat" value="{{ $pesertaDidik->alamat }}">
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label small fw-bold">RT</label>
                                    <input type="text" class="form-control editable-input" name="rt" value="{{ $pesertaDidik->rt }}">
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label small fw-bold">RW</label>
                                    <input type="text" class="form-control editable-input" name="rw" value="{{ $pesertaDidik->rw }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Dusun</label>
                                    <input type="text" class="form-control editable-input" name="dusun" value="{{ $pesertaDidik->dusun }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Kelurahan</label>
                                    <input type="text" class="form-control editable-input" name="kelurahan" value="{{ $pesertaDidik->kelurahan }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Kecamatan</label>
                                    <input type="text" class="form-control editable-input" name="kecamatan" value="{{ $pesertaDidik->kecamatan }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Kode Pos</label>
                                    <input type="text" class="form-control editable-input" name="kode_pos" value="{{ $pesertaDidik->kode_pos }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Transportasi</label>
                                    <input type="text" class="form-control editable-input" name="alat_transportasi" value="{{ $pesertaDidik->alat_transportasi }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BAGIAN 2: DATA PERMANEN (LOCKED) --}}
                    <div class="col-md-5">
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-light shadow-none">
                            <h5 class="fw-bold mb-4 text-muted"><i class="fas fa-lock me-2"></i>Data Permanen (Terkunci)</h5>
                            
                            <div class="locked-group mb-4">
                                <label class="detail-label">NIPD / NISN</label>
                                <div class="row g-2">
                                    <div class="col-6"><input type="text" class="form-control locked-input" value="{{ $pesertaDidik->nipd }}" readonly></div>
                                    <div class="col-6"><input type="text" class="form-control locked-input text-danger" value="{{ $pesertaDidik->nisn }}" readonly></div>
                                </div>
                            </div>

                            <div class="locked-group mb-4">
                                <label class="detail-label">NIK / Tgl Lahir</label>
                                <div class="row g-2">
                                    <div class="col-6"><input type="text" class="form-control locked-input" value="{{ $pesertaDidik->nik }}" readonly></div>
                                    <div class="col-6"><input type="text" class="form-control locked-input" value="{{ $pesertaDidik->tanggal_lahir }}" readonly></div>
                                </div>
                            </div>

                            <div class="locked-group mb-4">
                                <label class="detail-label">Orang Tua (Ayah & Ibu)</label>
                                <input type="text" class="form-control locked-input mb-2" value="Ayah: {{ $pesertaDidik->nama_ayah }}" readonly>
                                <input type="text" class="form-control locked-input" value="Ibu: {{ $pesertaDidik->nama_ibu }}" readonly>
                            </div>

                            <div class="locked-group mb-4">
                                <label class="detail-label">Data Sekolah & Bank</label>
                                <input type="text" class="form-control locked-input mb-2" value="Rombel: {{ $pesertaDidik->rombel_saat_ini }}" readonly>
                                <input type="text" class="form-control locked-input mb-2" value="Bank: {{ $pesertaDidik->bank }}" readonly>
                                <input type="text" class="form-control locked-input" value="No. Rek: {{ $pesertaDidik->nomor_rekening_bank }}" readonly>
                            </div>

                            <div class="locked-group">
                                <label class="detail-label">Data Geo & Fisik</label>
                                <div class="row g-2">
                                    <div class="col-6"><small class="text-muted d-block">Lintang</small><input type="text" class="form-control locked-input" value="{{ $pesertaDidik->lintang }}" readonly></div>
                                    <div class="col-6"><small class="text-muted d-block">Bujur</small><input type="text" class="form-control locked-input" value="{{ $pesertaDidik->bujur }}" readonly></div>
                                    <div class="col-12"><small class="text-muted d-block mt-2">Jarak Rumah ke Sekolah</small><input type="text" class="form-control locked-input" value="{{ $pesertaDidik->jarak_rumah_ke_sekolah }} KM" readonly></div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info border-0 rounded-4 p-3 small">
                            <i class="fas fa-info-circle me-2"></i>Jika terdapat kesalahan pada <strong>Data Permanen</strong>, silakan lakukan update melalui sinkronisasi ulang dengan Aplikasi Dapodik pusat.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f7f6; }
    
    /* Style untuk kolom yang bisa diedit */
    .editable-input { border: 2px solid #e2e8f0; border-radius: 12px; padding: 12px 15px; font-weight: 700; color: #1e293b; transition: all 0.3s; }
    .editable-input:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); background-color: #fff; }
    
    /* Style untuk kolom yang terkunci */
    .locked-input { background-color: #f1f5f9 !important; border: 1px solid #cbd5e1 !important; color: #94a3b8 !important; font-weight: 600; font-size: 0.9rem; border-radius: 8px; cursor: not-allowed; }
    
    .detail-label { font-size: 0.7rem; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; display: block; }
    .btn-light { background: white; font-weight: 600; }
</style>
@endsection