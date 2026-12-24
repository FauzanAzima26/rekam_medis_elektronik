@extends('layouts.app')

@section('content')

<div class="container-fluid mt-5 mb-5">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-label-success p-2 rounded">
                            <i class="ti ti-packages ti-md"></i>
                        </span>

                        <h5 class="card-title mb-0 fw-semibold">
                            Arsip
                        </h5>
                    </div>
                </div>
                <div class="card-datatable table-responsive pt-0">
                    <table class="table border-top" id="arsipTable" data-arsip="{{ route('arsip.getData') }}" data-role="{{ Auth::user()->role }}">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No.</th>
                                <th class="text-center">No. RM</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Tanggal Lahir</th>
                                <th class="text-center">Jenis Kelamin</th>
                                <th class="text-center">Usia</th>
                                <th class="text-center">No. HP</th>
                                <th class="text-center">Alamat</th>
                                <th class="text-center">Jenis Pasien</th>
                                <th class="text-center">Diarsipkan Oleh</th>
                                <th class="text-center">Tanggal Diarsipkan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@include('pasien._tambahData')

@push('scripts')
<script src="{{ asset('assets/backend/arsip.js') }}"></script>
@endpush

@endsection