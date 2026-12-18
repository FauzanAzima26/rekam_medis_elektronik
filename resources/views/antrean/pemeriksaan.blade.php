@extends('layouts.app')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="app-ecommerce">

        {{-- Page Header --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
            <div class="d-flex flex-column justify-content-center">
                <h4 class="mb-1">Pemeriksaan Pasien</h4>
                <p class="mb-0 text-muted">
                    Form pemeriksaan dan resep obat pasien
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('antrean-pemeriksaan.index') }}"
                    class="btn btn-label-secondary">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
        </div>

        <form id="formPemeriksaan"
            action="{{ route('pemeriksaan.store') }}"
            method="POST">
            @csrf

            <input type="hidden"
                id="pendaftaran_id"
                name="pendaftaran_id"
                value="{{ $pendaftaran->id }}">

            <div class="row">

                {{-- Kolom Utama --}}
                <div class="col-12 col-lg-8">

                    {{-- Keluhan dan Pemeriksaan Fisik --}}
                    <div class="card mb-6">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="ti ti-activity me-2"></i>
                                Keluhan dan Pemeriksaan Fisik
                            </h5>
                        </div>

                        <div class="card-body">
                            <div class="mb-4">
                                <label for="keluhan_utama" class="form-label">
                                    Keluhan Utama
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea class="form-control"
                                    id="keluhan_utama"
                                    name="keluhan_utama"
                                    rows="3"
                                    placeholder="Masukkan keluhan utama pasien"
                                    required></textarea>
                            </div>

                            <div class="row g-4">

                                <div class="col-md-6">
                                    <label for="tekanan_darah" class="form-label">
                                        Tekanan Darah
                                    </label>
                                    <input type="text"
                                        class="form-control"
                                        id="tekanan_darah"
                                        name="tekanan_darah"
                                        placeholder="Contoh: 120/80 mmHg">
                                </div>

                                <div class="col-md-6">
                                    <label for="suhu_tubuh" class="form-label">
                                        Suhu Tubuh (°C)
                                    </label>
                                    <input type="number"
                                        class="form-control"
                                        id="suhu_tubuh"
                                        name="suhu_tubuh"
                                        step="0.1"
                                        min="0"
                                        placeholder="Contoh: 36.5">
                                </div>

                                <div class="col-md-6">
                                    <label for="berat_badan" class="form-label">
                                        Berat Badan (kg)
                                    </label>
                                    <input type="number"
                                        class="form-control"
                                        id="berat_badan"
                                        name="berat_badan"
                                        step="0.01"
                                        min="0"
                                        placeholder="Contoh: 60">
                                </div>

                                <div class="col-md-6">
                                    <label for="tinggi_badan" class="form-label">
                                        Tinggi Badan (cm)
                                    </label>
                                    <input type="number"
                                        class="form-control"
                                        id="tinggi_badan"
                                        name="tinggi_badan"
                                        step="0.01"
                                        min="0"
                                        placeholder="Contoh: 165">
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Hasil Pemeriksaan --}}
                    <div class="card mb-6">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="ti ti-clipboard-check me-2"></i>
                                Hasil Pemeriksaan
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-4">
                                <label for="diagnosis" class="form-label">
                                    Diagnosis
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea class="form-control"
                                    id="diagnosis"
                                    name="diagnosis"
                                    rows="3"
                                    placeholder="Masukkan diagnosis pasien"
                                    required></textarea>

                                <div id="rekomendasiDiagnosis" class="mt-3"></div>
                            </div>

                            <div class="mb-4">
                                <label for="tindakan" class="form-label">
                                    Tindakan Medis
                                </label>

                                <textarea class="form-control"
                                    id="tindakan"
                                    name="tindakan"
                                    rows="3"
                                    placeholder="Masukkan tindakan medis yang dilakukan"></textarea>
                            </div>

                            <div>
                                <label for="catatan" class="form-label">
                                    Catatan Tambahan
                                </label>

                                <textarea class="form-control"
                                    id="catatan"
                                    name="catatan"
                                    rows="3"
                                    placeholder="Catatan tambahan jika diperlukan"></textarea>
                            </div>

                        </div>
                    </div>

                    {{-- Resep Obat --}}
                    <div class="card mb-6">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <i class="ti ti-pill me-2"></i>
                                        Resep Obat
                                    </h5>
                                    <small class="text-muted">
                                        Masukkan obat yang diresepkan kepada pasien.
                                    </small>
                                </div>

                                <button type="button"
                                    class="btn btn-sm btn-success"
                                    id="btnTambahObat">
                                    <i class="ti ti-plus me-1"></i>
                                    Tambah Obat
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div id="daftarResepObat">
                                {{-- Baris resep ditambahkan melalui JavaScript --}}
                            </div>
                        </div>
                    </div>

                    {{-- Tagihan Pemeriksaan --}}
                    <div class="card mb-6">
                        <div class="card-header">
                            <div>
                                <h5 class="card-title mb-1">
                                    <i class="ti ti-receipt me-2"></i>
                                    Tagihan Pemeriksaan
                                </h5>
                                <small class="text-muted">
                                    Masukkan rincian biaya pemeriksaan pasien.
                                </small>
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="mb-4">
                                <label for="biaya_pemeriksaan" class="form-label">
                                    Biaya Pemeriksaan (Rp)
                                </label>
                                <input type="number"
                                    class="form-control"
                                    id="biaya_pemeriksaan"
                                    name="biaya_pemeriksaan"
                                    min="0"
                                    value="0"
                                    placeholder="Masukkan biaya pemeriksaan">
                            </div>

                            <div class="mb-4">
                                <label for="biaya_tindakan" class="form-label">
                                    Biaya Tindakan (Rp)
                                </label>
                                <input type="number"
                                    class="form-control"
                                    id="biaya_tindakan"
                                    name="biaya_tindakan"
                                    min="0"
                                    value="0"
                                    placeholder="Masukkan biaya tindakan">
                            </div>

                            <div class="mb-4">
                                <label for="biaya_obat" class="form-label">
                                    Biaya Obat (Rp)
                                </label>
                                <input type="number"
                                    class="form-control"
                                    id="biaya_obat"
                                    name="biaya_obat"
                                    min="0"
                                    value="0"
                                    placeholder="Masukkan biaya obat">
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Total Tagihan</span>
                                <h4 class="text-success mb-0" id="totalTagihan">
                                    Rp 0
                                </h4>
                            </div>

                            <input type="hidden"
                                name="total_tagihan"
                                id="total_tagihan"
                                value="0">

                        </div>
                    </div>

                </div>

                {{-- Kolom Samping --}}
                <div class="col-12 col-lg-4">

                    {{-- Informasi Pasien --}}
                    <div class="card mb-6">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="ti ti-user me-2"></i>
                                Informasi Pasien
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-4">
                                <label class="form-label text-muted">
                                    Nama Pasien
                                </label>
                                <input type="text"
                                    class="form-control"
                                    value="{{ $pendaftaran->pasien->nama_lengkap }}"
                                    readonly>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted">
                                    No. Rekam Medis
                                </label>
                                <input type="text"
                                    class="form-control"
                                    id="no_rm"
                                    value="{{ $pendaftaran->pasien->no_rm }}"
                                    readonly>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted">
                                    No. Antrean
                                </label>
                                <input type="text"
                                    class="form-control"
                                    id="no_antrean"
                                    value="{{ $pendaftaran->no_antrean }}"
                                    readonly>
                            </div>

                            <div>
                                <label class="form-label text-muted">
                                    Tanggal Pemeriksaan
                                </label>
                                <input type="text"
                                    class="form-control"
                                    id="tanggal_pemeriksaan"
                                    value="{{ \Carbon\Carbon::parse($pendaftaran->tanggal_kunjungan)->format('d-m-Y') }}"
                                    readonly>
                            </div>

                        </div>
                    </div>

                    {{-- Aksi Pemeriksaan --}}
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="ti ti-settings me-2"></i>
                                Aksi Pemeriksaan
                            </h5>
                        </div>

                        <div class="card-body">
                            <p class="text-muted mb-4">
                                Pastikan hasil pemeriksaan dan resep obat sudah diisi dengan benar sebelum menyelesaikan pemeriksaan.
                            </p>

                            <button type="submit"
                                class="btn btn-success w-100"
                                id="btnSimpanPemeriksaan">
                                <i class="ti ti-device-floppy me-1"></i>
                                Simpan & Selesaikan
                            </button>

                            <a href="{{ route('antrean-pemeriksaan.index') }}"
                                class="btn btn-label-secondary w-100 mt-3">
                                Batal
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </form>

    </div>
</div>

@push('scripts')
<script src="{{ asset('assets/backend/pemeriksaan.js') }}"></script>
@endpush

@endsection