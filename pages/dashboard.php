<?php
require_once "includes/config.php";
?>

<?php include "includes/header.php"; ?>

<div class="container">

    <?php include "includes/sidebar.php"; ?>

    <div class="main-content">

        <?php include "includes/navbar.php"; ?>

        <?php include "includes/dashboard_cards.php"; ?>

    </div>

</div>

<?php include "includes/footer.php"; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Dashboard JS -->
<script src="assets/js/dashboard.js"></script>