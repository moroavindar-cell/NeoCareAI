<?php

require_once "../includes/config.php";

header("Content-Type: application/json");

// Total Patients
$totalPatients = $conn->query("SELECT COUNT(*) FROM patients")->fetchColumn();

// Stable
$stablePatients = $conn->query("SELECT COUNT(*) FROM patients WHERE status='Stable'")->fetchColumn();

// Warning
$warningPatients = $conn->query("SELECT COUNT(*) FROM patients WHERE status='Warning'")->fetchColumn();

// Critical
$criticalPatients = $conn->query("SELECT COUNT(*) FROM patients WHERE status='Critical'")->fetchColumn();

// Incubators
$totalIncubators = $conn->query("SELECT COUNT(*) FROM incubators")->fetchColumn();

echo json_encode([
    "patients" => $totalPatients,
    "stable" => $stablePatients,
    "warning" => $warningPatients,
    "critical" => $criticalPatients,
    "incubators" => $totalIncubators
]);