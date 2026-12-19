$(function () {
    // Format Rupiah
    function formatRupiah(angka) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0,
        }).format(angka || 0);
    }

    // Memuat Statistik Keuangan
    function loadStatistik() {
        $.ajax({
            url: $("#tableKeuangan").data("statistik"),
            type: "GET",
            data: {
                tanggal_mulai: $("#tanggal_mulai").val(),
                tanggal_akhir: $("#tanggal_akhir").val(),
            },

            success: function (response) {
                let data = response.data;

                $("#totalPendapatan").text(formatRupiah(data.total_pendapatan));

                $("#totalTransaksi").text(data.total_transaksi);

                $("#totalTransaksiLunas").text(data.transaksi_lunas);

                $("#totalTransaksiBelumLunas").text(data.transaksi_belum_lunas);
            },

            error: function (xhr) {
                console.error("Statistik error:", xhr.responseText);

                Swal.fire({
                    icon: "error",
                    title: "Gagal!",
                    text:
                        xhr.responseJSON?.message ||
                        "Gagal mengambil statistik laporan keuangan.",
                });
            },
        });
    }

    // DataTables Riwayat Transaksi
    let laporanTable = $("#tableKeuangan").DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,

        ajax: {
            url: $("#tableKeuangan").data("laporan"),
            type: "GET",
            data: function (d) {
                d.tanggal_mulai = $("#tanggal_mulai").val();
                d.tanggal_akhir = $("#tanggal_akhir").val();
            },
            error: function (xhr) {
                console.error("DataTables AJAX Error:", xhr.status);
                console.error("Response:", xhr.responseText);

                Swal.fire({
                    icon: "error",
                    title: "Gagal!",
                    text: "Gagal memuat riwayat transaksi.",
                });
            },
        },

        columns: [
            {
                data: "DT_RowIndex",
                name: "DT_RowIndex",
                className: "text-center",
                orderable: false,
                searchable: false,
            },
            {
                data: "tanggal",
                name: "tanggal",
                className: "text-center",
            },
            {
                data: "no_antrean",
                name: "no_antrean",
                className: "text-center",
            },
            {
                data: "nama_lengkap",
                name: "nama_lengkap",
            },
            {
                data: "total_biaya",
                name: "total_tagihan",
                className: "text-end",
                render: function (data) {
                    return formatRupiah(data);
                },
            },
            {
                data: "metode",
                name: "metode_pembayaran",
                className: "text-center",
                render: function (data) {
                    return data || "-";
                },
            },
            {
                data: "status",
                name: "status",
                className: "text-center",
                render: function (data) {
                    if (data === "Lunas") {
                        return `<span class="badge bg-label-success">Lunas</span>`;
                    }

                    return `<span class="badge bg-label-danger">Belum Lunas</span>`;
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
                            class="btn btn-sm btn-icon btn-text-primary btn-detail-laporan"
                            title="Detail Transaksi"
                            data-id="${row.id}">
                            <i class="ti ti-eye"></i>
                        </button>
                    `;
                },
            },
        ],

        order: [[1, "desc"]],
        displayLength: 5,
        lengthMenu: [5, 10, 25, 50, 75, 100],
    });

    // Reset Filter Tanggal
    $("#btnResetTanggal").on("click", function () {
        $("#tanggal_mulai").val("");
        $("#tanggal_akhir").val("");

        laporanTable.ajax.reload();
        loadStatistik();
    });

    // Filter Tanggal
    $("#tanggal_mulai, #tanggal_akhir").on("change", function () {
        let mulai = $("#tanggal_mulai").val();
        let akhir = $("#tanggal_akhir").val();

        if (mulai && akhir && mulai > akhir) {
            Swal.fire(
                "Perhatian!",
                "Tanggal mulai tidak boleh melebihi tanggal akhir.",
                "warning",
            );
            return;
        }

        laporanTable.ajax.reload();
        loadStatistik();
    });

    // Cetak Laporan
    $("#btnCetakLaporan").on("click", function () {
        let mulai = $("#tanggal_mulai").val();
        let akhir = $("#tanggal_akhir").val();

        if (mulai && akhir && mulai > akhir) {
            Swal.fire(
                "Perhatian!",
                "Periksa kembali rentang tanggal laporan.",
                "warning",
            );
            return;
        }

        let url = `/keuangan/cetak`;

        let params = new URLSearchParams({
            tanggal_mulai: mulai,
            tanggal_akhir: akhir,
        });

        window.open(`${url}?${params.toString()}`, "_blank");
    });

    $(document).on("click", ".btn-detail-laporan", function () {
        let id = $(this).data("id");
        $("#modalDetailLaporan").attr("data-transaksi-id", id);

        $.ajax({
            url: `/keuangan/show/${id}`,
            type: "GET",

            success: function (response) {
                let data = response.data;

                // Format Rupiah
                function rupiah(angka) {
                    return new Intl.NumberFormat("id-ID", {
                        style: "currency",
                        currency: "IDR",
                        maximumFractionDigits: 0,
                    }).format(angka || 0);
                }

                // Format Tanggal
                function formatTanggal(tanggal) {
                    if (!tanggal) return "-";

                    let date = new Date(tanggal.replace(" ", "T"));

                    if (isNaN(date.getTime())) return "-";

                    return date.toLocaleString("id-ID", {
                        day: "2-digit",
                        month: "long",
                        year: "numeric",
                        hour: "2-digit",
                        minute: "2-digit",
                    });
                }

                // Informasi Pasien
                $("#detail_no_rm").text(data.no_rm || "-");
                $("#detail_nama_pasien").text(data.nama_lengkap || "-");
                $("#detail_no_antrean").text(data.no_antrean || "-");

                // Informasi Pemeriksaan
                $("#detail_tanggal_pemeriksaan").text(
                    formatTanggal(data.tanggal_pemeriksaan),
                );

                $("#detail_dokter").text(data.nama_dokter || "-");
                $("#detail_diagnosis").text(data.diagnosis || "-");
                $("#detail_tindakan").text(data.tindakan || "-");

                // Rincian Biaya
                $("#detail_biaya_pemeriksaan").text(
                    rupiah(data.biaya_pemeriksaan),
                );

                $("#detail_biaya_tindakan").text(rupiah(data.biaya_tindakan));

                $("#detail_biaya_obat").text(rupiah(data.biaya_obat));

                $("#detail_total_tagihan").text(rupiah(data.total_tagihan));

                // Informasi Pembayaran
                let status = data.status_pembayaran || "Belum Lunas";

                if (status === "Lunas") {
                    $("#detail_status_pembayaran").html(
                        '<span class="badge bg-label-success">Lunas</span>',
                    );
                } else {
                    $("#detail_status_pembayaran").html(
                        '<span class="badge bg-label-danger">Belum Lunas</span>',
                    );
                }

                $("#detail_metode_pembayaran").text(
                    data.metode_pembayaran || "-",
                );

                $("#detail_tanggal_pembayaran").text(
                    formatTanggal(data.tanggal_pembayaran),
                );

                $("#detail_resepsionis").text(data.nama_resepsionis || "-");

                $("#modalDetailLaporan").modal("show");
            },

            error: function (xhr) {
                console.error("Detail transaksi error:", xhr.responseText);

                Swal.fire({
                    icon: "error",
                    title: "Gagal!",
                    text:
                        xhr.responseJSON?.message ||
                        "Gagal mengambil detail transaksi.",
                });
            },
        });
    });

    $(document).on("click", "#btnCetakStruk", function () {
        let id = $("#modalDetailLaporan").attr("data-transaksi-id");
        let url = $(this).data("url");

        if (!id) {
            alert("Data transaksi tidak ditemukan.");
            return;
        }

        window.open(`${url}/${id}`, "_blank");
    });

    // Load statistik pertama kali
    loadStatistik();
});
