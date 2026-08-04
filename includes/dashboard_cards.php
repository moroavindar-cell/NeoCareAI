<?php

// =========================
// Total Patients
// =========================
$stmt = $conn->query("SELECT COUNT(*) FROM patients");
$totalPatients = $stmt->fetchColumn();

// =========================
// Stable Patients
// =========================
$stmt = $conn->query("SELECT COUNT(*) FROM patients WHERE status='Stable'");
$stablePatients = $stmt->fetchColumn();

// =========================
// Warning Patients
// =========================
$stmt = $conn->query("SELECT COUNT(*) FROM patients WHERE status='Warning'");
$warningPatients = $stmt->fetchColumn();

// =========================
// Critical Patients
// =========================
$stmt = $conn->query("SELECT COUNT(*) FROM patients WHERE status='Critical'");
$criticalPatients = $stmt->fetchColumn();

// =========================
// Total Incubators
// =========================
$stmt = $conn->query("SELECT COUNT(*) FROM incubators");
$totalIncubators = $stmt->fetchColumn();

?>

<div class="cards">

    <div class="card">
        <i class="fa-solid fa-baby"></i>
        <h4>Total Patients</h4>
        <h2 id="totalPatients"><?= $totalPatients ?></h2>
    </div>

    <div class="card">
        <i class="fa-solid fa-heart-circle-check"></i>
        <h4>Stable</h4>
        <h2 id="stablePatients"><?= $stablePatients ?></h2>
    </div>

    <div class="card">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <h4>Warning</h4>
        <h2 id="warningPatients"><?= $warningPatients ?></h2>
    </div>

    <div class="card">
        <i class="fa-solid fa-circle-exclamation"></i>
        <h4>Critical</h4>
        <h2 id="criticalPatients"><?= $criticalPatients ?></h2>
    </div>

    <div class="card">
        <i class="fa-solid fa-bed-pulse"></i>
        <h4>Incubators</h4>
        <h2 id="totalIncubators"><?= $totalIncubators ?></h2>
    </div>

</div>