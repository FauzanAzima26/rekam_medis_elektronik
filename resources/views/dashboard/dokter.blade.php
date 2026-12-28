@extends('layouts.app')

@section('content')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-6">
            <div>
                <h4 class="mb-1">Dashboard Dokter</h4>
                <p class="text-muted mb-0">
                    Ringkasan aktivitas pelayanan medis hari ini.
                </p>
            </div>
            <span class="badge bg-label-success">
                <i class="ti ti-calendar me-1"></i>
                {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>

        {{-- KPI --}}
        <div class="row g-4 mb-6">

            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="mb-1">Antrean Hari Ini</p>
                                <h4 class="mb-1">12</h4>
                                <small class="text-warning">Pasien menunggu</small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="ti ti-users ti-md"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="mb-1">Pemeriksaan Hari Ini</p>
                                <h4 class="mb-1">8</h4>
                                <small class="text-success">Sudah diperiksa</small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="ti ti-stethoscope ti-md"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="mb-1">Belum Diperiksa</p>
                                <h4 class="mb-1">4</h4>
                                <small class="text-warning">Menunggu pelayanan</small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="ti ti-clock ti-md"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="mb-1">Total Pemeriksaan</p>
                                <h4 class="mb-1">125</h4>
                                <small class="text-info">Akumulasi pemeriksaan</small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="ti ti-clipboard-check ti-md"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- GRAFIK DAN RINGKASAN --}}
        <div class="row g-4 mb-6">

            <div class="col-xl-8 col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Tren Pemeriksaan</h5>
                        <small class="text-muted">Aktivitas pemeriksaan selama 7 hari terakhir</small>
                    </div>
                    <div class="card-body">
                        <div id="grafikPemeriksaanDokter" style="min-height: 300px;">
                            {{-- Grafik akan ditambahkan pada tahap integrasi --}}
                            <div class="d-flex justify-content-center align-items-center h-100 text-muted">
                                Grafik pemeriksaan
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Ringkasan Pelayanan</h5>
                        <small class="text-muted">Aktivitas hari ini</small>
                    </div>
                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total antrean</span>
                            <strong>12</strong>
                        </div>

                        <div class="progress mb-4" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 66.67%"></div>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Sudah diperiksa</span>
                            <strong class="text-success">8</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Belum diperiksa</span>
                            <strong class="text-warning">4</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Persentase pelayanan</span>
                            <strong>66,67%</strong>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- ANTREAN PASIEN --}}
        <div class="card mb-6">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">Antrean Pasien Hari Ini</h5>
                    <small class="text-muted">Daftar pasien yang membutuhkan pelayanan medis</small>
                </div>
                <a href="{{ route('antrean-pemeriksaan.index') }}"
                    class="btn btn-sm btn-label-success">
                    Lihat Antrean
                    <i class="ti ti-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No. Antrean</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Jenis Kunjungan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>A-001</td>
                            <td>RM-001</td>
                            <td>Pasien A</td>
                            <td>Umum</td>
                            <td><span class="badge bg-label-warning">Menunggu</span></td>
                        </tr>
                        <tr>
                            <td>A-002</td>
                            <td>RM-002</td>
                            <td>Pasien B</td>
                            <td>Umum</td>
                            <td><span class="badge bg-label-success">Selesai</span></td>
                        </tr>
                        <tr>
                            <td>A-003</td>
                            <td>RM-003</td>
                            <td>Pasien C</td>
                            <td>Kontrol</td>
                            <td><span class="badge bg-label-warning">Menunggu</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- RIWAYAT PEMERIKSAAN --}}
        <div class="card mb-6">
            <div class="card-header">
                <h5 class="card-title mb-0">Riwayat Pemeriksaan Terbaru</h5>
                <small class="text-muted">Daftar pemeriksaan yang telah dilakukan</small>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Diagnosis</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>29 Des 2026</td>
                            <td>RM-001</td>
                            <td>Pasien A</td>
                            <td>ISPA</td>
                            <td>Pemberian obat</td>
                        </tr>
                        <tr>
                            <td>29 Des 2026</td>
                            <td>RM-002</td>
                            <td>Pasien B</td>
                            <td>Gastritis</td>
                            <td>Terapi obat</td>
                        </tr>
                        <tr>
                            <td>28 Des 2026</td>
                            <td>RM-003</td>
                            <td>Pasien C</td>
                            <td>Demam</td>
                            <td>Pemeriksaan umum</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div class="content-backdrop fade"></div>
</div>

@endsection