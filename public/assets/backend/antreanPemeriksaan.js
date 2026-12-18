$(function () {
    let antreanTable = $("#antreanTable").DataTable({
        processing: true,
        scrollX: true,
        ajax: $("#antreanTable").data("antrean"),

        columns: [
            {
                data: "no_antrean",
                name: "no_antrean",
                className: "text-center",
            },
            {
                data: "pasien.nama_lengkap",
                name: "nama_lengkap",
                className: "text-center",
            },
            {
                data: "status",
                name: "status",
                className: "text-center",
                render: function (data, type) {
                    if (type === "display") {
                        return data === "Selesai"
                            ? '<span class="badge bg-success">Selesai</span>'
                            : '<span class="badge bg-primary">' +
                                  data +
                                  "</span>";
                    }
                    return data;
                },
            },
            {
                data: null,
                className: "text-center",
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    if (row.status === "Selesai") {
                        return `
                        <button
                            type="button"
                            class="btn btn-sm btn-info btn-detail-pemeriksaan"
                            data-id="${row.pemeriksaan_id}">
                            <i class="ti ti-eye me-1"></i>
                            Detail
                        </button>`;
                    }

                    if (row.status === "Dipanggil") {
                        return `
                        <a
                            href="/pemeriksaan/create?pendaftaran_id=${row.id}"
                            class="btn btn-sm btn-primary">
                            <i class="ti ti-stethoscope me-1"></i>
                            Mulai Pemeriksaan
                        </a>`;
                    }

                    return `
                    <button
                        type="button"
                        class="btn btn-sm btn-info btn-panggil"
                        data-id="${row.id}">
                        <i class="ti ti-volume me-1"></i>
                        Panggil
                    </button>`;
                },
            },
        ],

        order: [],
        displayLength: 5,
        lengthMenu: [5, 10, 25, 50, 75, 100],
    });
});

$(document).on("click", ".btn-panggil", function () {
    const id = $(this).data("id");

    Swal.fire({
        title: "Panggil pasien?",
        text: "Status antrean akan diubah menjadi Dipanggil.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Ya, Panggil",
        cancelButtonText: "Batal",
    }).then((result) => {
        if (result.isConfirmed) {
            updateStatusAntrean(id, "Dipanggil");
        }
    });
});

function updateStatusAntrean(id, status) {
    $.ajax({
        url: `/antrean-pemeriksaan/${id}/status`,
        type: "PATCH",
        data: {
            status: status,
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            Swal.fire("Berhasil", response.message, "success");
            $("#antreanTable").DataTable().ajax.reload(null, false);
        },
        error: function (xhr) {
            Swal.fire(
                "Gagal",
                xhr.responseJSON?.message || "Status antrean gagal diperbarui.",
                "error",
            );
        },
    });
}

$(document).on("click", ".btn-detail-pemeriksaan", function () {
    const id = $(this).data("id");

    console.log("ID Pemeriksaan:", id);

    $("#modalDetailPemeriksaan").modal("show");
});

$(document).on("click", ".btn-detail-pemeriksaan", function () {
    const id = $(this).data("id");
    const modalElement = document.getElementById("modalDetailPemeriksaan");
    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    modal.show();

    $("#loadingDetail").show();
    $("#kontenDetail").hide();
    $("#errorDetail").hide();

    $.ajax({
        url: `/pemeriksaan/${id}`,
        type: "GET",
        dataType: "json",
        headers: {
            Accept: "application/json",
        },
        success: function (data) {
            tampilkanDetailPemeriksaan(data);
        },
        error: function (xhr) {
            console.error(xhr.responseText);

            $("#loadingDetail").hide();
            $("#kontenDetail").hide();
            $("#errorDetail").show();
        },
    });
});

function escapeDetail(value) {
    return $("<div>")
        .text(value ?? "-")
        .html();
}

function formatRupiah(angka) {
    return "Rp " + Number(angka || 0).toLocaleString("id-ID");
}

function setDetail(selector, value) {
    $(selector).text(value ?? "-");
}

function tampilkanDetailPemeriksaan(data) {
    // Informasi pasien
    setDetail("#detailPasien", data.pasien);
    setDetail("#detailAntrean", data.no_antrean);
    setDetail("#detailTanggal", data.tanggal);
    setDetail("#detailDokter", data.dokter);

    // Hasil pemeriksaan
    setDetail("#detailTekananDarah", data.tekanan_darah);

    setDetail(
        "#detailSuhu",
        data.suhu_tubuh && data.suhu_tubuh !== "-"
            ? data.suhu_tubuh + " °C"
            : "-",
    );

    setDetail(
        "#detailBeratBadan",
        data.berat_badan && data.berat_badan !== "-"
            ? data.berat_badan + " kg"
            : "-",
    );

    setDetail(
        "#detailTinggiBadan",
        data.tinggi_badan && data.tinggi_badan !== "-"
            ? data.tinggi_badan + " cm"
            : "-",
    );

    setDetail("#detailKeluhan", data.keluhan_utama);
    setDetail("#detailTindakan", data.tindakan);
    setDetail("#detailDiagnosis", data.diagnosis);
    setDetail("#detailCatatan", data.catatan);

    // Resep obat
    const resep = data.resep || [];

    $("#jumlahResep").text(resep.length + " Obat");

    if (resep.length > 0) {
        const resepHTML = `
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No.</th>
                            <th>Nama Obat</th>
                            <th>Dosis</th>
                            <th>Jumlah</th>
                            <th>Aturan Pakai</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${resep
                            .map(
                                (item, index) => `
                            <tr>
                                <td>${index + 1}</td>
                                <td class="fw-semibold">${escapeDetail(item.nama_obat)}</td>
                                <td>${escapeDetail(item.dosis)}</td>
                                <td>${escapeDetail(item.jumlah)}</td>
                                <td>${escapeDetail(item.aturan_pakai)}</td>
                                <td>${escapeDetail(item.catatan)}</td>
                            </tr>
                        `,
                            )
                            .join("")}
                    </tbody>
                </table>
            </div>
        `;
        $("#detailResep").html(resepHTML);
    } else {
        $("#detailResep").html(`
            <div class="text-center py-4 text-muted">
                <i class="ti ti-pill-off fs-1 d-block mb-2"></i>
                Belum ada resep obat.
            </div>
        `);
    }

    // Tagihan pemeriksaan
    setDetail("#detailBiayaPemeriksaan", formatRupiah(data.biaya_pemeriksaan));
    setDetail("#detailBiayaTindakan", formatRupiah(data.biaya_tindakan));
    setDetail("#detailBiayaObat", formatRupiah(data.biaya_obat));
    setDetail("#detailTotalTagihan", formatRupiah(data.total_tagihan));

    // Tampilkan konten
    $("#loadingDetail").hide();
    $("#errorDetail").hide();
    $("#kontenDetail").show();
}
