let usersTable;

$(function () {
    usersTable = $("#usersTable").DataTable({
        processing: true,
        scrollX: true,
        ajax: $("#usersTable").data("users"),

        columns: [
            {
                data: "DT_RowIndex",
                name: "DT_RowIndex",
                className: "text-center",
                orderable: false,
                searchable: false,
            },
            {
                data: "name",
                name: "name",
                className: "text-center",
            },
            {
                data: "email",
                name: "email",
                className: "text-center",
            },
            {
                data: "role",
                name: "role",
                className: "text-center",
            },
            {
                data: "status",
                name: "status",
                className: "text-center",
                render: function (data, type) {
                    if (data === "Aktif" || data === "AKTIF") {
                        return '<span class="badge bg-success">Aktif</span>';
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
                        <div class="d-inline-flex gap-3">
                            <button
                                type="button"
                                class="btn btn-sm btn-icon btn-label-warning waves-effect btn-edit"
                                title="Edit"
                                data-id="${row.id}">
                                <i class="ti ti-edit"></i>
                            </button>

                            <button
                                type="button"
                                class="btn btn-sm btn-icon btn-label-danger waves-effect btn-delete"
                                title="Hapus"
                                data-id="${row.id}">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    `;
                },
            },
        ],

        order: [[0, "asc"]],
        displayLength: 5,
        lengthMenu: [5, 10, 25, 50, 75, 100],
    });

    $(document).on("click", ".create-new", function () {
        $("#formUser")[0].reset();
        $("#userId").val("");

        $(".is-invalid").removeClass("is-invalid");
        $(".invalid-feedback").text("");

        $("#role").val("").trigger("change");
        $("#status").val("Aktif").trigger("change");

        $("#modalUser .modal-title").text("Tambah Data Pengguna");

        $("#modalUser").modal("show");
    });

    $("#formUser").on("submit", function (e) {
        e.preventDefault();

        let form = $(this);
        let id = $("#userId").val();
        let isEdit = id !== "";

        let url = isEdit ? "/users/" + id : "/users";
        let method = isEdit ? "PUT" : "POST";

        $(".is-invalid").removeClass("is-invalid");
        $(".invalid-feedback").text("");

        $.ajax({
            url: url,
            type: method,
            data: form.serialize(),

            beforeSend: function () {
                form.find('button[type="submit"]')
                    .prop("disabled", true)
                    .html('<i class="ti ti-loader me-1"></i> Menyimpan...');
            },

            success: function (response) {
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modalUser"),
                ).hide();

                form[0].reset();
                $("#userId").val("");

                $("#role").val("").trigger("change");
                $("#status").val("Aktif").trigger("change");

                $("#modalUser .modal-title").text("Tambah Data Pengguna");

                usersTable.ajax.reload(null, false);

                Swal.fire({
                    icon: "success",
                    title: "Berhasil!",
                    text: response.message,
                    showConfirmButton: false,
                    timer: 1500,
                });
            },

            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;

                    $.each(errors, function (key, messages) {
                        $('[name="' + key + '"]').addClass("is-invalid");
                        $("#error-" + key).text(messages[0]);
                    });
                } else if (xhr.status === 403) {
                    Swal.fire({
                        icon: "warning",
                        title: "Akses Ditolak!",
                        text:
                            xhr.responseJSON?.message ||
                            "Tindakan tidak diizinkan.",
                        confirmButtonText: "Mengerti",
                        didOpen: function () {
                            document.querySelector(
                                ".swal2-container",
                            ).style.zIndex = "20000";
                        },
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Gagal!",
                        text:
                            xhr.responseJSON?.message ||
                            "Terjadi kesalahan saat menyimpan user.",
                    });
                }
            },

            complete: function () {
                form.find('button[type="submit"]')
                    .prop("disabled", false)
                    .html(
                        '<i class="ti ti-device-floppy me-1"></i> Simpan User',
                    );
            },
        });
    });

    $(document).on("click", ".btn-delete", function () {
        let id = $(this).data("id");

        Swal.fire({
            title: "Yakin ingin menghapus pengguna?",
            text: "Data pengguna akan dihapus.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/users/" + id,
                    type: "POST",
                    data: {
                        _method: "DELETE",
                        _token: $('meta[name="csrf-token"]').attr("content"),
                    },

                    success: function (res) {
                        usersTable.ajax.reload(null, false);

                        Swal.fire(
                            "Terhapus!",
                            res.message ?? "Data pengguna berhasil dihapus.",
                            "success",
                        );
                    },

                    error: function (xhr) {
                        Swal.fire(
                            "Error",
                            xhr.responseJSON?.message ??
                                "Gagal menghapus data pasien.",
                            "error",
                        );
                    },
                });
            }
        });
    });

    $(document).on("click", ".btn-edit", function () {
        let id = $(this).data("id");

        $.ajax({
            url: "/users/" + id,
            type: "GET",

            success: function (res) {
                let data = res.data ?? res;

                // Isi form pengguna
                $("#userId").val(data.id);
                $("#name").val(data.name);
                $("#email").val(data.email);
                $("#role").val(data.role).trigger("change");
                $("#status").val(data.status).trigger("change");

                // Ubah judul modal
                $("#modalUser .modal-title").text("Edit Data Pengguna");

                // Tampilkan modal
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById("modalUser"),
                ).show();
            },

            error: function (xhr) {
                Swal.fire(
                    "Error",
                    xhr.responseJSON?.message ??
                        "Gagal mengambil data pengguna.",
                    "error",
                );
            },
        });
    });
});
