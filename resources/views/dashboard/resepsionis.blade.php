@extends('layouts.app')

@section('content')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- HEADER --}}
        <div class="mb-6">
            <h4 class="mb-1">Dashboard</h4>
            <p class="mb-0 text-muted">
                Ringkasan aktivitas pendaftaran, antrean, dan pembayaran pasien.
            </p>
        </div>

        {{-- KPI UTAMA --}}
        <div class="row g-4 mb-6">

            {{-- ANTREAN HARI INI --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card card-border-shadow-warning h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="avatar">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="ti ti-users ti-28px"></i>
                                </span>
                            </span>
                            <span class="badge bg-label-warning">Antrean</span>
                        </div>
                        <h3 class="mb-1">12</h3>
                        <p class="mb-0 fw-medium">Antrean Hari Ini</p>
                        <small class="text-muted">Pasien yang menunggu pelayanan</small>
                    </div>
                </div>
            </div>

            {{-- PEMERIKSAAN HARI INI --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card card-border-shadow-success h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="avatar">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="ti ti-stethoscope ti-28px"></i>
                                </span>
                            </span>
                            <span class="badge bg-label-success">Pemeriksaan</span>
                        </div>
                        <h3 class="mb-1">8</h3>
                        <p class="mb-0 fw-medium">Pemeriksaan Hari Ini</p>
                        <small class="text-muted">Pasien yang telah diperiksa hari ini</small>
                    </div>
                </div>
            </div>

            {{-- BELUM DIPERIKSA --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card card-border-shadow-info h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="avatar">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="ti ti-clock ti-28px"></i>
                                </span>
                            </span>
                            <span class="badge bg-label-info">Pelayanan</span>
                        </div>
                        <h3 class="mb-1">4</h3>
                        <p class="mb-0 fw-medium">Belum Diperiksa</p>
                        <small class="text-muted">Pasien yang belum diperiksa hari ini</small>
                    </div>
                </div>
            </div>

            {{-- TOTAL PEMERIKSAAN --}}
            <div class="col-sm-6 col-xl-3">
                <div class="card card-border-shadow-primary h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="ti ti-clipboard-check ti-28px"></i>
                                </span>
                            </span>
                            <span class="badge bg-label-primary">Riwayat</span>
                        </div>
                        <h3 class="mb-1">125</h3>
                        <p class="mb-0 fw-medium">Total Pemeriksaan</p>
                        <small class="text-muted">Akumulasi pemeriksaan yang dilakukan</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- AKSES CEPAT --}}
        <div class="mb-4">
            <h5 class="mb-1">Akses Cepat</h5>
            <small class="text-muted">Akses fitur utama operasional klinik.</small>
        </div>

        <div class="row g-4 mb-6">

            <div class="col-md-6">
                <a href="{{ route('pasien.create') }}" class="text-reset text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="avatar me-4">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="ti ti-user-plus ti-28px"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="mb-1">Input Pasien</h5>
                                <p class="text-muted mb-0">
                                    Tambahkan identitas pasien baru ke sistem.
                                </p>
                            </div>
                            <div class="ms-auto">
                                <i class="ti ti-chevron-right ti-24px text-muted"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6">
                <a href="{{ route('pendaftaran.create') }}" class="text-reset text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="avatar me-4">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="ti ti-clipboard-plus ti-28px"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="mb-1">Pendaftaran Pasien</h5>
                                <p class="text-muted mb-0">
                                    Daftarkan pasien untuk kunjungan klinik.
                                </p>
                            </div>
                            <div class="ms-auto">
                                <i class="ti ti-chevron-right ti-24px text-muted"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>

        {{-- ANTREAN PASIEN --}}
        <div class="mb-4">
            <h5 class="mb-1">Antrean Pasien Hari Ini</h5>
            <small class="text-muted">
                Pemantauan status antrean dan pelayanan pasien.
            </small>
        </div>

        <div class="card mb-6">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No. Antrean</th>
                            <th>Pasien</th>
                            <th>Jenis Kunjungan</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antreanHariIni as $item)
                        <tr>
                            <td>
                                <span class="fw-medium">{{ $item->no_antrean }}</span>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $item->nama_lengkap }}</div>
                                <small class="text-muted">{{ $item->no_rm }}</small>
                            </td>
                            <td>{{ $item->jenis_kunjungan }}</td>
                            <td>{{ $item->keluhan ?: '-' }}</td>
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
                            <td colspan="5" class="text-center text-muted py-5">
                                Belum ada antrean pasien hari ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PEMBAYARAN --}}
        <div class="mb-4">
            <h5 class="mb-1">Pembayaran Menunggu Konfirmasi</h5>
            <small class="text-muted">
                Daftar tagihan pemeriksaan yang belum diselesaikan.
            </small>
        </div>

        <div class="card mb-6">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Pasien</th>
                            <th>No. RM</th>
                            <th>Total Tagihan</th>
                            <th>Status Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembayaranMenungguKonfirmasi as $item)
                        <tr>
                            <td>{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->no_rm }}</td>
                            <td>
                                Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge bg-label-warning">
                                    {{ $item->status_pembayaran }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                Belum ada tagihan yang perlu dikonfirmasi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PENDAFTARAN TERBARU --}}
        <div class="mb-4">
            <h5 class="mb-1">Pendaftaran Terbaru</h5>
            <small class="text-muted">
                Aktivitas pendaftaran pasien terbaru.
            </small>
        </div>

        <div class="card mb-6">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Pasien</th>
                            <th>No. Antrean</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendaftaranTerbaru as $item)
                        <tr>
                            <td>
                                <div class="fw-medium">{{ $item->nama_lengkap }}</div>
                                <small class="text-muted">{{ $item->no_rm }}</small>
                            </td>
                            <td>{{ $item->no_antrean }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->translatedFormat('d M Y') }}
                            </td>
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
                            <td colspan="4" class="text-center text-muted py-5">
                                Belum ada aktivitas pendaftaran.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection