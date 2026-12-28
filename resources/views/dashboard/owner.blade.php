@extends('layouts.app')

@section('content')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- HEADER --}}
        <div class="mb-6">
            <h4 class="mb-1">Dashboard OWNER</h4>
            <p class="text-muted mb-0">
                Ringkasan kondisi dan aktivitas operasional klinik.
            </p>
        </div>

        {{-- KPI UTAMA --}}
        <div class="row g-4 mb-6">

            <div class="col-sm-6 col-xl-3">
                <div class="card card-border-shadow-primary border shadow-none h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="ti ti-users ti-28px"></i>
                                </span>
                            </div>
                            <span class="badge bg-label-primary">Pasien</span>
                        </div>
                        <h3 class="mb-1">{{ number_format($totalPasien, 0, ',', '.') }}</h3>
                        <p class="mb-0 fw-medium">Total Pasien</p>
                        <small class="text-muted">Pasien terdaftar aktif</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-border-shadow-info border shadow-none h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="ti ti-calendar-check ti-28px"></i>
                                </span>
                            </div>
                            <span class="badge bg-label-info">Hari ini</span>
                        </div>
                        <h3 class="mb-1">{{ number_format($kunjunganHariIni, 0, ',', '.') }}</h3>
                        <p class="mb-0 fw-medium">Kunjungan Hari Ini</p>
                        <small class="text-muted">Pendaftaran pasien</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-border-shadow-success border shadow-none h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="ti ti-stethoscope ti-28px"></i>
                                </span>
                            </div>
                            <span class="badge bg-label-success">Pelayanan</span>
                        </div>
                        <h3 class="mb-1">{{ number_format($pemeriksaanHariIni, 0, ',', '.') }}</h3>
                        <p class="mb-0 fw-medium">Pemeriksaan Hari Ini</p>
                        <small class="text-muted">Pemeriksaan tersimpan</small>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-border-shadow-warning border shadow-none h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="ti ti-user-check ti-28px"></i>
                                </span>
                            </div>
                            <span class="badge bg-label-warning">SDM</span>
                        </div>
                        <h3 class="mb-1">{{ number_format($penggunaAktif, 0, ',', '.') }}</h3>
                        <p class="mb-0 fw-medium">Pengguna Aktif</p>
                        <small class="text-muted">Dokter dan resepsionis</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- GRAFIK --}}
        <div class="row g-4 mb-6">

            {{-- TREN KUNJUNGAN --}}
            <div class="col-xl-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">Tren Kunjungan Pasien</h5>
                            <small class="text-muted">Jumlah kunjungan dalam 7 hari terakhir</small>
                        </div>
                        <span class="badge bg-label-primary">7 Hari Terakhir</span>
                    </div>
                    <div class="card-body">
                        <div style="height: 300px; position: relative;">
                            <canvas
                                id="chartKunjungan"
                                data-labels="{{ json_encode($labelKunjungan) }}"
                                data-values="{{ json_encode($dataKunjungan) }}">
                            </canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DISTRIBUSI STATUS --}}
            <div class="col-xl-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-1">Status Kunjungan</h5>
                        <small class="text-muted">Distribusi status pendaftaran</small>
                    </div>
                    <div class="card-body">
                        <div style="height: 300px; position: relative;">
                            <canvas
                                id="chartStatusKunjungan"
                                data-labels="{{ json_encode($labelStatus) }}"
                                data-values="{{ json_encode($dataStatus) }}">
                            </canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PENDAPATAN --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">Pendapatan Klinik</h5>
                            <small class="text-muted">Tren pendapatan dari transaksi lunas</small>
                        </div>
                        <span class="badge bg-label-success">6 Bulan Terakhir</span>
                    </div>
                    <div class="card-body">
                        <div style="height: 300px; position: relative;">
                            <canvas
                                id="chartPendapatan"
                                data-labels="{{ json_encode($labelPendapatan) }}"
                                data-values="{{ json_encode($dataPendapatan) }}">
                            </canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- PEMANTAUAN OPERASIONAL --}}
        <div class="mb-4">
            <h5 class="mb-1">Pemantauan Operasional</h5>
            <small class="text-muted">Informasi yang membutuhkan perhatian.</small>
        </div>

        <div class="row g-4 mb-6">

            {{-- ANTREAN MENUNGGU --}}
            <div class="col-md-6">
                <div class="card card-border-shadow-warning border shadow-none h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="avatar me-4">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="ti ti-clock-hour-4 ti-28px"></i>
                            </span>
                        </div>

                        <div>
                            <h3 class="mb-1">
                                {{ number_format($antreanMenunggu, 0, ',', '.') }}
                            </h3>
                            <p class="fw-medium mb-0">Antrean Menunggu</p>
                            <small class="text-muted">
                                Pasien belum dipanggil
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAGIHAN BELUM LUNAS --}}
            <div class="col-md-6">
                <div class="card card-border-shadow-danger border shadow-none h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="avatar me-4">
                            <span class="avatar-initial rounded bg-label-danger">
                                <i class="ti ti-credit-card-off ti-28px"></i>
                            </span>
                        </div>

                        <div>
                            <h3 class="mb-1">
                                {{ number_format($tagihanBelumLunas, 0, ',', '.') }}
                            </h3>
                            <p class="fw-medium mb-0">Tagihan Belum Lunas</p>
                            <small class="text-muted">
                                Memerlukan konfirmasi pembayaran
                            </small>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- AKTIVITAS TERBARU --}}
        <div class="row g-4 mb-6">

            {{-- PENDAFTARAN TERBARU --}}
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">Pendaftaran Terbaru</h5>
                            <small class="text-muted">Aktivitas pendaftaran pasien</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Pasien</th>
                                    <th>No. Antrean</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendaftaranTerbaru as $item)
                                <tr>
                                    <td>
                                        <span class="fw-medium">{{ $item->nama_lengkap }}</span>
                                        <small class="d-block text-muted">{{ $item->no_rm }}</small>
                                    </td>
                                    <td>{{ $item->no_antrean }}</td>
                                    <td>
                                        @if ($item->status === 'Menunggu')
                                        <span class="badge bg-label-warning">Menunggu</span>
                                        @elseif ($item->status === 'Dipanggil')
                                        <span class="badge bg-label-info">Dipanggil</span>
                                        @elseif ($item->status === 'Selesai')
                                        <span class="badge bg-label-success">Selesai</span>
                                        @else
                                        <span class="badge bg-label-secondary">{{ $item->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Belum ada aktivitas pendaftaran.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- PEMERIKSAAN TERBARU --}}
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-1">Pemeriksaan Terbaru</h5>
                        <small class="text-muted">Aktivitas pelayanan dokter</small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Pasien</th>
                                    <th>Diagnosis</th>
                                    <th>Dokter</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pemeriksaanTerbaru as $item)
                                <tr>
                                    <td>
                                        <span class="fw-medium">{{ $item->nama_lengkap }}</span>
                                        <small class="d-block text-muted">{{ $item->no_rm }}</small>
                                    </td>
                                    <td>{{ $item->diagnosis ?: '-' }}</td>
                                    <td>{{ $item->nama_dokter }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Belum ada aktivitas pemeriksaan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <div class="content-backdrop fade"></div>
</div>

{{-- CHART.JS --}}
<script src="{{ asset('assets/backend/dashboard-owner.js') }}"></script>
@endsection