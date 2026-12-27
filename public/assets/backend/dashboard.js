document.addEventListener("DOMContentLoaded", function () {
    const dashboardData = window.dashboardData;

    // Grafik Kunjungan
    new Chart(document.getElementById("grafikKunjungan"), {
        type: "line",
        data: {
            labels: dashboardData.labelKunjungan,
            datasets: [
                {
                    label: "Jumlah Kunjungan",
                    data: dashboardData.dataKunjungan,
                    borderColor: "#28a879",
                    backgroundColor: "rgba(40, 168, 121, 0.12)",
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: "#28a879",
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
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                    },
                },
            },
        },
    });

    // Grafik Pendapatan
    new Chart(document.getElementById("grafikPendapatan"), {
        type: "bar",
        data: {
            labels: dashboardData.labelPendapatan,
            datasets: [
                {
                    label: "Pendapatan",
                    data: dashboardData.dataPendapatan,
                    backgroundColor: "rgba(40, 168, 121, 0.75)",
                    borderRadius: 6,
                    maxBarThickness: 45,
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
                                "Rp " +
                                new Intl.NumberFormat("id-ID").format(
                                    context.raw,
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
                                new Intl.NumberFormat("id-ID", {
                                    notation: "compact",
                                }).format(value)
                            );
                        },
                    },
                },
            },
        },
    });

    // Grafik Distribusi Status
    new Chart(document.getElementById("grafikStatus"), {
        type: "doughnut",
        data: {
            labels: dashboardData.labelStatus,
            datasets: [
                {
                    data: dashboardData.dataStatus,
                    backgroundColor: ["#ffab00", "#03c3ec", "#28a879"],
                    borderWidth: 0,
                    hoverOffset: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: "68%",
            plugins: {
                legend: {
                    position: "bottom",
                },
            },
        },
    });
});
