<?php
/**
 * pages/dashboard.php
 * Main dashboard view. Pull real data from includes/config.php /
 * your data layer in production — everything below is placeholder
 * data shaped the way the view expects it.
 */

$current_page  = 'dashboard';
$page_title    = 'Dashboard';
$page_subtitle = 'Real-time overview of all incubators and neonatal patients';

/* ---------------- Placeholder data (swap for DB queries) ---------------- */

$stats = [
    ['label' => 'Total Patients', 'value' => 24, 'icon' => 'users',      'tone' => 'brand',
        'meta' => '+12% vs last week', 'meta_tone' => 'positive'],
    ['label' => 'Stable',         'value' => 16, 'icon' => 'heart',      'tone' => 'success',
        'meta' => '66.7% of total'],
    ['label' => 'Warning',        'value' => 5,  'icon' => 'alert',      'tone' => 'warning',
        'meta' => '20.8% of total'],
    ['label' => 'Critical',       'value' => 3,  'icon' => 'pulse',      'tone' => 'critical',
        'meta' => '12.5% of total'],
    ['label' => 'Incubators',     'value' => 8,  'icon' => 'incubator',  'tone' => 'purple',
        'meta' => '6 Active'],
];

$patient_status_breakdown = [
    ['label' => 'Stable',   'count' => 16, 'pct' => 66.7, 'tone' => 'success'],
    ['label' => 'Warning',  'count' => 5,  'pct' => 20.8, 'tone' => 'warning'],
    ['label' => 'Critical', 'count' => 3,  'pct' => 12.5, 'tone' => 'critical'],
];

$recent_patients = [
    ['id' => 'NCP-001', 'name' => 'Mohamed Ali',   'gest_age' => '32 weeks', 'weight' => '2.80 kg',
        'incubator' => 'Incubator A', 'hr' => 142, 'spo2' => 96, 'risk' => 12, 'risk_label' => 'Low',   'status' => 'Stable'],
    ['id' => 'NCP-002', 'name' => 'Sara Ahmed',    'gest_age' => '30 weeks', 'weight' => '2.40 kg',
        'incubator' => 'Incubator B', 'hr' => 158, 'spo2' => 94, 'risk' => 28, 'risk_label' => 'Medium','status' => 'Warning'],
    ['id' => 'NCP-003', 'name' => 'Youssef Hassan','gest_age' => '34 weeks', 'weight' => '3.10 kg',
        'incubator' => 'Incubator A', 'hr' => 138, 'spo2' => 98, 'risk' => 8,  'risk_label' => 'Low',   'status' => 'Stable'],
    ['id' => 'NCP-004', 'name' => 'Lina Omar',     'gest_age' => '31 weeks', 'weight' => '2.60 kg',
        'incubator' => 'Incubator C', 'hr' => 165, 'spo2' => 92, 'risk' => 76, 'risk_label' => 'High',  'status' => 'Critical'],
    ['id' => 'NCP-005', 'name' => 'Adam Yassin',   'gest_age' => '33 weeks', 'weight' => '2.95 kg',
        'incubator' => 'Incubator D', 'hr' => 145, 'spo2' => 97, 'risk' => 15, 'risk_label' => 'Low',   'status' => 'Stable'],
];

$system_alerts = [
    ['tone' => 'critical', 'icon' => 'alert',  'title' => 'Critical Oxygen Level',
        'detail' => 'Sara Ahmed &middot; Incubator B &middot; SpO&sup2; dropped to 91%', 'time' => '2 min ago'],
    ['tone' => 'warning',  'icon' => 'alert',  'title' => 'Temperature Warning',
        'detail' => 'Lina Omar &middot; Incubator C &middot; Temp 37.5&deg;C', 'time' => '8 min ago'],
    ['tone' => 'info',     'icon' => 'info',   'title' => 'Maintenance Due',
        'detail' => 'Incubator D &middot; Routine maintenance', 'time' => '1 hour ago'],
];

$quick_actions = [
    ['label' => 'New Patient',     'icon' => 'user-plus'],
    ['label' => 'AI Analysis',     'icon' => 'sparkles'],
    ['label' => 'Generate Report', 'icon' => 'file'],
    ['label' => 'System Settings', 'icon' => 'settings'],
];

