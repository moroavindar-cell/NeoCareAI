<?php
/**
 * includes/sidebar.php
 * Left navigation sidebar.
 *
 * Expects (optional):
 *   $current_page   string  slug of the active page, e.g. 'dashboard'
 *   $alerts_count    int    unread alerts badge count
 */

if (!isset($current_page)) {
    $current_page = 'dashboard';
}
if (!isset($alerts_count)) {
    $alerts_count = 2;
}

// Modular nav config — add/remove items here, markup stays untouched.
$nav_items = [
    ['slug' => 'dashboard',   'label' => 'Dashboard',   'href' => 'index.php?page=dashboard',   'icon' => 'home'],
    ['slug' => 'patients',    'label' => 'Patients',    'href' => 'index.php?page=patients',    'icon' => 'users'],
    ['slug' => 'monitoring',  'label' => 'Monitoring',  'href' => 'index.php?page=monitoring',  'icon' => 'activity'],
    ['slug' => 'incubators',  'label' => 'Incubators',  'href' => 'index.php?page=incubators',  'icon' => 'incubator'],
    ['slug' => 'ai-analysis', 'label' => 'AI Analysis', 'href' => 'index.php?page=ai-analysis', 'icon' => 'sparkles', 'badge' => 'AI', 'badge_type' => 'brand'],
    ['slug' => 'alerts',      'label' => 'Alerts',      'href' => 'index.php?page=alerts',      'icon' => 'bell',     'badge' => $alerts_count, 'badge_type' => 'critical'],
    ['slug' => 'reports',     'label' => 'Reports',     'href' => 'index.php?page=reports',     'icon' => 'file'],
    ['slug' => 'history',     'label' => 'History',     'href' => 'index.php?page=history',     'icon' => 'clock'],
];

$bottom_nav_items = [
    ['slug' => 'settings', 'label' => 'Settings', 'href' => 'index.php?page=settings', 'icon' => 'settings'],
    ['slug' => 'users',    'label' => 'Users',    'href' => 'index.php?page=users',    'icon' => 'user-group'],
];

/**
 * Tiny inline icon set (stroke-based, 20x20) so the sidebar has zero
 * external icon-font dependency. Extend this map as needed.
 */
function neocare_icon(string $name): string
{
    $icons = [
        'home'        => '<path d="M3 10.5 10 4l7 6.5"/><path d="M5 9v7a1 1 0 0 0 1 1h3v-4h2v4h3a1 1 0 0 0 1-1V9"/>',
        'users'       => '<circle cx="8" cy="7.5" r="2.5"/><path d="M2.5 17c0-2.8 2.5-4.5 5.5-4.5s5.5 1.7 5.5 4.5"/><circle cx="15" cy="8" r="2"/><path d="M13.2 12.7c2.3.3 3.8 1.9 3.8 4.3"/>',
        'activity'    => '<path d="M2 10.5h3l2-5 3 9 2-6 1.5 2h4.5"/>',
        'incubator'   => '<rect x="2.5" y="5" width="15" height="10" rx="2"/><path d="M6 5V3.5A1.5 1.5 0 0 1 7.5 2h5A1.5 1.5 0 0 1 14 3.5V5"/><path d="M2.5 10h15"/>',
        'sparkles'    => '<path d="M10 2.5 11.3 7 15.5 8.3 11.3 9.6 10 14l-1.3-4.4L4.5 8.3 8.7 7z"/><path d="M15.5 13 16 15l2 .5L16 16l-.5 2-.5-2-2-.5 2-.5z"/>',
        'bell'        => '<path d="M5 8a5 5 0 0 1 10 0c0 3.5 1.2 4.5 1.2 4.5H3.8S5 11.5 5 8Z"/><path d="M8.2 15a1.8 1.8 0 0 0 3.6 0"/>',
        'file'        => '<path d="M5 2.5h6.5L16 7v10.5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-14a1 1 0 0 1 1-1Z"/><path d="M11.5 2.5V7H16"/><path d="M7 11h6M7 14h6"/>',
        'clock'       => '<circle cx="10" cy="10" r="7.5"/><path d="M10 5.5V10l3 2"/>',
        'settings'    => '<circle cx="10" cy="10" r="2.5"/><path d="M10 2.8v2.1M10 15.1v2.1M17.2 10h-2.1M4.9 10H2.8M15.1 4.9l-1.5 1.5M6.4 13.6l-1.5 1.5M15.1 15.1l-1.5-1.5M6.4 6.4 4.9 4.9"/>',
        'user-group'  => '<circle cx="7" cy="6.5" r="2.7"/><circle cx="14" cy="7.5" r="2.2"/><path d="M2.3 17c0-3 2.1-5 4.7-5s4.7 2 4.7 5"/><path d="M12 12.4c2 .2 3.7 1.8 3.7 4.6"/>',
    ];
    return $icons[$name] ?? '';
}

function neocare_render_nav_item(array $item, string $current_page): void
{
    $is_active = $item['slug'] === $current_page;
    $classes = 'sidebar-nav-link' . ($is_active ? ' is-active' : '');
    ?>
    <li class="sidebar-nav-item">
        <a href="<?= htmlspecialchars($item['href']) ?>" class="<?= $classes ?>">
            <span class="sidebar-nav-icon" aria-hidden="true">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"
                     stroke-linecap="round" stroke-linejoin="round">
                    <?= neocare_icon($item['icon']) ?>
                </svg>
            </span>
            <span class="sidebar-nav-label"><?= htmlspecialchars($item['label']) ?></span>
            <?php if (!empty($item['badge'])): ?>
                <span class="sidebar-nav-badge badge-<?= htmlspecialchars($item['badge_type'] ?? 'brand') ?>">
                    <?= htmlspecialchars((string) $item['badge']) ?>
                </span>
            <?php endif; ?>
        </a>
    </li>
    <?php
}
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <span class="sidebar-brand-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 21s-7.5-4.6-10.2-9.6C.2 8 1.6 4.5 5 3.6c2.4-.6 4.6.5 6 2.4 1.4-1.9 3.6-3 6-2.4 3.4.9 4.8 4.4 3.2 7.8C19.5 16.4 12 21 12 21Z"/>
                <path d="M4 11h3l1.5-3L11 14l1.5-4 1 1H19"/>
            </svg>
        </span>
        <span class="sidebar-brand-text">
            <span class="sidebar-brand-title">NeoCare <strong>AI</strong></span>
            <span class="sidebar-brand-subtitle">Smart Incubator System</span>
        </span>
    </div>

    <nav class="sidebar-nav" aria-label="Primary">
        <ul class="sidebar-nav-list">
            <?php foreach ($nav_items as $item) neocare_render_nav_item($item, $current_page); ?>
        </ul>

        <ul class="sidebar-nav-list sidebar-nav-list--bottom">
            <?php foreach ($bottom_nav_items as $item) neocare_render_nav_item($item, $current_page); ?>
        </ul>
    </nav>

    <div class="sidebar-promo">
        <div class="sidebar-promo-image" role="img" aria-label="Incubator with AI monitoring overlay"></div>
        <div class="sidebar-promo-body">
            <h4 class="sidebar-promo-title">AI-Powered<br>Neonatal Care</h4>
            <p class="sidebar-promo-text">Saving lives with Intelligent Technology</p>
        </div>
    </div>

    <div class="sidebar-footer">
        <span class="sidebar-version">v1.0.0</span>
        <span class="sidebar-status"><span class="status-dot"></span> System Online</span>
    </div>

</aside>
