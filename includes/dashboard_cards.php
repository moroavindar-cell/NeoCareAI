<!-- ===========================
     DASHBOARD HEADER
=========================== -->

<div class="dashboard">

    <!-- KPI CARDS -->

    <div class="cards-grid">

        <!-- Patients -->

        <div class="card">

            <div class="card-icon blue">
                <i class="fa-solid fa-baby"></i>
            </div>

            <div class="card-content">

                <h4>Total Patients</h4>

                <h2 id="totalPatients">0</h2>

                <span>Registered babies</span>

            </div>

        </div>

        <!-- Stable -->

        <div class="card">

            <div class="card-icon green">
                <i class="fa-solid fa-heart-circle-check"></i>
            </div>

            <div class="card-content">

                <h4>Stable</h4>

                <h2 id="stablePatients">0</h2>

                <span>Healthy newborns</span>

            </div>

        </div>

        <!-- Warning -->

        <div class="card">

            <div class="card-icon orange">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div class="card-content">

                <h4>Warning</h4>

                <h2 id="warningPatients">0</h2>

                <span>Need attention</span>

            </div>

        </div>

        <!-- Critical -->

        <div class="card">

            <div class="card-icon red">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>

            <div class="card-content">

                <h4>Critical</h4>

                <h2 id="criticalPatients">0</h2>

                <span>Immediate care</span>

            </div>

        </div>

        <!-- Incubators -->

        <div class="card">

            <div class="card-icon purple">
                <i class="fa-solid fa-bed-pulse"></i>
            </div>

            <div class="card-content">

                <h4>Incubators</h4>

                <h2 id="totalIncubators">0</h2>

                <span>Connected devices</span>

            </div>

        </div>

    </div>

    <!-- CHARTS -->

    <div class="dashboard-row">

    <!-- Left -->

    <div class="chart-card">

        <div class="section-title">

            <h3>Vital Signs Trends</h3>

            <span>Last 2 Hours</span>

        </div>

        <canvas id="vitalChart"></canvas>

    </div>

    <!-- Right -->

    <div class="live-monitor">

        <div class="section-title">

            <h3>Live Monitor</h3>

            <span class="live">LIVE</span>

        </div>

        <img
            src="assets/images/incubator.jpg"
            class="live-image"
            alt="Incubator">

        <div class="monitor-grid">

            <div class="monitor-card">

                <small>Heart Rate</small>

                <h2>142</h2>

                <span>bpm</span>

            </div>

            <div class="monitor-card">

                <small>SpO₂</small>

                <h2>96%</h2>

                <span>Normal</span>

            </div>

            <div class="monitor-card">

                <small>Temperature</small>

                <h2>36.7°C</h2>

                <span>Normal</span>

            </div>

            <div class="monitor-card">

                <small>Respiration</small>

                <h2>42</h2>

                <span>bpm</span>

            </div>

        </div>

    </div>

</div>
        <!-- ===========================
         BOTTOM SECTION
    =========================== -->

    <div class="dashboard-bottom">

        <!-- ======================
             RECENT PATIENTS
        ======================= -->

        <div class="patients-card">

            <div class="section-title">

                <h3>Recent Patients</h3>

                <a href="index.php?page=patients">View All</a>

            </div>

            <table class="patients-table">

                <thead>

                    <tr>

                        <th>Patient</th>

                        <th>Incubator</th>

                        <th>Status</th>

                        <th>Weight</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $stmt = $conn->query("
                    SELECT
                    p.id,
                    p.first_name,
                    p.last_name,
                    p.weight,
                    p.status,
                    i.incubator_name
                    FROM patients p
                    LEFT JOIN incubators i
                    ON p.incubator_id=i.id
                    ORDER BY p.id DESC
                    LIMIT 5
                    ");

                    while($row=$stmt->fetch(PDO::FETCH_ASSOC)):

                    $risk = rand(5,90);

                    ?>

                <tr>

                    <td>

                    <div class="patient-cell">

                    <div class="patient-photo">

                    <?= strtoupper(substr($row['first_name'],0,1)); ?>

                    </div>

                <div>

                <h4><?= htmlspecialchars($row['first_name']." ".$row['last_name']) ?></h4>

                <small>#NCP-<?= sprintf("%03d",$row['id']) ?></small>

                </div>

                </div>

                </td>

                <td>

                <span class="incubator-tag">

                <?= htmlspecialchars($row['incubator_name']) ?>

                </span>

                </td>

                <td>

                <div class="vital">

                ❤️ 142

                </div>

                </td>

                <td>

                <div class="vital">

                🩸 96%

                </div>

                </td>

                <td>

                <div class="risk">

                <div class="risk-circle">

                <?= $risk ?>%

                </div>

                </div>

                </td>

                <td>

                <span class="status-badge <?= strtolower($row['status']) ?>">

                <?= htmlspecialchars($row['status']) ?>

                </span>

                </td>

                <td>

                <div class="actions">

                <i class="fa-solid fa-eye"></i>

                <i class="fa-solid fa-chart-line"></i>

                <i class="fa-solid fa-ellipsis"></i>

                </div>

                </td>

                </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

        <!-- ======================
             RIGHT PANEL
        ======================= -->

        <div class="right-panel">

            <!-- Alerts -->

            <div class="alerts-card">

                <div class="section-title">

                    <h3>System Alerts</h3>

                </div>

                <div class="alert warning">

                    <i class="fa-solid fa-triangle-exclamation"></i>

                    <div>

                        <strong>Temperature Alert</strong>

                        <p>Incubator B exceeds threshold.</p>

                    </div>

                </div>

                <div class="alert danger">

                    <i class="fa-solid fa-heart-pulse"></i>

                    <div>

                        <strong>Critical Patient</strong>

                        <p>Immediate medical attention required.</p>

                    </div>

                </div>

                <div class="alert success">

                    <i class="fa-solid fa-circle-check"></i>

                    <div>

                        <strong>System Status</strong>

                        <p>All sensors connected successfully.</p>

                    </div>

                </div>

            </div>

            <!-- Quick Actions -->

            <div class="quick-actions">

                <div class="section-title">

                    <h3>Quick Actions</h3>

                </div>

                <button class="action-btn blue">

                    <i class="fa-solid fa-plus"></i>

                    Add Patient

                </button>

                <button class="action-btn green">

                    <i class="fa-solid fa-file-pdf"></i>

                    Generate Report

                </button>

                <button class="action-btn orange">

                    <i class="fa-solid fa-brain"></i>

                    AI Analysis

                </button>

            </div>

        </div>

    </div>

</div>