let pembayaranTable;

$(function () {
    pembayaranTable = $("#pembayaranTable").DataTable({
        processing: true,
        scrollX: true,
        ajax: $("#pembayaranTable").data("pembayaran"),

        columns: [
            {
                data: "DT_RowIndex",
                name: "DT_RowIndex",
                className: "text-center",
                orderable: false,
                searchable: false,
            },
            {
                data: "no_rm",
                name: "no_rm",
                className: "text-center",
            },
            {
                data: "nama_lengkap",
                name: "nama_lengkap",
                className: "text-center",
            },
            {
                data: "total",
                name: "total",
                className: "text-center",
            },
            {
                data: "status",
                name: "status",
                className: "text-center",
                render: function (data, type) {
                    if (data === "Lunas" || data === "LUNAS") {
                        return '<span class="badge bg-success">Lunas</span>';
                    }
                    return '<span class="badge bg-danger">' + data + "</span>";
                },
            },
            {
                data: null,
                className: "text-center",
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return `
                        <button
                            type="button"
                            class="btn btn-sm btn-label-primary btn-bayar"
                            data-id="${row.id}">
                            <i class="ti ti-receipt-2 me-1"></i>
                            Bayar
                        </button>`;
                },
            },
        ],

        order: [[0, "asc"]],
        displayLength: 5,
        lengthMenu: [5, 10, 25, 50, 75, 100],
    });
});

$(document).on("click", ".btn-bayar", function () {
    let id = $(this).data("id");

    // Reset form
    $("#modalKonfirmasiPembayaran form").trigger("reset");
    $("#metode_pembayaran").val("").removeClass("is-invalid");
    $("#catatan_pembayaran").val("");

    $.ajax({
        url: `/pembayaran/${id}`,
        type: "GET",
        dataType: "json",

        success: function (response) {
            let data = response.data;

            $("#pemeriksaan_id").val(data.id);
            $("#bayar_no_rm").text(data.no_rm);
            $("#bayar_nama").text(data.nama_lengkap);

            $("#bayar_pemeriksaan").text(formatRupiah(data.biaya_pemeriksaan));

            $("#bayar_tindakan").text(formatRupiah(data.biaya_tindakan));

            $("#bayar_obat").text(formatRupiah(data.biaya_obat));

            $("#bayar_total").text(formatRupiah(data.total_tagihan));

            $("#modalKonfirmasiPembayaran").modal("show");
        },

        error: function (xhr) {
            Swal.fire(
                "Gagal!",
                xhr.responseJSON?.message || "Gagal mengambil detail tagihan.",
                "error",
            );
        },
    });
});

function formatRupiah(angka) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
    }).format(angka || 0);
}

$("#btnKonfirmasiPembayaran").on("click", function () {
    let button = $(this);

    let pemeriksaan_id = $("#pemeriksaan_id").val();
    let metode_pembayaran = $("#metode_pembayaran").val();
    let catatan = $("#catatan_pembayaran").val();

    // Validasi metode pembayaran
    if (!metode_pembayaran) {
        $("#metode_pembayaran").addClass("is-invalid");
        return;
    }

    $("#metode_pembayaran").removeClass("is-invalid");

    Swal.fire({
        target: document.getElementById("modalKonfirmasiPembayaran"),
        title: "Konfirmasi Pembayaran?",
        text: "Pastikan pembayaran pasien sudah diterima.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Ya, Konfirmasi",
        cancelButtonText: "Batal",
        confirmButtonColor: "#28a745",
    }).then((result) => {
        if (!result.isConfirmed) return;

        button.prop("disabled", true);

        $.ajax({
            url: "/pembayaran/konfirmasi",
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                pemeriksaan_id: pemeriksaan_id,
                metode_pembayaran: metode_pembayaran,
                catatan: catatan,
            },

            success: function (response) {
                $("#modalKonfirmasiPembayaran").modal("hide");

                pembayaranTable.ajax.reload(null, false);

                Swal.fire({
                    title: "Berhasil!",
                    text: response.message,
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false,
                });
            },

            error: function (xhr) {
                Swal.fire({
                    target: document.getElementById(
                        "modalKonfirmasiPembayaran",
                    ),
                    title: "Gagal!",
                    text:
                        xhr.responseJSON?.message ||
                        "Terjadi kesalahan saat memproses pembayaran.",
                    icon: "error",
                });
            },

            complete: function () {
                button.prop("disabled", false);
            },
        });
    });
});
