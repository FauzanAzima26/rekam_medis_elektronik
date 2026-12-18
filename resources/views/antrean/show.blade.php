<div class="modal fade" id="modalDetailPemeriksaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            {{-- Header --}}
            <div class="modal-header py-3">
                <div>
                    <h5 class="modal-title fw-bold mb-1">
                        <i class="ti ti-clipboard-text me-1 text-success"></i>
                        Detail Pemeriksaan
                    </h5>
                    <small class="text-muted">
                        Hasil pemeriksaan, resep obat, dan tagihan pasien.
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4" id="isiDetailPemeriksaan">

                {{-- Loading --}}
                <div id="loadingDetail" class="text-center py-5">
                    <div class="spinner-border text-success"></div>
                    <p class="text-muted mt-2 mb-0">Memuat data pemeriksaan...</p>
                </div>

                <div id="kontenDetail" style="display: none;">

                    {{-- Informasi Pasien --}}
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 p-3 rounded bg-lighter mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-md">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="ti ti-user fs-4"></i>
                                </span>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold" id="detailPasien">-</h6>
                                <div class="small text-muted">
                                    <span class="me-3">
                                        <i class="ti ti-ticket me-1"></i>
                                        <span id="detailAntrean">-</span>
                                    </span>
                                    <span>
                                        <i class="ti ti-calendar me-1"></i>
                                        <span id="detailTanggal">-</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="text-md-end">
                            <small class="text-muted d-block">Dokter Pemeriksa</small>
                            <span class="fw-semibold small" id="detailDokter">-</span>
                        </div>
                    </div>

                    {{-- Dua Kolom: Hasil Pemeriksaan dan Tagihan --}}
                    <div class="row g-3">

                        {{-- Kolom Kiri: Hasil Pemeriksaan --}}
                        <div class="col-lg-7">
                            <div class="card border shadow-none h-100">
                                <div class="card-header py-3">
                                    <h6 class="fw-bold mb-0">
                                        <i class="ti ti-stethoscope text-success me-1"></i>
                                        Hasil Pemeriksaan
                                    </h6>
                                </div>

                                <div class="card-body pt-2">

                                    {{-- Tanda Vital --}}
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="bg-lighter rounded p-2">
                                                <small class="text-muted d-block">Tekanan Darah</small>
                                                <span class="fw-semibold" id="detailTekananDarah">-</span>
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="bg-lighter rounded p-2">
                                                <small class="text-muted d-block">Suhu Tubuh</small>
                                                <span class="fw-semibold" id="detailSuhu">-</span>
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="bg-lighter rounded p-2">
                                                <small class="text-muted d-block">Berat Badan</small>
                                                <span class="fw-semibold" id="detailBeratBadan">-</span>
                                            </div>
                                        </div>

                                        <div class="col-6">
                                            <div class="bg-lighter rounded p-2">
                                                <small class="text-muted d-block">Tinggi Badan</small>
                                                <span class="fw-semibold" id="detailTinggiBadan">-</span>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-3">

                                    {{-- Detail Pemeriksaan --}}
                                    <div class="mb-3">
                                        <small class="text-muted fw-semibold d-block mb-1">Keluhan Utama</small>
                                        <div id="detailKeluhan">-</div>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted fw-semibold d-block mb-1">Diagnosis</small>
                                        <div class="fw-semibold text-success" id="detailDiagnosis">-</div>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted fw-semibold d-block mb-1">Tindakan Medis</small>
                                        <div id="detailTindakan">-</div>
                                    </div>

                                    <div>
                                        <small class="text-muted fw-semibold d-block mb-1">Catatan Pemeriksaan</small>
                                        <div id="detailCatatan">-</div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Kolom Kanan: Tagihan --}}
                        <div class="col-lg-5">
                            <div class="card border shadow-none h-100">
                                <div class="card-header py-3">
                                    <h6 class="fw-bold mb-0">
                                        <i class="ti ti-receipt text-success me-1"></i>
                                        Tagihan Pemeriksaan
                                    </h6>
                                </div>

                                <div class="card-body pt-2">

                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <span class="text-muted">Biaya Pemeriksaan</span>
                                        <span class="fw-semibold" id="detailBiayaPemeriksaan">Rp 0</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <span class="text-muted">Biaya Tindakan</span>
                                        <span class="fw-semibold" id="detailBiayaTindakan">Rp 0</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <span class="text-muted">Biaya Obat</span>
                                        <span class="fw-semibold" id="detailBiayaObat">Rp 0</span>
                                    </div>

                                    <div class="bg-label-success rounded p-3 mt-3">
                                        <small class="text-success fw-semibold d-block mb-1">Total Tagihan</small>
                                        <h4 class="text-success fw-bold mb-0" id="detailTotalTagihan">
                                            Rp 0
                                        </h4>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Resep Obat: Bagian Paling Bawah --}}
                    <div class="card border shadow-none mt-3">
                        <div class="card-header d-flex align-items-center justify-content-between py-3">
                            <h6 class="fw-bold mb-0">
                                <i class="ti ti-pill text-success me-1"></i>
                                Resep Obat
                            </h6>

                            <span class="badge bg-label-success" id="jumlahResep">0 Obat</span>
                        </div>

                        <div class="card-body pt-2">
                            <div id="detailResep">
                                <div class="text-center py-3 text-muted small">
                                    Belum ada resep obat.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Error --}}
                <div id="errorDetail" class="alert alert-danger mb-0" style="display: none;">
                    <i class="ti ti-alert-circle me-1"></i>
                    Gagal memuat data pemeriksaan. Silakan coba kembali.
                </div>

            </div>

            <div class="modal-footer py-2">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>