<?php

// Dashboard Cards
?>

<!-- ======================================================
KPI CARDS
====================================================== -->

<div class="kpi-grid">

    <!-- Patients -->

    <div class="kpi-card blue">

        <div class="kpi-icon">
            <i class="fa-solid fa-baby"></i>
        </div>

        <div class="kpi-content">

            <span>Total Patients</span>

            <h2 id="totalPatients">0</h2>

            <small>Registered newborns</small>

        </div>

    </div>

    <!-- Stable -->

    <div class="kpi-card green">

        <div class="kpi-icon">
            <i class="fa-solid fa-heart-circle-check"></i>
        </div>

        <div class="kpi-content">

            <span>Stable</span>

            <h2 id="stablePatients">0</h2>

            <small>Healthy babies</small>

        </div>

    </div>

    <!-- Warning -->

    <div class="kpi-card orange">

        <div class="kpi-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <div class="kpi-content">

            <span>Warning</span>

            <h2 id="warningPatients">0</h2>

            <small>Need attention</small>

        </div>

    </div>

    <!-- Critical -->

    <div class="kpi-card red">

        <div class="kpi-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

        <div class="kpi-content">

            <span>Critical</span>

            <h2 id="criticalPatients">0</h2>

            <small>Emergency cases</small>

        </div>

    </div>

    <!-- Incubators -->

    <div class="kpi-card purple">

        <div class="kpi-icon">
            <i class="fa-solid fa-bed-pulse"></i>
        </div>

        <div class="kpi-content">

            <span>Incubators</span>

            <h2 id="totalIncubators">0</h2>

            <small>Connected devices</small>

        </div>

    </div>

</div>

<!-- ======================================================
FIRST ROW
====================================================== -->

<div class="dashboard-body">

    <!-- LEFT COLUMN -->

    <div class="dashboard-left-column">

        <div class="dashboard-card">

            <div class="card-header">

                <h3>Vital Signs Trends</h3>

                <select>

                    <option>Today</option>
                    <option>Yesterday</option>
                    <option>Last 7 Days</option>

                </select>

            </div>

            <canvas id="vitalChart"></canvas>

        </div>

    </div>

    <!-- RIGHT COLUMN -->

    <div class="dashboard-right-column">

        <div class="dashboard-card">

            <div class="card-header">

                <h3>Live Monitor</h3>

                <span class="live-tag">

                    ● LIVE

                </span>

            </div>

            <img
                src="assets/images/incubator.jpg"
                class="live-image"
                alt="Incubator">

            <div class="live-grid">

                <div>

                    <small>Heart Rate</small>

                    <h2 id="heartRate">142</h2>

                    <span>bpm</span>

                </div>

                <div>

                    <small>SpO₂</small>

                    <h2 id="spo2">97%</h2>

                    <span>Normal</span>

                </div>

                <div>

                    <small>Temperature</small>

                    <h2 id="temperature">36.8°C</h2>

                    <span>Normal</span>

                </div>

                <div>

                    <small>Humidity</small>

                    <h2 id="humidity">58%</h2>

                    <span>Optimal</span>

                </div>

            </div>

        </div>

    </div>

</div>
<!-- ======================================================
SECOND ROW
====================================================== -->

<div class="dashboard-row">

    <!-- ================= RECENT PATIENTS ================= -->

    <div class="dashboard-card patients-section">

        <div class="card-header">

            <h3>Recent Patients</h3>

            <a href="index.php?page=patients">View All</a>

        </div>

        <table class="patients-table">

            <thead>

                <tr>

                    <th>Patient</th>
                    <th>Incubator</th>
                    <th>Heart</th>
                    <th>SpO₂</th>
                    <th>AI Risk</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $stmt = $conn->query("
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

            while($row = $stmt->fetch(PDO::FETCH_ASSOC)):

                $risk = rand(5,30);

            ?>

            <tr>

                <td>

                    <div class="patient-info">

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

                <td>142 bpm</td>

                <td>97%</td>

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

                    <button class="table-btn">

                        <i class="fa-solid fa-eye"></i>

                    </button>

                </td>

            </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

    <!-- ================= RIGHT COLUMN ================= -->

    <div class="right-column">

        <!-- AI SYSTEM -->

        <div class="dashboard-card">

            <div class="card-header">

                <h3>AI System</h3>

            </div>

            <div class="ai-box success">

                <h4>Low Risk</h4>

                <p>AI predicts stable neonatal condition.</p>

            </div>

            <div class="ai-box warning">

                <h4>Temperature Warning</h4>

                <p>Incubator 02 temperature slightly elevated.</p>

            </div>

            <div class="ai-box danger">

                <h4>Critical Alert</h4>

                <p>Heart rate exceeded safe threshold.</p>

            </div>

        </div>

        <!-- QUICK ACTIONS -->

        <div class="dashboard-card">

            <div class="card-header">

                <h3>Quick Actions</h3>

            </div>

            <div class="quick-actions">

                <button>

                    <i class="fa-solid fa-user-plus"></i>

                    Add Patient

                </button>

                <button>

                    <i class="fa-solid fa-bed-pulse"></i>

                    Incubators

                </button>

                <button>

                    <i class="fa-solid fa-brain"></i>

                    AI Analysis

                </button>

                <button>

                    <i class="fa-solid fa-file-lines"></i>

                    Reports

                </button>

            </div>

        </div>

    </div>

</div>