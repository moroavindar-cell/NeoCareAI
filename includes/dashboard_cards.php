<?php
// Dashboard Cards
?>

<!-- ==========================================================
KPI CARDS
========================================================== -->

<div class="kpi-grid">

    <!-- Total Patients -->
    <div class="kpi-card blue">
        <div class="card-icon">
            <i class="fa-solid fa-baby"></i>
        </div>
        <div class="card-content">
            <span>Total Patients</span>
            <h2 id="totalPatients">
                <?php
                try{
                    echo $conn->query("SELECT COUNT(*) FROM patients")->fetchColumn();
                }catch(Exception $e){
                    echo "0";
                }
                ?>
            </h2>
            <small>Registered Neonates</small>
        </div>
    </div>

    <!-- Stable -->
    <div class="kpi-card green">
        <div class="card-icon">
            <i class="fa-solid fa-heart-circle-check"></i>
        </div>
        <div class="card-content">
            <span>Stable</span>
            <h2 id="stablePatients">
                <?php
                try{
                    echo $conn->query("SELECT COUNT(*) FROM patients WHERE status='Stable'")->fetchColumn();
                }catch(Exception $e){
                    echo "0";
                }
                ?>
            </h2>
            <small>Healthy Babies</small>
        </div>
    </div>

    <!-- Warning -->
    <div class="kpi-card orange">
        <div class="card-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div class="card-content">
            <span>Warning</span>
            <h2 id="warningPatients">
                <?php
                try{
                    echo $conn->query("SELECT COUNT(*) FROM patients WHERE status='Warning'")->fetchColumn();
                }catch(Exception $e){
                    echo "0";
                }
                ?>
            </h2>
            <small>Need Attention</small>
        </div>
    </div>

    <!-- Critical -->
    <div class="kpi-card red">
        <div class="card-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>
        <div class="card-content">
            <span>Critical</span>
            <h2 id="criticalPatients">
                <?php
                try{
                    echo $conn->query("SELECT COUNT(*) FROM patients WHERE status='Critical'")->fetchColumn();
                }catch(Exception $e){
                    echo "0";
                }
                ?>
            </h2>
            <small>Emergency Cases</small>
        </div>
    </div>

    <!-- Incubators -->
    <div class="kpi-card purple">
        <div class="card-icon">
            <i class="fa-solid fa-bed-pulse"></i>
        </div>
        <div class="card-content">
            <span>Incubators</span>
            <h2 id="totalIncubators">
                <?php
                try{
                    echo $conn->query("SELECT COUNT(*) FROM incubators")->fetchColumn();
                }catch(Exception $e){
                    echo "0";
                }
                ?>
            </h2>
            <small>Connected Devices</small>
        </div>
    </div>

</div>

<!-- ==========================================================
FIRST ROW
========================================================== -->

<div class="dashboard-grid">

    <!-- LEFT -->

    <div class="left-panel">

        <div class="panel">

            <div class="panel-header">

                <h3>Vital Signs Trends</h3>

                <select>

                    <option>Today</option>

                    <option>Last 24 Hours</option>

                    <option>Last Week</option>

                </select>

            </div>

            <canvas id="vitalChart"></canvas>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="right-panel">

        <div class="panel">

            <div class="panel-header">

                <h3>Live Monitor</h3>

                <span class="live-badge">

                    ● LIVE

                </span>

            </div>

            <img
                src="assets/images/incubator.jpg"
                class="live-image"
                alt="Incubator">

            <div class="live-cards">

                <div>

                    <span>Heart Rate</span>

                    <h2 id="heartRate">

                        142

                    </h2>

                    <small>bpm</small>

                </div>

                <div>

                    <span>SpO₂</span>

                    <h2 id="spo2">

                        98%

                    </h2>

                    <small>Normal</small>

                </div>

                <div>

                    <span>Temperature</span>

                    <h2 id="temperature">

                        36.8°C

                    </h2>

                    <small>Optimal</small>

                </div>

                <div>

                    <span>Humidity</span>

                    <h2 id="humidity">

                        58%</h2>

                    <small>Optimal</small>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- ==========================================================
SECOND ROW
========================================================== -->