$live_monitor = [
    'incubator' => 'Incubator A',
    'baby'      => 'Mohamed Ali',
    'vitals' => [
        ['label' => 'Heart Rate',   'value' => '142', 'unit' => 'bpm', 'tone' => 'critical', 'status' => 'Normal'],
        ['label' => 'SpO₂',         'value' => '96',  'unit' => '%',   'tone' => 'brand',    'status' => 'Normal'],
        ['label' => 'Temperature',  'value' => '36.7','unit' => '°C',  'tone' => 'warning',  'status' => 'Normal'],
        ['label' => 'Respiration',  'value' => '42',  'unit' => 'rpm', 'tone' => 'brand',    'status' => 'Normal'],
    ],
];

function stat_icon_svg(string $name): string
{
    $icons = [
        'users'     => '<circle cx="9" cy="7" r="3"/><path d="M3.5 18c0-3 2.5-5 5.5-5s5.5 2 5.5 5"/><circle cx="16" cy="8" r="2.2"/><path d="M14 13.4c2.3.4 3.7 2 3.7 4.6"/>',
        'heart'     => '<path d="M12 20.5s-7-4.2-9.3-8.8C1 8.3 2.4 5 5.7 4.2c2.2-.5 4.1.5 5.3 2.2C12.2 4.7 14.1 3.7 16.3 4.2c3.3.8 4.7 4.1 3 7.5C17 16.3 12 20.5 12 20.5Z"/>',
        'alert'     => '<path d="M12 3.5 21.5 20h-19Z"/><path d="M12 9.5v4.2"/><circle cx="12" cy="16.8" r=".2" fill="currentColor"/>',
        'pulse'     => '<circle cx="12" cy="12" r="9"/><path d="M7 12h2l1.5-3.5L13 16l1.5-4H17"/>',
        'incubator' => '<rect x="3" y="7" width="18" height="12" rx="2.5"/><path d="M7.5 7V5.5A1.5 1.5 0 0 1 9 4h6a1.5 1.5 0 0 1 1.5 1.5V7"/><path d="M3 13h18"/>',
        'file'      => '<path d="M6 3h8l5 5v12a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"/><path d="M14 3v5h5"/>',
        'sparkles'  => '<path d="M12 3 13.6 8 19 9.6 13.6 11.2 12 16l-1.6-4.8L5 9.6 10.4 8Z"/>',
        'user-plus' => '<circle cx="9" cy="8" r="3.2"/><path d="M3 19c0-3.3 2.7-5.8 6-5.8s6 2.5 6 5.8"/><path d="M18 8v5M15.5 10.5h5"/>',
        'settings'  => '<circle cx="12" cy="12" r="3"/><path d="M12 3.5v2.6M12 17.9v2.6M20.5 12h-2.6M6.1 12H3.5M17.9 6.1l-1.9 1.9M7.9 16.1l-1.9 1.9M17.9 17.9l-1.9-1.9M7.9 7.9 6.1 6.1"/>',
        'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5.5"/><circle cx="12" cy="7.8" r=".2" fill="currentColor"/>',
        'eye'       => '<path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12Z"/><circle cx="12" cy="12" r="2.8"/>',
        'trend'     => '<path d="M3 15.5 9 9.5l4 4 8-8"/><path d="M15 5.5h6v6"/>',
        'more'      => '<circle cx="5" cy="12" r="1.4" fill="currentColor" stroke="none"/><circle cx="12" cy="12" r="1.4" fill="currentColor" stroke="none"/><circle cx="19" cy="12" r="1.4" fill="currentColor" stroke="none"/>',
    ];
    return $icons[$name] ?? '';
}

