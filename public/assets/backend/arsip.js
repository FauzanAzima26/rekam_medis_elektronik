$(function () {
    let arsipTable = $("#arsipTable").DataTable({
        processing: true,
        scrollX: true,
        ajax: $("#arsipTable").data("arsip"),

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
                data: "tanggal_lahir",
                name: "tanggal_lahir",
                className: "text-center",
                render: function (data) {
                    if (!data) return "-";
                    return data.substring(0, 10).split("-").reverse().join("-");
                },
            },
            {
                data: "gender",
                name: "gender",
                className: "text-center",
                render: function (data) {
                    if (data === "L") return "Laki-laki";
                    if (data === "P") return "Perempuan";

                    return data ?? "-";
                },
            },
            {
                data: "usia",
                name: "usia",
                className: "text-center",
            },
            {
                data: "no_hp",
                name: "no_hp",
                className: "text-center",
            },
            {
                data: "alamat",
                name: "alamat",
            },
            {
                data: "jenis_pasien",
                name: "jenis_pasien",
                className: "text-center",
            },
            {
                data: "pengarsip",
                name: "deleted_by.name",
                className: "text-center",
            },
            {
                data: "tanggal_arsip",
                name: "tanggal_arsip",
                className: "text-center",
            },
            {
                data: null,
                className: "text-center",
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    const role = $("#arsipTable").data("role");

                    let buttons = `
                        <button
                            type="button"
                            class="btn btn-sm btn-icon btn-label-success waves-effect btn-restore"
                            title="Pulihkan"
                            data-id="${row.id}">
                            <i class="ti ti-refresh"></i>
                        </button>
                    `;

                    if (role === "OWNER") {
                        buttons += `
                            <button
                                type="button"
                                class="btn btn-sm btn-icon btn-label-danger waves-effect btn-delete"
                                title="Hapus Permanen"
                                data-id="${row.id}">
                                <i class="ti ti-trash"></i>
                            </button>
                        `;
                    }

                    return `<div class="d-inline-flex gap-3">${buttons}</div>`;
                },
            },
        ],

        order: [[0, "asc"]],
        displayLength: 5,
        lengthMenu: [5, 10, 25, 50, 75, 100],
    });
});

$(document).on("click", ".btn-restore", function () {
    const id = $(this).data("id");

    Swal.fire({
        title: "Pulihkan Pasien?",
        text: "Data pasien akan dikembalikan ke daftar Data Pasien.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Ya, Pulihkan",
        cancelButtonText: "Batal",
        confirmButtonColor: "#28a745",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/arsip/${id}/restore`,
                type: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr("content"),
                },
                success: function (response) {
                    Swal.fire("Berhasil!", response.message, "success");
                    $("#arsipTable").DataTable().ajax.reload(null, false);
                },
                error: function (xhr) {
                    Swal.fire(
                        "Gagal!",
                        xhr.responseJSON?.message || "Pasien gagal dipulihkan.",
                        "error",
                    );
                },
            });
        }
    });
});

$(document).on("click", ".btn-delete", function () {
    const id = $(this).data("id");

    Swal.fire({
        title: "Hapus Permanen?",
        text: "Data pasien yang dihapus tidak dapat dikembalikan!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Hapus Permanen",
        cancelButtonText: "Batal",
        confirmButtonColor: "#d33",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/arsip/${id}`,
                type: "DELETE",
                data: {
                    _token: $('meta[name="csrf-token"]').attr("content"),
                },
                success: function (response) {
                    Swal.fire("Berhasil!", response.message, "success");

                    $("#arsipTable").DataTable().ajax.reload(null, false);
                },
                error: function (xhr) {
                    Swal.fire(
                        "Tidak Dapat Dihapus!",
                        xhr.responseJSON?.message || "Data gagal dihapus.",
                        "error",
                    );
                },
            });
        }
    });
});
