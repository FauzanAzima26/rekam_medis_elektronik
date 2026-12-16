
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

            <button class="btn btn-outline-success">
                <i class="bx bx-printer me-1"></i>
                Cetak Laporan
            </button>
        </div>

        <!-- Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form action="#" method="GET">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir"
                                class="form-control">
                        </div>

                        <div class="col-md-4">
                            <button type="submit" class="btn btn-success">
                                <i class="bx bx-filter-alt me-1"></i>
                                Filter
                            </button>
                            <a href="#" class="btn btn-label-secondary">
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row g-4 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <span class="text-muted">Total Pendapatan</span>
                                <h4 class="mb-1 mt-2 text-success">
                                    Rp 0
                                </h4>
                                <small class="text-muted">
                                    Berdasarkan transaksi lunas
                                </small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="bx bx-wallet fs-3"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <span class="text-muted">Total Transaksi</span>
                                <h4 class="mb-1 mt-2">0</h4>
                                <small class="text-muted">
                                    Seluruh transaksi
                                </small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx bx-receipt fs-3"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <span class="text-muted">Transaksi Lunas</span>
                                <h4 class="mb-1 mt-2 text-success">0</h4>
                                <small class="text-muted">
                                    Pembayaran berhasil
                                </small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="bx bx-check-circle fs-3"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <span class="text-muted">Belum Lunas</span>
                                <h4 class="mb-1 mt-2 text-danger">0</h4>
                                <small class="text-muted">
                                    Menunggu pembayaran
                                </small>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-danger">
                                    <i class="bx bx-time-five fs-3"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Transaction Table -->
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Riwayat Transaksi</h5>
                <span class="badge bg-label-success">
                    Data Keuangan
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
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
                                <i class="bx bx-receipt fs-1 text-muted"></i>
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
