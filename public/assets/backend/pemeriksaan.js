
document.addEventListener("DOMContentLoaded", () => {
    const keluhanInput = document.getElementById("keluhan_utama");
    const diagnosisInput = document.getElementById("diagnosis");
    const rekomendasiContainer = document.getElementById("rekomendasiDiagnosis");
    const daftarResep = document.getElementById("daftarResepObat");
    const btnTambahObat = document.getElementById("btnTambahObat");

    if (!diagnosisInput || !rekomendasiContainer || !daftarResep) return;

    let templates = [];
    let nomorResep = 0;

    // Memuat template terapi
    fetch("/assets/backend/data/rekomendasi_terapi.json")
        .then(response => {
            if (!response.ok) {
                throw new Error("Gagal memuat data template terapi");
            }
            return response.json();
        })
        .then(data => {
            templates = [
                ...(data.terapi_umum || []),
                ...(data.terapi_anak || [])
            ];

            tampilkanRekomendasi();
        })
        .catch(error => {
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
        return String(value ?? "").replace(/[&<>"']/g, char => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        })[char]);
    }

    // Mengambil daftar obat dari berbagai struktur template
    function ambilDaftarObat(template) {
        const daftar = [];

        function tambah(kelompok, obat) {
            if (!Array.isArray(obat)) return;

            obat.forEach(item => {
                if (typeof item === "string") {
                    daftar.push({
                        kelompok,
                        nama: item
                    });
                }
            });
        }

        tambah("Obat", template.obat);
        tambah("Obat tambahan", template.obat_salep);
        tambah("Terapi kurang dari 3 hari", template.durasi_kurang_dari_3_hari);
        tambah("Terapi lebih dari 3 hari", template.durasi_lebih_dari_3_hari);

        (template.kelompok_berat_badan || []).forEach(item => {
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
            aturan: ""
        };

        const cocok = teks.match(
            /^(.*?)\s+(\d+\s*[xX]\s*[\d½¼¾]+(?:\s*[-/]\s*[\d½¼¾]+)*)$/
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

        daftarResep.appendChild(baris);
    }

    // Klik tombol tambah obat manual
    if (btnTambahObat) {
        btnTambahObat.addEventListener("click", () => {
            tambahBarisResep();
        });
    }

    // Hapus baris resep
    daftarResep.addEventListener("click", event => {
        const tombol = event.target.closest(".btn-hapus-resep");

        if (tombol) {
            tombol.closest(".resep-item").remove();
        }
    });

    // Klik rekomendasi untuk mengisi form resep
    rekomendasiContainer.addEventListener("click", event => {
        const tombol = event.target.closest(".btn-pilih-obat");

        if (!tombol) return;

        const namaObat = tombol.dataset.obat;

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
                "demam pusing", "demam lemas", "febris fatigue"
            ],
            umum_batuk_pilek_febris: [
                "batuk pilek demam", "batuk pilek panas"
            ],
            umum_batuk_berdahak: [
                "batuk berdahak", "batuk kering", "batuk"
            ],
            umum_diare: ["diare", "mencret", "bab cair"],
            umum_cefalgia: ["sakit kepala", "pusing", "cefalgia"],
            anak_demam: ["demam", "febris", "panas"],
            anak_batuk: ["batuk"],
            anak_diare: ["diare", "mencret", "bab cair"]
        };

        const hasil = templates.filter(template => {
            const kategori = normalisasi(template.kategori);

            const cocokKategori = kategori
                .split(" ")
                .some(kata => kata.length > 2 && teksInput.includes(kata));

            const cocokKataKunci = (kataKunci[template.id] || []).some(kata =>
                teksInput.includes(normalisasi(kata))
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
                <div class="card-header bg-success text-white py-2">
                    <i class="ti ti-pill me-1"></i>
                    Rekomendasi Template Terapi
                </div>

                <div class="card-body mt-2">

                    ${hasil.map(template => {
                        const daftarObat = ambilDaftarObat(template);

                        return `
                            <div class="border rounded p-3 mb-3">
                                <div class="fw-bold mb-3">
                                    ${escapeHTML(template.kategori)}
                                </div>

                                ${daftarObat.map(item => `
                                    <div class="d-flex flex-wrap justify-content-between
                                        align-items-center gap-2 border-bottom py-2">
                                        <div>
                                            <div class="small text-muted">
                                                ${escapeHTML(item.kelompok)}
                                            </div>
                                            <div class="fw-medium">
                                                ${escapeHTML(item.nama)}
                                            </div>
                                        </div>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-success btn-pilih-obat"
                                            data-obat="${escapeHTML(item.nama)}">
                                            <i class="ti ti-plus me-1"></i>
                                            Pilih
                                        </button>
                                    </div>
                                `).join("")}

                                ${(template.catatan || []).map(catatan => `
                                    <div class="small text-muted mt-2">
                                        ${escapeHTML(catatan)}
                                    </div>
                                `).join("")}
                            </div>
                        `;
                    }).join("")}
                </div>
            </div>
        `;
    }

    diagnosisInput.addEventListener("input", tampilkanRekomendasi);

    if (keluhanInput) {
        keluhanInput.addEventListener("input", tampilkanRekomendasi);
    }
});