function icon(string $name, string $class = ''): void
{
    echo '<svg class="icon ' . htmlspecialchars($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
       . 'stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
       . stat_icon_svg($name) . '</svg>';
}
?>

<main class="dashboard">

    <!-- ============ Stat Cards ============ -->
    <section class="stats-grid" aria-label="Key metrics">
        <?php foreach ($stats as $stat): ?>
            <article class="stat-card">
                <div class="stat-card-top">
                    <span class="stat-card-icon tone-<?= $stat['tone'] ?>"><?php icon($stat['icon']) ?></span>
                    <span class="stat-card-label"><?= htmlspecialchars($stat['label']) ?></span>
                </div>
                <div class="stat-card-value"><?= htmlspecialchars((string) $stat['value']) ?></div>
                <div class="stat-card-meta <?= isset($stat['meta_tone']) ? 'is-' . $stat['meta_tone'] : '' ?>">
                    <?php if (($stat['meta_tone'] ?? '') === 'positive'): ?>
                        <svg class="icon icon-xs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
                    <?php endif; ?>
                    <?= htmlspecialchars($stat['meta']) ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <div class="dashboard-grid">

        <!-- ============ Main column ============ -->
        <div class="dashboard-main">

            <section class="charts-row">

                <article class="card chart-card">
                    <header class="card-header">
                        <div class="card-header-title">
                            <span class="card-header-icon tone-brand"><?php icon('trend') ?></span>
                            <h2>Vital Signs Trends</h2>
                        </div>
                        <div class="chart-legend" aria-hidden="true">
                            <span class="legend-item"><i style="background:var(--chart-heart-rate)"></i>Heart Rate</span>
                            <span class="legend-item"><i style="background:var(--chart-spo2)"></i>SpO&sup2;</span>
                            <span class="legend-item"><i style="background:var(--chart-temperature)"></i>Temperature</span>
                        </div>
                        <select class="card-header-select" aria-label="Time range">
                            <option>Last 2 Hours</option>
                            <option>Last 6 Hours</option>
                            <option>Last 24 Hours</option>
                        </select>
                    </header>
                    <div class="card-body chart-body">
                        <!-- Chart.js target — rendered by assets/js/dashboard.js -->
                        <canvas id="vitalSignsChart" height="260"
                                data-heart-rate="142,128,150,135,142,138,145,130,142,148,140"
                                data-spo2="95,96,97,95,96,96,95,96,97,96,96"
                                data-temperature="36.6,36.7,36.6,36.8,36.7,36.7,36.6,36.7,36.8,36.7,36.7"
                                data-labels="10:00,10:15,10:30,10:45,11:00,11:15,11:30,11:45,12:00"></canvas>
                    </div>
                </article>

                <article class="card status-card">
                    <header class="card-header">
                        <div class="card-header-title">
                            <span class="card-header-icon tone-purple"><?php icon('users') ?></span>
                            <h2>Patients by Status</h2>
                        </div>
                    </header>
                    <div class="card-body status-body">
                        <!-- ApexCharts donut target — rendered by assets/js/dashboard.js -->
                        <div id="patientStatusDonut" class="status-donut"
                             data-series="16,5,3" data-labels="Stable,Warning,Critical">
                            <div class="status-donut-center">
                                <span class="status-donut-value"><?= array_sum(array_column($patient_status_breakdown, 'count')) ?></span>
                                <span class="status-donut-label">Patients</span>
                            </div>
                        </div>
                        <ul class="status-legend">
                            <?php foreach ($patient_status_breakdown as $row): ?>
                                <li>
                                    <span class="status-legend-dot tone-<?= $row['tone'] ?>"></span>
                                    <span class="status-legend-label"><?= htmlspecialchars($row['label']) ?></span>
                                    <span class="status-legend-count"><?= $row['count'] ?> (<?= $row['pct'] ?>%)</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </article>

            </section>

            <!-- ============ Recent Patients ============ -->
            <section class="card patients-card">
                <header class="card-header">
                    <div class="card-header-title">
                        <span class="card-header-icon tone-brand"><?php icon('users') ?></span>
                        <h2>Recent Patients</h2>
                    </div>
                    <div class="patients-filter-group" role="tablist" aria-label="Filter patients by status">
                        <button class="filter-pill is-active" role="tab" aria-selected="true">All (24)</button>
                        <button class="filter-pill" role="tab" aria-selected="false">Stable (16)</button>
                        <button class="filter-pill" role="tab" aria-selected="false">Warning (5)</button>
                        <button class="filter-pill" role="tab" aria-selected="false">Critical (3)</button>
                    </div>
                    <button class="btn btn-primary btn-sm">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Add Patient
                    </button>
                </header>

                <div class="card-body table-body">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Gestational Age</th>
                                <th>Weight</th>
                                <th>Incubator</th>
                                <th>Vital Signs</th>
                                <th>AI Risk</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($recent_patients as $p): ?>
                            <tr>
                                <td>
                                    <div class="patient-cell">
                                        <span class="patient-avatar" aria-hidden="true"></span>
                                        <span>
                                            <span class="patient-name"><?= htmlspecialchars($p['name']) ?></span>
                                            <span class="patient-id">#<?= htmlspecialchars($p['id']) ?></span>
                                        </span>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($p['gest_age']) ?></td>
                                <td><?= htmlspecialchars($p['weight']) ?></td>
                                <td>
                                    <span class="incubator-chip">
                                        <span class="incubator-dot"></span><?= htmlspecialchars($p['incubator']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="vital-inline tone-critical">♥ <?= $p['hr'] ?></span>
                                    <span class="vital-inline tone-brand">◔ <?= $p['spo2'] ?>%</span>
                                </td>
                                <td>
                                    <span class="risk-badge tone-<?= strtolower($p['risk_label']) === 'high' ? 'critical' : (strtolower($p['risk_label']) === 'medium' ? 'warning' : 'success') ?>">
                                        <?= $p['risk'] ?>%
                                    </span>
                                    <span class="risk-label"><?= htmlspecialchars($p['risk_label']) ?></span>
                                </td>
                                <td>
                                    <span class="status-pill tone-<?= strtolower($p['status']) ?>">
                                        <span class="status-pill-dot"></span><?= htmlspecialchars($p['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <button class="icon-btn-sm" aria-label="View patient"><?php icon('eye') ?></button>
                                        <button class="icon-btn-sm" aria-label="View trend"><?php icon('trend') ?></button>
                                        <button class="icon-btn-sm" aria-label="More options"><?php icon('more') ?></button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <footer class="table-footer">
                    <span class="table-footer-info">Showing 1-5 of 24 patients</span>
                    <nav class="pagination" aria-label="Patients pagination">
                        <button class="page-btn" aria-label="Previous page">&lsaquo;</button>
                        <button class="page-btn is-active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <button class="page-btn">4</button>
                        <button class="page-btn">5</button>
                        <button class="page-btn" aria-label="Next page">&rsaquo;</button>
                    </nav>
                </footer>
            </section>

        </div>

        <!-- ============ Right column ============ -->
        <aside class="dashboard-side">

            <section class="card live-monitor-card">
                <header class="card-header">
                    <div class="card-header-title">
                        <span class="card-header-icon tone-brand"><?php icon('pulse') ?></span>
                        <h2>Live Monitor</h2>
                    </div>
                    <span class="live-badge"><span class="live-dot"></span>LIVE</span>
                </header>

                <div class="card-body">
                    <div class="live-monitor-media">
                        <span class="live-monitor-tag"><?php icon('incubator') ?> <?= htmlspecialchars($live_monitor['incubator']) ?></span>
                        <span class="live-monitor-caption">Baby: <?= htmlspecialchars($live_monitor['baby']) ?></span>
                    </div>

                    <div class="vitals-grid">
                        <?php foreach ($live_monitor['vitals'] as $v): ?>
                            <div class="vital-tile tone-<?= $v['tone'] ?>">
                                <span class="vital-tile-label"><?= htmlspecialchars($v['label']) ?></span>
                                <span class="vital-tile-value"><?= htmlspecialchars($v['value']) ?> <small><?= htmlspecialchars($v['unit']) ?></small></span>
                                <span class="vital-tile-status"><?= htmlspecialchars($v['status']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <a href="index.php?page=monitoring" class="btn btn-primary btn-block">
                        View Full Monitoring
                        <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </section>

            <section class="card system-alerts-card">
                <header class="card-header">
                    <div class="card-header-title">
                        <span class="card-header-icon tone-warning"><?php icon('alert') ?></span>
                        <h2>System Alerts</h2>
                    </div>
                    <a href="index.php?page=alerts" class="card-header-link">View All</a>
                </header>
                <div class="card-body alerts-list">
                    <?php foreach ($system_alerts as $a): ?>
                        <div class="alert-row tone-<?= $a['tone'] ?>">
                            <span class="alert-row-icon"><?php icon($a['icon']) ?></span>
                            <div class="alert-row-body">
                                <span class="alert-row-title"><?= htmlspecialchars($a['title']) ?></span>
                                <span class="alert-row-detail"><?= $a['detail'] ?></span>
                            </div>
                            <span class="alert-row-time"><?= htmlspecialchars($a['time']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="card quick-actions-card">
                <header class="card-header">
                    <div class="card-header-title">
                        <span class="card-header-icon tone-brand"><?php icon('sparkles') ?></span>
                        <h2>Quick Actions</h2>
                    </div>
                </header>
                <div class="card-body quick-actions-grid">
                    <?php foreach ($quick_actions as $qa): ?>
                        <button type="button" class="quick-action-btn">
                            <span class="quick-action-icon"><?php icon($qa['icon']) ?></span>
                            <span><?= htmlspecialchars($qa['label']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </section>

        </aside>

    </div>

</main>
