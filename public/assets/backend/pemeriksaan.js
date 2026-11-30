document.addEventListener("DOMContentLoaded", () => {
    const keluhanInput = document.getElementById("keluhan_utama");
    const diagnosisInput = document.getElementById("diagnosis");
    const rekomendasiContainer = document.getElementById(
        "rekomendasiDiagnosis",
    );

    if (!keluhanInput || !diagnosisInput || !rekomendasiContainer) return;

    let templates = [];

    // Ambil data template terapi dari JSON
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

    function tampilkanRekomendasi() {
        const teksInput = normalisasi(diagnosisInput.value);

        if (!teksInput || !templates.length) {
            rekomendasiContainer.innerHTML = "";
            return;
        }

        const kataKunci = {
            umum_febris: ["demam", "febris", "panas", "panas badan"],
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

        // Bagian tampilan hasil tetap menggunakan kode sebelumnya
        rekomendasiContainer.innerHTML = `
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    Rekomendasi Template Terapi
                </div>
                <div class="card-body">
                    ${hasil
                        .map(
                            (template) => `
                        <div class="border rounded p-3 mb-3">
                            <div class="fw-bold mb-2">
                                ${escapeHTML(template.kategori)}
                            </div>
                            ${(template.obat || [])
                                .map(
                                    (obat) =>
                                        `<div>• ${escapeHTML(obat)}</div>`,
                                )
                                .join("")}
                            ${(template.catatan || [])
                                .map(
                                    (catatan) =>
                                        `<div class="small text-muted mt-2">
                                    ${escapeHTML(catatan)}
                                </div>`,
                                )
                                .join("")}
                        </div>
                    `,
                        )
                        .join("")}
                </div>
            </div>
        `;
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

    // Perbarui rekomendasi ketika keluhan atau diagnosis berubah
    keluhanInput.addEventListener("input", tampilkanRekomendasi);
    diagnosisInput.addEventListener("input", tampilkanRekomendasi);
});
