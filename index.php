<?php
require_once "includes/config.php";
include "includes/header.php";
?>

<div class="container">

    <?php include "includes/sidebar.php"; ?>

    <div class="main-content">

        <?php include "includes/navbar.php"; ?>

        <?php include "includes/dashboard_cards.php"; ?>

    </div>

</div>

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

        })
        .catch(error => console.error("Dashboard Error:", error));

}

// أول تحميل
loadDashboard();

// تحديث كل ثانية
setInterval(loadDashboard, 1000);

</script>

<?php
include "includes/footer.php";
?>