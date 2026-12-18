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
