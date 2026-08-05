<?php
$current = $_GET['page'] ?? 'dashboard';
?>

<aside class="sidebar">

    <!-- Logo -->
    <div class="logo">

        <div class="logo-icon">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>

        <div class="logo-text">
            <h2>NeoCare AI</h2>
            <p>Smart Incubator System</p>
        </div>

    </div>

    <!-- Main Menu -->
    <div class="menu-title">
        MAIN MENU
    </div>

    <ul class="menu">

        <li class="<?= ($current == 'dashboard') ? 'active' : '' ?>">
            <a href="index.php?page=dashboard">
                <i class="fa-solid fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="<?= ($current == 'patients') ? 'active' : '' ?>">
            <a href="index.php?page=patients">
                <i class="fa-solid fa-baby"></i>
                <span>Patients</span>
            </a>
        </li>

        <li class="<?= ($current == 'monitoring') ? 'active' : '' ?>">
            <a href="index.php?page=monitoring">
                <i class="fa-solid fa-heart-pulse"></i>
                <span>Monitoring</span>
            </a>
        </li>

        <li class="<?= ($current == 'incubators') ? 'active' : '' ?>">
            <a href="index.php?page=incubators">
                <i class="fa-solid fa-bed-pulse"></i>
                <span>Incubators</span>
            </a>
        </li>

    </ul>

    <!-- Management -->

    <div class="menu-title">
        MANAGEMENT
    </div>

    <ul class="menu">

        <li class="<?= ($current == 'ai') ? 'active' : '' ?>">
            <a href="index.php?page=ai">
                <i class="fa-solid fa-brain"></i>
                <span>AI Analysis</span>
            </a>
        </li>

        <li class="<?= ($current == 'alerts') ? 'active' : '' ?>">
            <a href="index.php?page=alerts">
                <i class="fa-solid fa-bell"></i>
                <span>Alerts</span>
            </a>
        </li>

        <li class="<?= ($current == 'reports') ? 'active' : '' ?>">
            <a href="index.php?page=reports">
                <i class="fa-solid fa-chart-column"></i>
                <span>Reports</span>
            </a>
        </li>

        <li class="<?= ($current == 'history') ? 'active' : '' ?>">
            <a href="index.php?page=history">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>History</span>
            </a>
        </li>

        <li class="<?= ($current == 'users') ? 'active' : '' ?>">
            <a href="index.php?page=users">
                <i class="fa-solid fa-user-doctor"></i>
                <span>Users</span>
            </a>
        </li>

        <li class="<?= ($current == 'settings') ? 'active' : '' ?>">
            <a href="index.php?page=settings">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>
        </li>

    </ul>

    <!-- Logout -->

    <div class="sidebar-footer">

        <a href="logout.php" class="logout-btn">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </a>

    </div>

</aside>