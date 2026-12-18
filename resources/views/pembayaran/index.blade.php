@extends('layouts.app')

@section('content')
<div class="container-fluid mt-5 mb-5">
    {{-- Tabel Pembayaran --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-label-success p-2 rounded">
                            <i class="ti ti-packages ti-md"></i>
                        </span>
                        <h5 class="card-title mb-0 fw-semibold">Pembayaran</h5>
                    </div>
                </div>
                <div class="card-datatable table-responsive pt-0">
                    <table class="table border-top" id="pembayaranTable" data-pembayaran="{{ route('pembayaran.getData') }}">
                        <thead>
                            <tr>
                                <th class="text-center" width="8%">No.</th>
                                <th class="text-center" width="8%">No. RM</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@include('pembayaran.detail')

@push('scripts')
<script src="{{ asset('assets/backend/pembayaran.js') }}"></script>
@endpush