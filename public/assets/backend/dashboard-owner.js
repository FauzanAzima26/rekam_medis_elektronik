document.addEventListener("DOMContentLoaded", function () {
    // Pastikan data dashboard tersedia
    const canvasKunjungan = document.getElementById("chartKunjungan");
    const canvasStatus = document.getElementById("chartStatusKunjungan");

    if (typeof Chart === "undefined") {
        console.error("Chart.js belum dimuat.");
        return;
    }

    if (!canvasKunjungan || !canvasStatus) {
        console.error("Elemen canvas dashboard tidak ditemukan.");
        return;
    }

    const labelKunjungan = JSON.parse(canvasKunjungan.dataset.labels);
    const dataKunjungan = JSON.parse(canvasKunjungan.dataset.values);

    const labelStatus = JSON.parse(canvasStatus.dataset.labels);
    const dataStatus = JSON.parse(canvasStatus.dataset.values);

    // ==========================================
    // GRAFIK TREN KUNJUNGAN
    // ==========================================

    if (canvasKunjungan) {
        new Chart(canvasKunjungan, {
            type: "line",

            data: {
                labels: labelKunjungan,

                datasets: [
                    {
                        label: "Jumlah Kunjungan",
                        data: dataKunjungan,

                        borderColor: "#28a745",
                        backgroundColor: "rgba(40, 167, 69, 0.12)",

                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,

                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: "#28a745",
                        pointBorderColor: "#ffffff",
                        pointBorderWidth: 2,
                    },
                ],
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return " " + context.parsed.y + " kunjungan";
                            },
                        },
                    },
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                        grid: {
                            color: "rgba(0, 0, 0, 0.05)",
                        },
                    },

                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
            },
        });
    }

    // ==========================================
    // GRAFIK DISTRIBUSI STATUS KUNJUNGAN
    // ==========================================

    const warnaStatus = {
        Menunggu: "#ffab00",
        Dipanggil: "#03c3ec",
        Selesai: "#28c76f",
    };

    const warnaGrafik = labelStatus.map((status) => {
        return warnaStatus[status] ?? "#8592a3";
    });

    if (canvasStatus) {
        new Chart(canvasStatus, {
            type: "doughnut",

            data: {
                labels: labelStatus,

                datasets: [
                    {
                        data: dataStatus,
                        backgroundColor: warnaGrafik,
                        borderWidth: 3,
                        borderColor: "#ffffff",
                        hoverOffset: 8,
                    },
                ],
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                cutout: "68%",

                plugins: {
                    legend: {
                        display: true,
                        position: "bottom",

                        labels: {
                            usePointStyle: true,
                            padding: 20,
                        },
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const total = context.dataset.data.reduce(
                                    (sum, value) => sum + Number(value),
                                    0,
                                );

                                const jumlah = Number(context.parsed);

                                const persentase =
                                    total > 0
                                        ? ((jumlah / total) * 100).toFixed(1)
                                        : 0;

                                return ` ${context.label}: ${jumlah} (${persentase}%)`;
                            },
                        },
                    },
                },
            },
        });
    }

    // ==========================================
    // GRAFIK PENDAPATAN KLINIK
    // ==========================================

    const canvasPendapatan = document.getElementById("chartPendapatan");

    if (canvasPendapatan) {
        const labelPendapatan = JSON.parse(canvasPendapatan.dataset.labels);
        const dataPendapatan = JSON.parse(canvasPendapatan.dataset.values);

        new Chart(canvasPendapatan, {
            type: "line",

            data: {
                labels: labelPendapatan,

                datasets: [
                    {
                        label: "Pendapatan",
                        data: dataPendapatan,

                        borderColor: "#696cff",
                        backgroundColor: "rgba(105, 108, 255, 0.12)",

                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,

                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: "#696cff",
                        pointBorderColor: "#ffffff",
                        pointBorderWidth: 2,
                    },
                ],
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false,
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return (
                                    " Pendapatan: Rp " +
                                    Number(context.parsed.y).toLocaleString(
                                        "id-ID",
                                    )
                                );
                            },
                        },
                    },
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            callback: function (value) {
                                return (
                                    "Rp " +
                                    Number(value).toLocaleString("id-ID")
                                );
                            },
                        },

                        grid: {
                            color: "rgba(0, 0, 0, 0.05)",
                        },
                    },

                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
            },
        });
    }
});
