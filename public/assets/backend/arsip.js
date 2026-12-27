$(function () {
    const pasienTable = $("#arsipPasienTable");
    const pendaftaranTable = $("#arsipPendaftaranTable");

    const role = pasienTable.data("role");
    const isOwner = role === "OWNER";

    // CSRF TOKEN
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": csrfToken,
        },
    });

    // FORMAT TANGGAL
    function formatTanggal(data) {
        if (!data) return "-";
        return data.substring(0, 10).split("-").reverse().join("-");
    }

    // TOMBOL AKSI
    function actionButtons(id, type) {
        let buttons = `
            <button type="button"
                class="btn btn-sm btn-icon btn-label-success waves-effect btn-restore"
                title="Pulihkan"
                data-id="${id}"
                data-type="${type}">
                <i class="ti ti-refresh"></i>
            </button>
        `;

        if (isOwner) {
            buttons += `
                <button type="button"
                    class="btn btn-sm btn-icon btn-label-danger waves-effect btn-delete"
                    title="Hapus Permanen"
                    data-id="${id}"
                    data-type="${type}">
                    <i class="ti ti-trash"></i>
                </button>
            `;
        }

        return `<div class="d-inline-flex gap-2">${buttons}</div>`;
    }

    // ==========================================
    // DATATABLE ARSIP PASIEN
    // ==========================================

    const tablePasien = pasienTable.DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        ajax: pasienTable.data("url"),

        columns: [
            {
                data: "DT_RowIndex",
                className: "text-center",
                orderable: false,
                searchable: false,
            },
            { data: "no_rm", className: "text-center" },
            { data: "nama_lengkap", className: "text-center" },
            {
                data: "tanggal_lahir",
                className: "text-center",
                render: formatTanggal,
            },
            {
                data: "gender",
                className: "text-center",
                render: function (data) {
                    if (data === "L") return "Laki-laki";
                    if (data === "P") return "Perempuan";
                    return data ?? "-";
                },
            },
            { data: "usia", className: "text-center" },
            { data: "no_hp", className: "text-center" },
            { data: "alamat" },
            { data: "jenis_pasien", className: "text-center" },
            { data: "pengarsip", className: "text-center" },
            { data: "tanggal_arsip", className: "text-center" },
            {
                data: null,
                className: "text-center",
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return actionButtons(row.id, "pasien");
                },
            },
        ],

        order: [[0, "asc"]],
        displayLength: 5,
        lengthMenu: [5, 10, 25, 50, 75, 100],
    });

    // ==========================================
    // DATATABLE ARSIP PENDAFTARAN
    // ==========================================

    const tablePendaftaran = pendaftaranTable.DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        ajax: pendaftaranTable.data("url"),

        columns: [
            {
                data: "DT_RowIndex",
                className: "text-center",
                orderable: false,
                searchable: false,
            },
            { data: "no_antrean", className: "text-center" },
            { data: "no_rm", className: "text-center" },
            { data: "nama_pasien", className: "text-center" },
            {
                data: "tanggal_kunjungan",
                className: "text-center",
                render: formatTanggal,
            },
            { data: "jenis_kunjungan", className: "text-center" },
            { data: "status", className: "text-center" },
            { data: "pengarsip", className: "text-center" },
            { data: "tanggal_arsip", className: "text-center" },
            {
                data: null,
                className: "text-center",
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return actionButtons(row.id, "pendaftaran");
                },
            },
        ],

        order: [[0, "asc"]],
        displayLength: 5,
        lengthMenu: [5, 10, 25, 50, 75, 100],
    });

    // ==========================================
    // RESTORE DATA
    // ==========================================

    $(document).on("click", ".btn-restore", function () {
        const id = $(this).data("id");
        const type = $(this).data("type");

        const nama = type === "pasien" ? "Pasien" : "Pendaftaran";

        Swal.fire({
            title: `Pulihkan ${nama}?`,
            text: "Data akan dikembalikan ke daftar aktif.",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Pulihkan",
            cancelButtonText: "Batal",
            confirmButtonColor: "#28a745",
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: `/arsip/${type}/${id}/restore`,
                type: "POST",

                success: function (response) {
                    Swal.fire("Berhasil!", response.message, "success");

                    if (type === "pasien") {
                        tablePasien.ajax.reload(null, false);
                    } else {
                        tablePendaftaran.ajax.reload(null, false);
                    }
                },

                error: function (xhr) {
                    Swal.fire(
                        "Gagal!",
                        xhr.responseJSON?.message ||
                            `Data ${nama.toLowerCase()} gagal dipulihkan.`,
                        "error",
                    );
                },
            });
        });
    });

    // ==========================================
    // HAPUS PERMANEN
    // ==========================================

    $(document).on("click", ".btn-delete", function () {
        const id = $(this).data("id");
        const type = $(this).data("type");

        if (!isOwner) return;

        const nama = type === "pasien" ? "Pasien" : "Pendaftaran";

        Swal.fire({
            title: `Hapus Permanen Data ${nama}?`,
            text: `Data ${nama.toLowerCase()} akan dihapus secara permanen dan tidak dapat dipulihkan kembali. Tindakan ini tidak dapat dibatalkan.`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Hapus Permanen",
            cancelButtonText: "Batal",
            confirmButtonColor: "#d33",
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: `/arsip/${type}/${id}`,
                type: "DELETE",

                success: function (response) {
                    Swal.fire("Berhasil!", response.message, "success");

                    if (type === "pasien") {
                        tablePasien.ajax.reload(null, false);
                    } else {
                        tablePendaftaran.ajax.reload(null, false);
                    }
                },

                error: function (xhr) {
                    let message = `Data ${nama.toLowerCase()} gagal dihapus permanen.`;

                    if (xhr.status === 422) {
                        message =
                            xhr.responseJSON?.message ||
                            `Data ${nama.toLowerCase()} masih memiliki riwayat terkait sehingga tidak dapat dihapus permanen.`;
                    } else if (xhr.status === 404) {
                        message = `Data ${nama.toLowerCase()} tidak ditemukan di Tempat Sampah.`;
                    } else if (xhr.status === 403) {
                        message =
                            "Anda tidak memiliki izin untuk menghapus data secara permanen.";
                    } else if (xhr.status === 500) {
                        message =
                            "Terjadi kesalahan pada sistem. Data gagal dihapus permanen. Silakan coba kembali.";
                    }

                    Swal.fire({
                        title: "Penghapusan Tidak Dapat Dilakukan",
                        text: message,
                        icon: "warning",
                        confirmButtonText: "Mengerti",
                    });
                },
            });
        });
    });
});
