<?php include "includes/dashboard_cards.php"; ?>

<script>

function loadDashboard() {

    fetch("api/dashboard_stats.php")
        .then(response => response.json())
        .then(data => {

            document.getElementById("totalPatients").textContent = data.patients;
            document.getElementById("stablePatients").textContent = data.stable;
            document.getElementById("warningPatients").textContent = data.warning;
            document.getElementById("criticalPatients").textContent = data.critical;
            document.getElementById("totalIncubators").textContent = data.incubators;

        });

}

loadDashboard();

setInterval(loadDashboard,1000);

</script>