
@extends('layouts.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Pemeriksaan</h4>
            <p class="text-muted mb-0">Informasi hasil pemeriksaan dan resep obat pasien.</p>
        </div>

        <a href="{{ route('antrean-pemeriksaan.index') }}"
            class="btn btn-outline-secondary">
            <i class="ti ti-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Informasi Pasien --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="ti ti-user me-1"></i>
                Informasi Pasien
            </h5>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nama Pasien</small>
                    <div class="fw-semibold">
                        {{ $pemeriksaan->pendaftaran->pasien->nama ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nomor Antrean</small>
                    <div class="fw-semibold">
                        {{ $pemeriksaan->pendaftaran->no_antrean ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Kunjungan</small>
                    <div class="fw-semibold">
                        {{ $pemeriksaan->tanggal_pemeriksaan
                            ? \Carbon\Carbon::parse($pemeriksaan->tanggal_pemeriksaan)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Dokter Pemeriksa</small>
                    <div class="fw-semibold">
                        {{ $pemeriksaan->dokter->name ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Hasil Pemeriksaan --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="ti ti-stethoscope me-1"></i>
                Hasil Pemeriksaan
            </h5>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Keluhan Utama</small>
                    <div>{{ $pemeriksaan->keluhan_utama ?? '-' }}</div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tekanan Darah</small>
                    <div>{{ $pemeriksaan->tekanan_darah ?? '-' }}</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Suhu Tubuh</small>
                    <div>{{ $pemeriksaan->suhu_tubuh ?? '-' }} °C</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Berat Badan</small>
                    <div>{{ $pemeriksaan->berat_badan ?? '-' }} kg</div>
                </div>

                <div class="col-md-4 mb-3">
                    <small class="text-muted">Tinggi Badan</small>
                    <div>{{ $pemeriksaan->tinggi_badan ?? '-' }} cm</div>
                </div>

                <div class="col-md-12 mb-3">
                    <small class="text-muted">Diagnosis</small>
                    <div class="fw-semibold">
                        {{ $pemeriksaan->diagnosis ?? '-' }}
                    </div>
                </div>

                <div class="col-md-12 mb-3">
                    <small class="text-muted">Tindakan</small>
                    <div>{{ $pemeriksaan->tindakan ?? '-' }}</div>
                </div>

                <div class="col-md-12">
                    <small class="text-muted">Catatan</small>
                    <div>{{ $pemeriksaan->catatan ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Resep Obat --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="ti ti-pill me-1"></i>
                Resep Obat
            </h5>
        </div>

        <div class="card-body">
            @if($pemeriksaan->resepObats->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Obat</th>
                                <th>Dosis</th>
                                <th>Jumlah</th>
                                <th>Aturan Pakai</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pemeriksaan->resepObats as $index => $resep)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $resep->nama_obat }}</td>
                                    <td>{{ $resep->dosis ?? '-' }}</td>
                                    <td>{{ $resep->jumlah ?? '-' }}</td>
                                    <td>{{ $resep->aturan_pakai ?? '-' }}</td>
                                    <td>{{ $resep->catatan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-4">
                    Belum ada resep obat untuk pemeriksaan ini.
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
