<?php
$current = $_GET['page'] ?? 'dashboard';
?>

<aside class="sidebar">

    <!-- ==========================================
         LOGO
    =========================================== -->

    <div class="logo">

        <div class="logo-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

        <div class="logo-text">
            <h2>NeoCare AI</h2>
            <p>Smart Incubator System</p>
        </div>

    </div>

    <!-- ==========================================
         MAIN MENU
    =========================================== -->

    <span class="menu-title">Main Menu</span>

    <ul class="menu">

        <li class="<?= $current == 'dashboard' ? 'active' : '' ?>">
            <a href="index.php?page=dashboard">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="<?= $current == 'patients' ? 'active' : '' ?>">
            <a href="index.php?page=patients">
                <i class="fa-solid fa-baby"></i>
                <span>Patients</span>
            </a>
        </li>

        <li class="<?= $current == 'monitoring' ? 'active' : '' ?>">
            <a href="index.php?page=monitoring">
                <i class="fa-solid fa-heart-pulse"></i>
                <span>Monitoring</span>
            </a>
        </li>

        <li class="<?= $current == 'incubators' ? 'active' : '' ?>">
            <a href="index.php?page=incubators">
                <i class="fa-solid fa-bed-pulse"></i>
                <span>Incubators</span>
            </a>
        </li>

    </ul>

    <!-- ==========================================
         AI & REPORTS
    =========================================== -->

    <span class="menu-title">AI & Reports</span>

    <ul class="menu">

        <li class="<?= $current == 'ai' ? 'active' : '' ?>">
            <a href="index.php?page=ai">

                <i class="fa-solid fa-brain"></i>

                <span>AI Analysis</span>

                <span class="menu-badge">

                    AI

                </span>

            </a>
        </li>

        <li class="<?= $current == 'alerts' ? 'active' : '' ?>">
            <a href="index.php?page=alerts">

                <i class="fa-solid fa-bell"></i>

                <span>Alerts</span>

                <span class="alert-count">

                    2

                </span>

            </a>
        </li>

        <li class="<?= $current == 'reports' ? 'active' : '' ?>">
            <a href="index.php?page=reports">

                <i class="fa-solid fa-file-chart-column"></i>

                <span>Reports</span>

            </a>
        </li>

        <li class="<?= $current == 'history' ? 'active' : '' ?>">
            <a href="index.php?page=history">

                <i class="fa-solid fa-clock-rotate-left"></i>

                <span>History</span>

            </a>
        </li>

    </ul>

    <!-- ==========================================
         SYSTEM
    =========================================== -->

    <span class="menu-title">System</span>

    <ul class="menu">

        <li class="<?= $current == 'users' ? 'active' : '' ?>">
            <a href="index.php?page=users">

                <i class="fa-solid fa-users"></i>

                <span>Users</span>

            </a>
        </li>

        <li class="<?= $current == 'settings' ? 'active' : '' ?>">
            <a href="index.php?page=settings">

                <i class="fa-solid fa-gear"></i>

                <span>Settings</span>

            </a>
        </li>

        <li>
            <a href="logout.php">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Logout</span>

            </a>
        </li>

    </ul>

    <!-- ==========================================
         SYSTEM STATUS
    =========================================== -->

    <div class="system-box">

        <h4>

            AI Monitoring

        </h4>

        <p>

            Real-time neonatal monitoring powered by
            ESP32 sensors, AI prediction and smart alerts.

        </p>

        <div class="online">

            <span></span>

            <strong>System Online</strong>

        </div>

    </div>

</aside><?php
$current = $_GET['page'] ?? 'dashboard';
?>

<aside class="sidebar">

    <!-- ==========================================
         LOGO
    =========================================== -->

    <div class="logo">

        <div class="logo-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

        <div class="logo-text">
            <h2>NeoCare AI</h2>
            <p>Smart Incubator System</p>
        </div>

    </div>

    <!-- ==========================================
         MAIN MENU
    =========================================== -->

    <span class="menu-title">Main Menu</span>

    <ul class="menu">

        <li class="<?= $current == 'dashboard' ? 'active' : '' ?>">
            <a href="index.php?page=dashboard">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="<?= $current == 'patients' ? 'active' : '' ?>">
            <a href="index.php?page=patients">
                <i class="fa-solid fa-baby"></i>
                <span>Patients</span>
            </a>
        </li>

        <li class="<?= $current == 'monitoring' ? 'active' : '' ?>">
            <a href="index.php?page=monitoring">
                <i class="fa-solid fa-heart-pulse"></i>
                <span>Monitoring</span>
            </a>
        </li>

        <li class="<?= $current == 'incubators' ? 'active' : '' ?>">
            <a href="index.php?page=incubators">
                <i class="fa-solid fa-bed-pulse"></i>
                <span>Incubators</span>
            </a>
        </li>

    </ul>

    <!-- ==========================================
         AI & REPORTS
    =========================================== -->

    <span class="menu-title">AI & Reports</span>

    <ul class="menu">

        <li class="<?= $current == 'ai' ? 'active' : '' ?>">
            <a href="index.php?page=ai">

                <i class="fa-solid fa-brain"></i>

                <span>AI Analysis</span>

                <span class="menu-badge">

                    AI

                </span>

            </a>
        </li>

        <li class="<?= $current == 'alerts' ? 'active' : '' ?>">
            <a href="index.php?page=alerts">

                <i class="fa-solid fa-bell"></i>

                <span>Alerts</span>

                <span class="alert-count">

                    2

                </span>

            </a>
        </li>

        <li class="<?= $current == 'reports' ? 'active' : '' ?>">
            <a href="index.php?page=reports">

                <i class="fa-solid fa-file-chart-column"></i>

                <span>Reports</span>

            </a>
        </li>

        <li class="<?= $current == 'history' ? 'active' : '' ?>">
            <a href="index.php?page=history">

                <i class="fa-solid fa-clock-rotate-left"></i>

                <span>History</span>

            </a>
        </li>

    </ul>

    <!-- ==========================================
         SYSTEM
    =========================================== -->

    <span class="menu-title">System</span>

    <ul class="menu">

        <li class="<?= $current == 'users' ? 'active' : '' ?>">
            <a href="index.php?page=users">

                <i class="fa-solid fa-users"></i>

                <span>Users</span>

            </a>
        </li>

        <li class="<?= $current == 'settings' ? 'active' : '' ?>">
            <a href="index.php?page=settings">

                <i class="fa-solid fa-gear"></i>

                <span>Settings</span>

            </a>
        </li>

        <li>
            <a href="logout.php">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Logout</span>

            </a>
        </li>

    </ul>

    <!-- ==========================================
         SYSTEM STATUS
    =========================================== -->

    <div class="system-box">

        <h4>

            AI Monitoring

        </h4>

        <p>

            Real-time neonatal monitoring powered by
            ESP32 sensors, AI prediction and smart alerts.

        </p>

        <div class="online">

            <span></span>

            <strong>System Online</strong>

        </div>

    </div>

</aside>