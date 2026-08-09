<?php
$page_title = "Dashboard";

include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/navbar.php";
?>

<div class="dashboard-content">

    <!-- ================= Dashboard Header ================= -->

    <div class="section-header">

        <div>

            <h2 class="section-title">
                Neonatal Intensive Care Dashboard
            </h2>

            <p class="section-subtitle">
                Monitor incubators, patients and AI predictions in real time.
            </p>

        </div>

        <button class="btn btn-primary">

            <i class="fa-solid fa-plus"></i>

            New Patient

        </button>

    </div>

    <!-- ================= Statistics ================= -->

    <div class="stats-grid">

        <!-- Card 1 -->

        <div class="stat-card">

            <div class="stat-info">

                <span class="stat-label">
                    Active Patients
                </span>

                <h2 class="stat-value">
                    42
                </h2>

                <span class="stat-change up">

                    <i class="fa-solid fa-arrow-trend-up"></i>

                    +8% this week

                </span>

            </div>

            <div class="stat-icon icon-blue">

                <i class="fa-solid fa-baby"></i>

            </div>

        </div>

        <!-- Card 2 -->

        <div class="stat-card">

            <div class="stat-info">

                <span class="stat-label">
                    Connected Incubators
                </span>

                <h2 class="stat-value">
                    18
                </h2>

                <span class="stat-change up">

                    <i class="fa-solid fa-check"></i>

                    All Online

                </span>

            </div>

            <div class="stat-icon icon-green">

                <i class="fa-solid fa-bed-pulse"></i>

            </div>

        </div>

        <!-- Card 3 -->

        <div class="stat-card">

            <div class="stat-info">

                <span class="stat-label">
                    AI Alerts
                </span>

                <h2 class="stat-value">
                    6
                </h2>

                <span class="stat-change down">

                    <i class="fa-solid fa-triangle-exclamation"></i>

                    Requires Review

                </span>

            </div>

            <div class="stat-icon icon-red">

                <i class="fa-solid fa-bell"></i>

            </div>

        </div>

        <!-- Card 4 -->

        <div class="stat-card">

            <div class="stat-info">

                <span class="stat-label">
                    System Health
                </span>

                <h2 class="stat-value">
                    99%
                </h2>

                <span class="stat-change up">

                    <i class="fa-solid fa-heart-pulse"></i>

                    Excellent

                </span>

            </div>

            <div class="stat-icon icon-orange">

                <i class="fa-solid fa-shield-heart"></i>

            </div>

        </div>

    </div>

    <!-- ================= Main Grid ================= -->

    <div class="dashboard-grid mt-30">

        <!-- ======================================
             LEFT SIDE
        ======================================= -->

        <div class="dashboard-left">

            <!-- Heart Rate Chart -->

            <div class="chart-card">

                <div class="chart-header">

                    <div>

                        <h3 class="chart-title">
                            Baby Vital Signs
                        </h3>

                        <small>
                            Heart Rate • Temperature • Oxygen
                        </small>

                    </div>

                    <div class="chart-actions">

                        <button class="chart-btn active">

                            Today

                        </button>

                        <button class="chart-btn">

                            Week

                        </button>

                        <button class="chart-btn">

                            Month

                        </button>

                    </div>

                </div>

                <div class="chart-container">

                    <canvas id="vitalChart"></canvas>

                </div>

            </div>

            <!-- Mini Cards -->

            <div class="metrics-grid">

                <!-- Heart -->

                <div class="metric-card">

                    <div class="metric-header">

                        <span class="metric-title">

                            Heart Rate

                        </span>

                        <div class="metric-icon icon-red">

                            <i class="fa-solid fa-heart"></i>

                        </div>

                    </div>

                    <div class="metric-value">

                        128

                        <span class="metric-unit">

                            BPM

                        </span>

                    </div>

                    <div class="metric-progress">

                        <div class="progress-bar">

                            <div class="progress-fill progress-red"
                                 style="width:78%;">

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Temperature -->

                <div class="metric-card">

                    <div class="metric-header">

                        <span class="metric-title">

                            Temperature

                        </span>

                        <div class="metric-icon icon-orange">

                            <i class="fa-solid fa-temperature-three-quarters"></i>

                        </div>

                    </div>

                    <div class="metric-value">

                        36.9°

                        <span class="metric-unit">

                            C

                        </span>

                    </div>

                    <div class="metric-progress">

                        <div class="progress-bar">

                            <div class="progress-fill progress-orange"
                                 style="width:65%;">

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- ======================================
             RIGHT SIDE
        ======================================= -->

        <div class="dashboard-right">

            <!-- AI Card -->

            <div class="ai-card">

                <h3>

                    AI Prediction

                </h3>

                <p>

                    Overall neonatal health score

                </p>

                <div class="ai-score">

                    96%

                </div>

                <button class="ai-btn">

                    View Analysis

                </button>

            </div>

            <!-- Live Monitor -->

            <div class="monitor-card">

                <div class="monitor-header">

                    <h3 class="monitor-title">

                        Live Incubator

                    </h3>

                    <span class="monitor-status">

                        Online

                    </span>

                </div>

                <div class="monitor-image">

                    <img src="../assets/images/incubator.jpg"
                         alt="Incubator">

                </div>

                <div class="vital-list">

                    <div class="vital-item">

                        <div class="vital-left">

                            <div class="vital-icon icon-blue">

                                <i class="fa-solid fa-wind"></i>

                            </div>

                            <span class="vital-name">

                                Humidity

                            </span>

                        </div>

                        <strong>

                            58%

                        </strong>

                    </div>

                    <div class="vital-item">

                        <div class="vital-left">

                            <div class="vital-icon icon-green">

                                <i class="fa-solid fa-lungs"></i>

                            </div>

                            <span class="vital-name">

                                Oxygen

                            </span>

                        </div>

                        <strong>

                            98%

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>
                <!-- ================= Recent Patients ================= -->

            <div class="patients-card">

                <div class="patients-header">

                    <h3 class="patients-title">
                        Recent Patients
                    </h3>

                    <a href="patients.php" class="view-all">
                        View All
                    </a>

                </div>

                <table class="patients-table">

                    <thead>

                        <tr>
                            <th>Patient</th>
                            <th>Incubator</th>
                            <th>Heart Rate</th>
                            <th>Temperature</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>

                                <div class="patient-info">

                                    <img src="https://i.pravatar.cc/60?img=12"
                                         class="patient-avatar"
                                         alt="Patient">

                                    <div>

                                        <div class="patient-name">
                                            Emma Wilson
                                        </div>

                                        <div class="patient-id">
                                            NICU-1001
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>INC-01</td>

                            <td>132 BPM</td>

                            <td>36.8°C</td>

                            <td>

                                <span class="status-badge status-normal">

                                    Stable

                                </span>

                            </td>

                        </tr>

                        <tr>

                            <td>

                                <div class="patient-info">

                                    <img src="https://i.pravatar.cc/60?img=22"
                                         class="patient-avatar"
                                         alt="Patient">

                                    <div>

                                        <div class="patient-name">
                                            Noah Brown
                                        </div>

                                        <div class="patient-id">
                                            NICU-1002
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>INC-04</td>

                            <td>145 BPM</td>

                            <td>37.1°C</td>

                            <td>

                                <span class="status-badge status-warning">

                                    Observation

                                </span>

                            </td>

                        </tr>

                        <tr>

                            <td>

                                <div class="patient-info">

                                    <img src="https://i.pravatar.cc/60?img=33"
                                         class="patient-avatar"
                                         alt="Patient">

                                    <div>

                                        <div class="patient-name">
                                            Sophia Davis
                                        </div>

                                        <div class="patient-id">
                                            NICU-1003
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>INC-07</td>

                            <td>118 BPM</td>

                            <td>36.6°C</td>

                            <td>

                                <span class="status-badge status-critical">

                                    Critical

                                </span>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- ======================================
             RIGHT COLUMN
        ======================================= -->

        <div class="dashboard-right">

            <!-- AI Alerts -->

            <div class="alert-card">

                <div class="patients-header">

                    <h3 class="patients-title">
                        AI Alerts
                    </h3>

                </div>

                <div class="alert-list">

                    <div class="alert-item">

                        <div class="alert-icon alert-danger">

                            <i class="fa-solid fa-heart-pulse"></i>

                        </div>

                        <div class="alert-content">

                            <h4>High Heart Rate</h4>

                            <p>
                                Emma Wilson exceeded the safe threshold.
                            </p>

                        </div>

                    </div>

                    <div class="alert-item">

                        <div class="alert-icon alert-warning">

                            <i class="fa-solid fa-temperature-half"></i>

                        </div>

                        <div class="alert-content">

                            <h4>Temperature Alert</h4>

                            <p>
                                Incubator INC-04 needs adjustment.
                            </p>

                        </div>

                    </div>

                    <div class="alert-item">

                        <div class="alert-icon alert-success">

                            <i class="fa-solid fa-check"></i>

                        </div>

                        <div class="alert-content">

                            <h4>AI Recommendation</h4>

                            <p>
                                Oxygen level is back to normal.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Quick Actions -->

            <div class="dashboard-card">

                <div class="dashboard-card-header">

                    <h3 class="dashboard-card-title">
                        Quick Actions
                    </h3>

                </div>

                <div class="quick-actions">

                    <div class="quick-card">

                        <i class="fa-solid fa-user-plus"></i>

                        <h4>New Patient</h4>

                        <p>Add patient record</p>

                    </div>

                    <div class="quick-card">

                        <i class="fa-solid fa-bed-pulse"></i>

                        <h4>Incubators</h4>

                        <p>Manage devices</p>

                    </div>

                    <div class="quick-card">

                        <i class="fa-solid fa-chart-line"></i>

                        <h4>Reports</h4>

                        <p>View analytics</p>

                    </div>

                    <div class="quick-card">

                        <i class="fa-solid fa-brain"></i>

                        <h4>AI Scan</h4>

                        <p>Run prediction</p>

                    </div>

                </div>

            </div>

        </div>

    </div>
        <!-- ================= Activity Timeline ================= -->

    <div class="dashboard-grid mt-30">

        <div class="dashboard-left">

            <div class="dashboard-card">

                <div class="dashboard-card-header">

                    <h3 class="dashboard-card-title">
                        Recent Activity
                    </h3>

                </div>

                <div class="timeline">

                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <div class="timeline-content">

                            <h4>Emma Wilson admitted</h4>

                            <span>5 minutes ago</span>

                        </div>

                    </div>

                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <div class="timeline-content">

                            <h4>AI detected abnormal heart rate</h4>

                            <span>18 minutes ago</span>

                        </div>

                    </div>

                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <div class="timeline-content">

                            <h4>Incubator INC-04 adjusted</h4>

                            <span>42 minutes ago</span>

                        </div>

                    </div>

                    <div class="timeline-item">

                        <div class="timeline-dot"></div>

                        <div class="timeline-content">

                            <h4>Daily report generated</h4>

                            <span>1 hour ago</span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Right Side -->

        <div class="dashboard-right">

            <div class="dashboard-card">

                <div class="dashboard-card-header">

                    <h3 class="dashboard-card-title">

                        System Summary

                    </h3>

                </div>

                <div class="vital-list">

                    <div class="vital-item">

                        <span>Online Incubators</span>

                        <strong>18 / 18</strong>

                    </div>

                    <div class="vital-item">

                        <span>AI Accuracy</span>

                        <strong>98.6%</strong>

                    </div>

                    <div class="vital-item">

                        <span>Critical Alerts</span>

                        <strong style="color:var(--danger);">

                            2

                        </strong>

                    </div>

                    <div class="vital-item">

                        <span>Normal Patients</span>

                        <strong style="color:var(--success);">

                            40

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Floating Button -->

<div class="floating-button">

    <i class="fa-solid fa-plus"></i>

</div>

<?php include "../includes/footer.php"; ?>