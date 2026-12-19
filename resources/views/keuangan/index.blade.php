@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Laporan Keuangan</h4>
                <p class="text-muted mb-0">
                    Ringkasan dan informasi transaksi keuangan klinik.
                </p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                {{-- Bagian Filter Tanggal --}}
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="tanggal_mulai" class="form-label fw-medium">Tanggal Mulai</label>
                        <input
                            type="date"
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label for="tanggal_akhir" class="form-label fw-medium">Tanggal Akhir</label>
                        <input
                            type="date"
                            id="tanggal_akhir"
                            name="tanggal_akhir"
                            class="form-control">
                    </div>

                    <div class="col-md-auto">
                        <button type="button" id="btnResetTanggal" class="btn btn-label-warning text-dark">
                            <i class="ti ti-refresh me-1"></i>
                            Reset
                        </button>
                    </div>

                    <div class="col-md ms-md-auto text-md-end">
                        <button type="button" id="btnCetakLaporan" class="btn btn-outline-success">
                            <i class="ti ti-printer me-1"></i>
                            Cetak Laporan
                        </button>
                    </div>
                </div>

                <hr class="my-4">

                {{-- Kartu Statistik (4 Kartu Sejajar) --}}
                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6">
                        <div class="card card-border-shadow-primary border shadow-none h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <i class="ti ti-currency-dollar ti-28px"></i>
                                        </span>
                                    </div>
                                    <h4 class="mb-0" id="totalPendapatan"></h4>
                                </div>
                                <p class="mb-1 fw-medium">Total Pendapatan</p>
                                <p class="mb-0">
                                    <small class="text-muted">Berdasarkan transaksi lunas</small>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="card card-border-shadow-info border shadow-none h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-info">
                                            <i class="ti ti-transaction-dollar ti-28px"></i>
                                        </span>
                                    </div>
                                    <h4 class="mb-0" id="totalTransaksi"></h4>
                                </div>
                                <p class="mb-1 fw-medium">Total Transaksi</p>
                                <p class="mb-0">
                                    <small class="text-muted">Seluruh transaksi</small>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="card card-border-shadow-success border shadow-none h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-success">
                                            <i class="ti ti-credit-card ti-28px"></i>
                                        </span>
                                    </div>
                                    <h4 class="mb-0" id="totalTransaksiLunas"></h4>
                                </div>
                                <p class="mb-1 fw-medium">Transaksi Lunas</p>
                                <p class="mb-0">
                                    <small class="text-muted">Pembayaran</small>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-sm-6">
                        <div class="card card-border-shadow-danger border shadow-none h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-danger">
                                            <i class="ti ti-credit-card-off ti-28px"></i>
                                        </span>
                                    </div>
                                    <h4 class="mb-0" id="totalTransaksiBelumLunas"></h4>
                                </div>
                                <p class="mb-1 fw-medium">Belum Lunas</p>
                                <p class="mb-0">
                                    <small class="text-muted">Menunggu pembayaran</small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Riwayat Transaksi</h5>
                <span class="badge bg-label-success">Data Keuangan</span>
            </div>

            <div class="card-datatable table-responsive pt-0">
                <table class="table table-hover" id="tableKeuangan" data-laporan="{{ route('keuangan.getData') }}" data-statistik="{{ route('keuangan.statistik') }}">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>No. Antrean</th>
                            <th>Nama Pasien</th>
                            <th>Total Biaya</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="ti ti-receipt fs-1 text-muted"></i>
                                <p class="text-muted mb-0 mt-2">
                                    Belum ada data transaksi keuangan.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-footer">
                <small class="text-muted">
                    Data transaksi akan ditampilkan setelah pembayaran dicatat.
                </small>
            </div>
        </div>
    </div>
    <!-- / Content -->

    <!-- Footer -->
    <footer class="content-footer footer bg-footer-theme">
        <div class="container-xxl">
            <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                <div class="text-body">
                    © {{ date('Y') }}, Klinik Bonam Medika.
                </div>
            </div>
        </div>
    </footer>
    <!-- / Footer -->

    <div class="content-backdrop fade"></div>
</div>
@endsection

@include('keuangan.detail')

@push('scripts')
<script src="{{ asset('assets/backend/laporan-keuangan.js') }}"></script>
@endpush