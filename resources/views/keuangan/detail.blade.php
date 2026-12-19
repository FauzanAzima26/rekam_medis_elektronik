<div class="modal fade" id="modalDetailLaporan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold mb-1">
                        <i class="ti ti-receipt me-1 text-success"></i>
                        Detail Riwayat Transaksi
                    </h5>
                    <small class="text-muted">
                        Informasi pemeriksaan dan pembayaran pasien
                    </small>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                {{-- Informasi Pasien --}}
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">
                        <i class="ti ti-user me-1 text-primary"></i>
                        Informasi Pasien
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted d-block">No. Rekam Medis</small>
                            <span class="fw-medium" id="detail_no_rm">-</span>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block">Nama Pasien</small>
                            <span class="fw-medium" id="detail_nama_pasien">-</span>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block">No. Antrean</small>
                            <span class="fw-medium" id="detail_no_antrean">-</span>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- Informasi Pemeriksaan --}}
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">
                        <i class="ti ti-stethoscope me-1 text-primary"></i>
                        Informasi Pemeriksaan
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Tanggal Pemeriksaan</small>
                            <span class="fw-medium" id="detail_tanggal_pemeriksaan">-</span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Dokter Pemeriksa</small>
                            <span class="fw-medium" id="detail_dokter">-</span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Diagnosis</small>
                            <span class="fw-medium" id="detail_diagnosis">-</span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Tindakan</small>
                            <span class="fw-medium" id="detail_tindakan">-</span>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- Rincian Biaya --}}
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">
                        <i class="ti ti-receipt-2 me-1 text-primary"></i>
                        Rincian Biaya
                    </h6>

                    <div class="table-responsive">
                        <table class="table table-sm table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <td>Biaya Pemeriksaan</td>
                                    <td class="text-end fw-medium" id="detail_biaya_pemeriksaan">
                                        Rp0
                                    </td>
                                </tr>

                                <tr>
                                    <td>Biaya Tindakan</td>
                                    <td class="text-end fw-medium" id="detail_biaya_tindakan">
                                        Rp0
                                    </td>
                                </tr>

                                <tr>
                                    <td>Biaya Obat</td>
                                    <td class="text-end fw-medium" id="detail_biaya_obat">
                                        Rp0
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2">
                                        <hr class="my-2">
                                    </td>
                                </tr>

                                <tr class="bg-label-success">
                                    <td class="fw-bold py-3 ps-3">
                                        Total Tagihan
                                    </td>
                                    <td class="text-end fw-bold text-success py-3 pe-3"
                                        id="detail_total_tagihan">
                                        Rp0
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr>

                {{-- Informasi Pembayaran --}}
                <div>
                    <h6 class="fw-bold mb-3">
                        <i class="ti ti-credit-card me-1 text-primary"></i>
                        Informasi Pembayaran
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Status Pembayaran</small>
                            <span id="detail_status_pembayaran">-</span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Metode Pembayaran</small>
                            <span class="fw-medium" id="detail_metode_pembayaran">-</span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Tanggal Pembayaran</small>
                            <span class="fw-medium" id="detail_tanggal_pembayaran">-</span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Resepsionis</small>
                            <span class="fw-medium" id="detail_resepsionis">-</span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div class="modal-footer">
                <button type="button" class="btn btn-success"
                    id="btnCetakStruk"
                    data-url="{{ url('/keuangan/cetak-struk') }}">
                    <i class="ti ti-printer me-1"></i>
                    Cetak Struk
                </button>
                <button type="button" class="btn btn-label-secondary"
                    data-bs-dismiss="modal">
                    <i class="ti ti-x me-1"></i>
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>