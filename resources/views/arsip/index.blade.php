@extends('layouts.app')

@section('content')

<div class="container-fluid mt-5 mb-5">
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0 fw-semibold">
                        <i class="ti ti-trash me-2"></i>Tempat Sampah
                    </h5>
                </div>

                <div class="card-body">

                    {{-- TAB NAVIGATION --}}
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active"
                                data-bs-toggle="tab"
                                data-bs-target="#tabPasien"
                                type="button"
                                role="tab">
                                <i class="ti ti-users me-1"></i> Pasien
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link"
                                data-bs-toggle="tab"
                                data-bs-target="#tabPendaftaran"
                                type="button"
                                role="tab">
                                <i class="ti ti-clipboard-list me-1"></i> Pendaftaran
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-4">

                        {{-- TAB PASIEN --}}
                        <div class="tab-pane fade show active"
                            id="tabPasien"
                            role="tabpanel">

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered"
                                    id="arsipPasienTable"
                                    data-url="{{ route('arsip.pasien') }}"
                                    data-role="{{ Auth::user()->role }}">

                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>No. RM</th>
                                            <th>Nama</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Usia</th>
                                            <th>No. HP</th>
                                            <th>Alamat</th>
                                            <th>Jenis Pasien</th>
                                            <th>Diarsipkan Oleh</th>
                                            <th>Tanggal Arsip</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        {{-- TAB PENDAFTARAN --}}
                        <div class="tab-pane fade"
                            id="tabPendaftaran"
                            role="tabpanel">

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered"
                                    id="arsipPendaftaranTable"
                                    data-url="{{ route('arsip.pendaftaran') }}"
                                    data-role="{{ Auth::user()->role }}">

                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>No. Antrean</th>
                                            <th>No. RM</th>
                                            <th>Nama Pasien</th>
                                            <th>Tanggal Kunjungan</th>
                                            <th>Jenis Kunjungan</th>
                                            <th>Status</th>
                                            <th>Diarsipkan Oleh</th>
                                            <th>Tanggal Arsip</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('assets/backend/arsip.js') }}"></script>
@endpush

@endsection