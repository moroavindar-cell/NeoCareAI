// ======================================
// NeoCare AI Dashboard
// ======================================

document.addEventListener("DOMContentLoaded", () => {

    // ============================
    // Vital Signs Chart
    // ============================

    const ctx = document.getElementById("vitalChart");

    if (ctx) {

        new Chart(ctx, {

            type: "line",

            data: {

                labels: [
                    "08:00",
                    "09:00",
                    "10:00",
                    "11:00",
                    "12:00",
                    "13:00",
                    "14:00"
                ],

                datasets: [

                    {
                        label: "Heart Rate",

                        data: [122,126,130,128,132,127,129],

                        borderColor: "#EF4444",

                        backgroundColor: "rgba(239,68,68,.10)",

                        tension: .4,

                        fill: true,

                        borderWidth: 3,

                        pointRadius: 4
                    },

                    {
                        label: "Temperature",

                        data: [36.5,36.7,36.8,36.9,36.8,36.7,36.9],

                        borderColor: "#F59E0B",

                        backgroundColor: "transparent",

                        tension: .4,

                        borderWidth: 3,

                        pointRadius: 4
                    },

                    {
                        label: "Oxygen",

                        data: [98,98,99,98,97,98,99],

                        borderColor: "#2563EB",

                        backgroundColor: "transparent",

                        tension: .4,

                        borderWidth: 3,

                        pointRadius: 4
                    }

                ]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        position: "top"

                    }

                },

                interaction: {

                    intersect: false,

                    mode: "index"

                },

                scales: {

                    y: {

                        beginAtZero: false,

                        grid: {

                            color: "#EEF2F7"

                        }

                    },

                    x: {

                        grid: {

                            display: false

                        }

                    }

                }

            }

        });

    }

    // ============================
    // Animate Statistic Numbers
    // ============================

    const counters = document.querySelectorAll(".stat-value");

    counters.forEach(counter => {

        const text = counter.textContent.trim();

        if (isNaN(parseFloat(text))) return;

        const target = parseFloat(text);

        let value = 0;

        const increment = target / 40;

        const update = () => {

            value += increment;

            if (value >= target) {

                counter.textContent = target;

                return;

            }

            counter.textContent = Math.floor(value);

            requestAnimationFrame(update);

        };

        update();

    });

    // ============================
    // Floating Button
    // ============================

    const floating = document.querySelector(".floating-button");

    if (floating) {

        floating.addEventListener("click", () => {

            alert("Quick Action Menu");

        });

    }

});