<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

require_once "../includes/config.php";

try {

    // =============================
    // Check Request Method
    // =============================
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        echo json_encode([
            "success" => false,
            "message" => "POST request only"
        ]);
        exit;
    }

    // =============================
    // Receive Data
    // =============================
    $patient_id      = $_POST['patient_id'] ?? 1;
    $incubator_id    = $_POST['incubator_id'] ?? 1;

    $temperature     = $_POST['temperature'] ?? 0;
    $humidity        = $_POST['humidity'] ?? 0;
    $heart_rate      = $_POST['heart_rate'] ?? 0;
    $spo2            = $_POST['spo2'] ?? 0;
    $respiration     = $_POST['respiration'] ?? 0;
    $blood_pressure  = $_POST['blood_pressure'] ?? "0/0";
    $weight          = $_POST['weight'] ?? 0;

    // =============================
    // Determine Status
    // =============================
    $status = "Stable";

    if (
        $temperature > 38 ||
        $temperature < 36 ||
        $heart_rate > 180 ||
        $heart_rate < 90 ||
        $spo2 < 90
    ) {

        $status = "Critical";

    } elseif (

        $temperature > 37.5 ||
        $temperature < 36.3 ||
        $heart_rate > 160 ||
        $heart_rate < 110 ||
        $spo2 < 95

    ) {

        $status = "Warning";
    }

    // =============================
    // Update Vital Signs
    // =============================
    $sql = "
    UPDATE vital_signs
    SET
        temperature=?,
        humidity=?,
        heart_rate=?,
        spo2=?,
        respiration=?,
        blood_pressure=?,
        weight=?,
        created_at=NOW()
    WHERE patient_id=?
    ";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $temperature,
        $humidity,
        $heart_rate,
        $spo2,
        $respiration,
        $blood_pressure,
        $weight,
        $patient_id
    ]);

    // If patient doesn't exist in vital_signs, insert it
    if ($stmt->rowCount() == 0) {

        $stmt = $conn->prepare("
        INSERT INTO vital_signs
        (
            patient_id,
            temperature,
            humidity,
            heart_rate,
            spo2,
            respiration,
            blood_pressure,
            weight,
            created_at
        )
        VALUES
        (
            ?,?,?,?,?,?,?,?,NOW()
        )
        ");

        $stmt->execute([
            $patient_id,
            $temperature,
            $humidity,
            $heart_rate,
            $spo2,
            $respiration,
            $blood_pressure,
            $weight
        ]);
    }

    // =============================
    // Update Patient Status
    // =============================
    $stmt = $conn->prepare("
        UPDATE patients
        SET status=?
        WHERE id=?
    ");

    $stmt->execute([
        $status,
        $patient_id
    ]);

    // =============================
    // Insert Alert
    // =============================
    if ($status != "Stable") {

        $message = $status . " detected";

        $stmt = $conn->prepare("
            INSERT INTO alerts
            (
                patient_id,
                message,
                status
            )
            VALUES
            (
                ?,?,?
            )
        ");

        $stmt->execute([
            $patient_id,
            $message,
            $status
        ]);
    }

    // =============================
    // Insert History
    // =============================
    $stmt = $conn->prepare("
        INSERT INTO history
        (
            patient_id,
            action
        )
        VALUES
        (
            ?,?
        )
    ");

    $stmt->execute([
        $patient_id,
        "Sensor Updated ($status)"
    ]);

    // =============================
    // Success Response
    // =============================
    echo json_encode([
        "success" => true,
        "patient_id" => $patient_id,
        "status" => $status,
        "temperature" => $temperature,
        "heart_rate" => $heart_rate,
        "spo2" => $spo2
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "error" => "Database Error",
        "message" => $e->getMessage()
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "error" => "General Error",
        "message" => $e->getMessage()
    ]);

}