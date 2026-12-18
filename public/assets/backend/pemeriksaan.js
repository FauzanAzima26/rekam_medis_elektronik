document.addEventListener("DOMContentLoaded", () => {
    const keluhanInput = document.getElementById("keluhan_utama");
    const diagnosisInput = document.getElementById("diagnosis");
    const rekomendasiContainer = document.getElementById(
        "rekomendasiDiagnosis",
    );
    const daftarResep = document.getElementById("daftarResepObat");
    const btnTambahObat = document.getElementById("btnTambahObat");

    if (!diagnosisInput || !rekomendasiContainer || !daftarResep) return;

    let templates = [];
    let nomorResep = 0;

    // Memuat template terapi
    fetch("/assets/backend/data/rekomendasi_terapi.json")
        .then((response) => {
            if (!response.ok) {
                throw new Error("Gagal memuat data template terapi");
            }
            return response.json();
        })
        .then((data) => {
            templates = [
                ...(data.terapi_umum || []),
                ...(data.terapi_anak || []),
            ];

            tampilkanRekomendasi();
        })
        .catch((error) => {
            console.error(error);
            rekomendasiContainer.innerHTML = `
                <div class="alert alert-warning">
                    Data rekomendasi terapi gagal dimuat.
                </div>
            `;
        });

    function normalisasi(teks) {
        return String(teks ?? "")
            .toLowerCase()
            .replace(/[^\w\s]/g, " ")
            .replace(/\s+/g, " ")
            .trim();
    }

    function escapeHTML(value) {
        return String(value ?? "").replace(
            /[&<>"']/g,
            (char) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;",
                })[char],
        );
    }

    // Mengambil daftar obat dari berbagai struktur template
    function ambilDaftarObat(template) {
        const daftar = [];

        function tambah(kelompok, obat) {
            if (!Array.isArray(obat)) return;

            obat.forEach((item) => {
                if (typeof item === "string") {
                    daftar.push({
                        kelompok,
                        nama: item,
                    });
                }
            });
        }

        tambah("Obat", template.obat);
        tambah("Obat tambahan", template.obat_salep);
        tambah("Terapi kurang dari 3 hari", template.durasi_kurang_dari_3_hari);
        tambah("Terapi lebih dari 3 hari", template.durasi_lebih_dari_3_hari);

        (template.kelompok_berat_badan || []).forEach((item) => {
            tambah(`Berat badan ${item.berat_badan}`, item.obat);
        });

        return daftar;
    }

    // Memisahkan nama obat dan aturan pakai sederhana
    function pisahkanObat(teks) {
        const hasil = {
            nama: teks,
            dosis: "",
            jumlah: "",
            aturan: "",
        };

        const cocok = teks.match(
            /^(.*?)\s+(\d+\s*[xX]\s*[\d½¼¾]+(?:\s*[-/]\s*[\d½¼¾]+)*)$/,
        );

        if (cocok) {
            hasil.nama = cocok[1].trim();
            hasil.aturan = cocok[2].replace(/\s+/g, "");
        }

        return hasil;
    }

    // Menambahkan satu baris resep
    function tambahBarisResep(teksObat = "") {
        const index = nomorResep++;
        const data = pisahkanObat(teksObat);

        const baris = document.createElement("div");
        baris.className = "border rounded p-3 mb-3 resep-item";

        baris.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <strong>Obat ${index + 1}</strong>
                <button type="button"
                    class="btn btn-sm btn-label-danger btn-hapus-resep">
                    <i class="ti ti-trash me-1"></i> Hapus
                </button>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Obat</label>
                    <input type="text"
                        class="form-control"
                        name="resep[${index}][nama_obat]"
                        value="${escapeHTML(data.nama)}"
                        placeholder="Nama obat"
                        required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Dosis</label>
                    <input type="text"
                        class="form-control"
                        name="resep[${index}][dosis]"
                        value="${escapeHTML(data.dosis)}"
                        placeholder="Contoh: 500 mg">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jumlah</label>
                    <input type="text"
                        class="form-control"
                        name="resep[${index}][jumlah]"
                        value="${escapeHTML(data.jumlah)}"
                        placeholder="Jumlah obat">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Aturan Pakai</label>
                    <input type="text"
                        class="form-control"
                        name="resep[${index}][aturan_pakai]"
                        value="${escapeHTML(data.aturan)}"
                        placeholder="Aturan pakai">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Catatan</label>
                    <input type="text"
                        class="form-control"
                        name="resep[${index}][catatan]"
                        placeholder="Catatan tambahan">
                </div>
            </div>
        `;

        if (teksObat) {
            baris.dataset.rekomendasiObat = teksObat;
        }
        daftarResep.appendChild(baris);
        perbaruiTampilanResep();
    }

    // Klik tombol tambah obat manual
    if (btnTambahObat) {
        btnTambahObat.addEventListener("click", () => {
            tambahBarisResep();
        });
    }

    // Hapus baris resep
    daftarResep.addEventListener("click", (event) => {
        const tombol = event.target.closest(".btn-hapus-resep");

        if (tombol) {
            const baris = tombol.closest(".resep-item");
            const namaRekomendasi = baris.dataset.rekomendasiObat;

            if (namaRekomendasi) {
                const tombolRekomendasi = [
                    ...document.querySelectorAll(".btn-pilih-obat"),
                ].find((item) => item.dataset.obat === namaRekomendasi);

                if (tombolRekomendasi) {
                    tombolRekomendasi.classList.remove("btn-success");
                    tombolRekomendasi.classList.add("btn-outline-success");
                    tombolRekomendasi.innerHTML = '<i class="ti ti-plus"></i>';
                }
            }

            baris.remove();
            perbaruiTampilanResep();
        }
    });

    // Klik rekomendasi untuk mengisi form resep

    // Pilih dan batalkan rekomendasi obat
    rekomendasiContainer.addEventListener("click", (event) => {
        const tombol = event.target.closest(".btn-pilih-obat");

        if (!tombol) return;

        const namaObat = tombol.dataset.obat;

        // Undo obat dari rekomendasi
        if (tombol.classList.contains("btn-success")) {
            const barisResep = [
                ...daftarResep.querySelectorAll(".resep-item"),
            ].find((baris) => {
                return baris.dataset.rekomendasiObat === namaObat;
            });

            if (barisResep) {
                barisResep.remove();
            }

            tombol.classList.remove("btn-success");
            tombol.classList.add("btn-outline-success");
            tombol.innerHTML = '<i class="ti ti-plus"></i>';

            perbaruiTampilanResep();
            return;
        }

        // Tambahkan obat dari rekomendasi
        tambahBarisResep(namaObat);

        tombol.classList.remove("btn-outline-success");
        tombol.classList.add("btn-success");
        tombol.innerHTML = '<i class="ti ti-check me-1"></i> Ditambahkan';
    });

    function tampilkanRekomendasi() {
        const teksInput = normalisasi(diagnosisInput.value);

        if (!teksInput || !templates.length) {
            rekomendasiContainer.innerHTML = "";
            return;
        }

        const kataKunci = {
            umum_febris: ["demam", "febris", "panas"],
            umum_febris_fatigue_pusing: [
                "demam pusing",
                "demam lemas",
                "febris fatigue",
            ],
            umum_batuk_pilek_febris: ["batuk pilek demam", "batuk pilek panas"],
            umum_batuk_berdahak: ["batuk berdahak", "batuk kering", "batuk"],
            umum_diare: ["diare", "mencret", "bab cair"],
            umum_cefalgia: ["sakit kepala", "pusing", "cefalgia"],
            anak_demam: ["demam", "febris", "panas"],
            anak_batuk: ["batuk"],
            anak_diare: ["diare", "mencret", "bab cair"],
        };

        const hasil = templates.filter((template) => {
            const kategori = normalisasi(template.kategori);

            const cocokKategori = kategori
                .split(" ")
                .some((kata) => kata.length > 2 && teksInput.includes(kata));

            const cocokKataKunci = (kataKunci[template.id] || []).some((kata) =>
                teksInput.includes(normalisasi(kata)),
            );

            return cocokKategori || cocokKataKunci;
        });

        if (!hasil.length) {
            rekomendasiContainer.innerHTML = `
            <div class="alert alert-light border">
                Belum ditemukan template terapi yang sesuai.
            </div>
        `;
            return;
        }

        rekomendasiContainer.innerHTML = `
    <div class="card border-success">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <div>
                <h6 class="mb-0 text-success">
                    <i class="ti ti-pill me-1"></i>
                    Rekomendasi Terapi
                </h6>
                <small class="text-muted">
                    Pilih obat untuk memasukkannya ke resep.
                </small>
            </div>
            <span class="badge bg-label-success">
                ${hasil.length} Template
            </span>
        </div>

        <div class="card-body p-3">
            <div style="max-height: 320px; overflow-y: auto; overflow-x: hidden; padding-right: 8px;">

                ${hasil
                    .map((template, index) => {
                        const daftarObat = ambilDaftarObat(template);

                        return `
                        <div class="mb-3 ${index > 0 ? "pt-3 border-top" : ""}">
                            <div class="fw-semibold mb-3">
                                <i class="ti ti-folder me-1 text-success"></i>
                                ${escapeHTML(template.kategori)}
                            </div>

                            <div class="row g-2">
                                ${daftarObat
                                    .map(
                                        (item) => `
                                    <div class="col-12 col-md-6">
                                        <div class="d-flex justify-content-between align-items-center border rounded p-2 h-100 gap-2">
                                            <div class="min-w-0">
                                                <small class="text-muted d-block">
                                                    ${escapeHTML(item.kelompok)}
                                                </small>
                                                <span class="fw-medium small">
                                                    ${escapeHTML(item.nama)}
                                                </span>
                                            </div>

                                            <button type="button"
                                                class="btn btn-sm btn-outline-success btn-pilih-obat flex-shrink-0"
                                                data-obat="${escapeHTML(item.nama)}">
                                                <i class="ti ti-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                `,
                                    )
                                    .join("")}
                            </div>

                            ${
                                (template.catatan || []).length
                                    ? `
                                <div class="alert alert-light border mt-3 mb-0 py-2">
                                    <small>
                                        <i class="ti ti-info-circle me-1"></i>
                                        ${template.catatan.map(escapeHTML).join("<br>")}
                                    </small>
                                </div>
                            `
                                    : ""
                            }
                        </div>
                    `;
                    })
                    .join("")}

            </div>
        </div>
    </div>
    `;
    }

    function perbaruiTampilanResep() {
        const cardResep = daftarResep.closest(".card");

        if (!cardResep) return;

        const adaResep = daftarResep.querySelector(".resep-item") !== null;

        cardResep.classList.toggle("d-none", !adaResep);
    }

    perbaruiTampilanResep();
    diagnosisInput.addEventListener("input", tampilkanRekomendasi);

    if (keluhanInput) {
        keluhanInput.addEventListener("input", tampilkanRekomendasi);
    }
});

function hitungTotalTagihan() {
    const pemeriksaan = Number($("#biaya_pemeriksaan").val()) || 0;
    const tindakan = Number($("#biaya_tindakan").val()) || 0;
    const obat = Number($("#biaya_obat").val()) || 0;

    const total = pemeriksaan + tindakan + obat;

    $("#totalTagihan").text("Rp " + total.toLocaleString("id-ID"));

    $("#total_tagihan").val(total);
}

$(document).on(
    "input",
    "#biaya_pemeriksaan, #biaya_tindakan, #biaya_obat",
    hitungTotalTagihan,
);
