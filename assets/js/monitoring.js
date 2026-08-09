document.addEventListener("DOMContentLoaded", () => {

    const values = document.querySelectorAll(".vital-value");

    setInterval(() => {

        values.forEach(value => {

            if (value.textContent.includes("BPM")) {

                const bpm = 120 + Math.floor(Math.random() * 12);

                value.innerHTML = bpm + " <span class='metric-unit'>BPM</span>";

            }

        });

    }, 4000);

});