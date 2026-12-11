import Chart from "chart.js/auto";

Chart.defaults.font.family = "'Inter', ui-sans-serif, system-ui, sans-serif";
Chart.defaults.color = "#6b7280";
Chart.defaults.borderColor = "#e5e7eb";

const colors = {
    primary: "#1e3a8a",
    primarySoft: "rgba(30, 58, 138, 0.12)",
    status: {
        paid: "#16a34a",
        pending: "#eab308",
        cancelled: "#ef4444",
    },
};

const dashboardData = window.dashboardData;

if (dashboardData) {
    // Booking Trend
    const bookingTrend = dashboardData.bookingTrend;

    new Chart(document.getElementById("bookingTrendChart"), {
        type: "line",
        data: {
            labels: bookingTrend.map((item) => item.month),
            datasets: [
                {
                    label: "Total Booking",
                    data: bookingTrend.map((item) => Number(item.total)),
                    borderColor: colors.primary,
                    backgroundColor: colors.primarySoft,
                    pointBackgroundColor: colors.primary,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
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

    // Booking Status
    const bookingStatuses = dashboardData.bookingStatuses;

    const statusLabels = {
        pending: "Pending",
        paid: "Paid",
        cancelled: "Cancelled",
    };

    new Chart(document.getElementById("bookingStatusChart"), {
        type: "doughnut",
        data: {
            labels: bookingStatuses.map(
                (item) => statusLabels[item.status] ?? item.status,
            ),
            datasets: [
                {
                    data: bookingStatuses.map((item) => Number(item.total)),
                    backgroundColor: bookingStatuses.map(
                        (item) => colors.status[item.status] ?? "#9ca3af",
                    ),
                    borderColor: "#ffffff",
                    borderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
        },
    });

    // Revenue by Route
    const revenueByRoute = dashboardData.revenueByRoute;

    new Chart(document.getElementById("revenueByRouteChart"), {
        type: "bar",
        data: {
            labels: revenueByRoute.map(
                (item) => `${item.origin} → ${item.destination}`,
            ),
            datasets: [
                {
                    label: "Revenue",
                    data: revenueByRoute.map((item) => Number(item.revenue)),
                    backgroundColor: colors.primary,
                    borderRadius: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (value) =>
                            "Rp " + Number(value).toLocaleString("id-ID"),
                    },
                },
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (context) =>
                            "Rp " + Number(context.raw).toLocaleString("id-ID"),
                    },
                },
            },
        },
    });
}