<div class="dashboard-grid second-grid">

    <!-- ================= RECENT PATIENTS ================= -->

    <div class="left-panel">

        <div class="panel">

            <div class="panel-header">

                <h3>Recent Patients</h3>

                <a href="index.php?page=patients">

                    View All

                </a>

            </div>

            <table class="patient-table">

                <thead>

                    <tr>

                        <th>Patient</th>

                        <th>Incubator</th>

                        <th>Heart</th>

                        <th>SpO₂</th>

                        <th>AI Risk</th>

                        <th>Status</th>

                        <th></th>

                    </tr>

                </thead>

                <tbody>

                <?php

                try{

                    $stmt=$conn->query("
                    SELECT
                        p.id,
                        p.first_name,
                        p.last_name,
                        p.status,
                        i.incubator_name
                    FROM patients p
                    LEFT JOIN incubators i
                    ON p.incubator_id=i.id
                    ORDER BY p.id DESC
                    LIMIT 5
                    ");

                    while($row=$stmt->fetch(PDO::FETCH_ASSOC)):

                    $risk=rand(5,35);

                ?>

                <tr>

                    <td>

                        <div class="patient">

                            <div class="avatar">

                                <?= strtoupper(substr($row["first_name"],0,1)); ?>

                            </div>

                            <div>

                                <strong>

                                    <?= htmlspecialchars($row["first_name"]." ".$row["last_name"]); ?>

                                </strong>

                                <small>

                                    #NC<?= sprintf("%03d",$row["id"]); ?>

                                </small>

                            </div>

                        </div>

                    </td>

                    <td>

                        <?= htmlspecialchars($row["incubator_name"]); ?>

                    </td>

                    <td>

                        <?= rand(135,150); ?> bpm

                    </td>

                    <td>

                        <?= rand(95,99); ?>%

                    </td>

                    <td>

                        <div class="risk-circle">

                            <?= $risk ?>%

                        </div>

                    </td>

                    <td>

                        <span class="status <?= strtolower($row["status"]); ?>">

                            <?= htmlspecialchars($row["status"]); ?>

                        </span>

                    </td>

                    <td>

                        <button class="action-btn">

                            <i class="fa-solid fa-eye"></i>

                        </button>

                    </td>

                </tr>

                <?php

                    endwhile;

                }catch(Exception $e){

                    echo "<tr><td colspan='7'>No patients found.</td></tr>";

                }

                ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- ================= RIGHT COLUMN ================= -->

    <div class="right-panel">

        <!-- AI ANALYSIS -->

        <div class="panel">

            <div class="panel-header">

                <h3>AI Analysis</h3>

            </div>

            <div class="ai-card success">

                <i class="fa-solid fa-circle-check"></i>

                <div>

                    <h4>Stable Prediction</h4>

                    <p>

                        AI confirms stable vital signs.

                    </p>

                </div>

            </div>

            <div class="ai-card warning">

                <i class="fa-solid fa-temperature-three-quarters"></i>

                <div>

                    <h4>Temperature Alert</h4>

                    <p>

                        Incubator 02 temperature increased.

                    </p>

                </div>

            </div>

            <div class="ai-card danger">

                <i class="fa-solid fa-heart-circle-exclamation"></i>

                <div>

                    <h4>Critical Prediction</h4>

                    <p>

                        Immediate medical intervention recommended.

                    </p>

                </div>

            </div>

        </div>

        <!-- QUICK ACTIONS -->

        <div class="panel">

            <div class="panel-header">

                <h3>Quick Actions</h3>

            </div>

            <div class="quick-actions">

                <button>

                    <i class="fa-solid fa-user-plus"></i>

                    <span>Add Patient</span>

                </button>

                <button>

                    <i class="fa-solid fa-bed-pulse"></i>

                    <span>Incubators</span>

                </button>

                <button>

                    <i class="fa-solid fa-brain"></i>

                    <span>AI Analysis</span>

                </button>

                <button>

                    <i class="fa-solid fa-file-arrow-down"></i>

                    <span>Export Report</span>

                </button>

            </div>

        </div>

    </div>

</div>
<!-- ==========================================================
THIRD ROW
========================================================== -->

<div class="dashboard-grid third-grid">

    <!-- ================= SYSTEM STATUS ================= -->

    <div class="left-panel">

        <div class="panel">

            <div class="panel-header">

                <h3>System Status</h3>

                <span class="status stable">

                    ONLINE

                </span>

            </div>

            <div class="system-status-grid">

                <div class="status-box">

                    <i class="fa-solid fa-microchip"></i>

                    <h4>ESP32</h4>

                    <p id="espStatus">

                        Connected

                    </p>

                </div>

                <div class="status-box">

                    <i class="fa-solid fa-wifi"></i>

                    <h4>WiFi</h4>

                    <p id="wifiStatus">

                        Connected

                    </p>

                </div>

                <div class="status-box">

                    <i class="fa-solid fa-database"></i>

                    <h4>Database</h4>

                    <p id="databaseStatus">

                        Online

                    </p>

                </div>

                <div class="status-box">

                    <i class="fa-solid fa-brain"></i>

                    <h4>AI Engine</h4>

                    <p id="aiStatus">

                        Running

                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- ================= ALERTS ================= -->

    <div class="right-panel">

        <div class="panel">

            <div class="panel-header">

                <h3>Recent Alerts</h3>

            </div>

            <div class="alert-list">

                <div class="alert-item success">

                    <i class="fa-solid fa-circle-check"></i>

                    <div>

                        <strong>

                            System Ready

                        </strong>

                        <small>

                            All incubators connected successfully.

                        </small>

                    </div>

                </div>

                <div class="alert-item warning">

                    <i class="fa-solid fa-temperature-three-quarters"></i>

                    <div>

                        <strong>

                            Temperature Alert

                        </strong>

                        <small>

                            Incubator 02 temperature exceeded the threshold.

                        </small>

                    </div>

                </div>

                <div class="alert-item danger">

                    <i class="fa-solid fa-heart-circle-exclamation"></i>

                    <div>

                        <strong>

                            Heart Rate Alert

                        </strong>

                        <small>

                            Baby #NC002 requires immediate attention.

                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>