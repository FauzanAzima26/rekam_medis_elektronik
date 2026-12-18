<div class="modal fade" id="modalKonfirmasiPembayaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="ti ti-cash me-1 text-success"></i>
                    Konfirmasi Pembayaran
                </h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Body --}}
            <div class="modal-body">

                <div class="alert alert-warning d-flex align-items-start mb-4">
                    <i class="ti ti-info-circle me-2 fs-5"></i>
                    <div>
                        Pastikan pembayaran pasien sudah diterima sebelum
                        melakukan konfirmasi.
                    </div>
                </div>

                <input type="hidden" id="pemeriksaan_id">

                {{-- Informasi Pasien --}}
                <h6 class="fw-bold mb-3">Informasi Pasien</h6>

                <div class="row mb-2">
                    <div class="col-5 text-muted">No. Rekam Medis</div>
                    <div class="col-7 fw-medium" id="bayar_no_rm">-</div>
                </div>

                <div class="row mb-3">
                    <div class="col-5 text-muted">Nama Pasien</div>
                    <div class="col-7 fw-medium" id="bayar_nama">-</div>
                </div>

                <hr>

                {{-- Rincian Tagihan --}}
                <h6 class="fw-bold mb-3">Rincian Tagihan</h6>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Biaya Pemeriksaan</span>
                    <span id="bayar_pemeriksaan">Rp0</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Biaya Tindakan</span>
                    <span id="bayar_tindakan">Rp0</span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Biaya Obat</span>
                    <span id="bayar_obat">Rp0</span>
                </div>

                <div class="bg-label-success rounded p-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total Tagihan</span>
                        <h4 class="mb-0 text-success" id="bayar_total">
                            Rp0
                        </h4>
                    </div>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="mb-3">
                    <label for="metode_pembayaran" class="form-label">
                        Metode Pembayaran
                    </label>

                    <select class="form-select" id="metode_pembayaran">
                        <option value="">Pilih Metode Pembayaran</option>
                        <option value="Tunai">Tunai</option>
                        <option value="Transfer">Transfer</option>
                    </select>
                    <div class="invalid-feedback">
                        Silakan pilih metode pembayaran.
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="mb-2">
                    <label for="catatan_pembayaran" class="form-label">
                        Catatan <span class="text-muted">(Opsional)</span>
                    </label>

                    <textarea
                        class="form-control"
                        id="catatan_pembayaran"
                        rows="2"
                        placeholder="Tambahkan catatan jika diperlukan"></textarea>
                </div>

            </div>

            {{-- Footer --}}
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="button" class="btn btn-success"
                    id="btnKonfirmasiPembayaran">
                    <i class="ti ti-check me-1"></i>
                    Konfirmasi Pembayaran
                </button>
            </div>

        </div>
    </div>
</div>