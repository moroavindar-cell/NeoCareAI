<?php
/**
 * includes/navbar.php
 * Top bar: page heading + breadcrumb, global search, notification
 * icons and the signed-in clinician's profile.
 *
 * Expects (optional):
 *   $page_title       string
 *   $page_subtitle    string
 *   $unread_alerts    int
 *   $unread_messages  int
 *   $current_user     array  ['name' => .., 'role' => .., 'avatar' => .., 'online' => bool]
 */

$page_title      = $page_title      ?? 'Dashboard';
$page_subtitle   = $page_subtitle   ?? 'Real-time overview of all incubators and neonatal patients';
$unread_alerts   = $unread_alerts   ?? 2;
$unread_messages = $unread_messages ?? 0;
$current_user    = $current_user ?? [
    'name'   => 'Dr. Ahmed Benali',
    'role'   => 'Neonatal Specialist',
    'avatar' => 'assets/images/avatar-placeholder.jpg',
    'online' => true,
];
?>
<header class="navbar">

    <div class="navbar-heading">
        <span class="navbar-heading-icon" aria-hidden="true">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 10.5 10 4l7 6.5"/><path d="M5 9v7a1 1 0 0 0 1 1h3v-4h2v4h3a1 1 0 0 0 1-1V9"/>
            </svg>
        </span>
        <div>
            <h1 class="navbar-title"><?= htmlspecialchars($page_title) ?></h1>
            <p class="navbar-subtitle"><?= htmlspecialchars($page_subtitle) ?></p>
        </div>
    </div>

    <div class="navbar-search">
        <svg class="navbar-search-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"
             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="9" r="6"/><path d="m17 17-3.5-3.5"/>
        </svg>
        <input type="search" class="navbar-search-input" placeholder="Search patients, incubators&hellip;"
               aria-label="Search patients and incubators">
        <kbd class="navbar-search-kbd">Ctrl + K</kbd>
    </div>

    <div class="navbar-actions">

        <button type="button" class="navbar-icon-btn" aria-label="Notifications">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 8a5 5 0 0 1 10 0c0 3.5 1.2 4.5 1.2 4.5H3.8S5 11.5 5 8Z"/>
                <path d="M8.2 15a1.8 1.8 0 0 0 3.6 0"/>
            </svg>
            <?php if ($unread_alerts > 0): ?>
                <span class="navbar-icon-badge"><?= (int) $unread_alerts ?></span>
            <?php endif; ?>
        </button>

        <button type="button" class="navbar-icon-btn" aria-label="Messages">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"
                 stroke-linecap="round" stroke-linejoin="round">
                <rect x="2.5" y="4.5" width="15" height="11" rx="2"/>
                <path d="m3 5.5 7 5.5 7-5.5"/>
            </svg>
            <?php if ($unread_messages > 0): ?>
                <span class="navbar-icon-badge"><?= (int) $unread_messages ?></span>
            <?php endif; ?>
        </button>

        <button type="button" class="navbar-icon-btn" aria-label="Toggle theme">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="10" cy="10" r="3.5"/>
                <path d="M10 2.5v2M10 15.5v2M17.5 10h-2M4.5 10h-2M15.3 4.7l-1.4 1.4M6.1 13.9l-1.4 1.4M15.3 15.3l-1.4-1.4M6.1 6.1 4.7 4.7"/>
            </svg>
        </button>

        <div class="navbar-divider" aria-hidden="true"></div>

        <button type="button" class="navbar-profile">
            <span class="navbar-avatar">
                <img src="<?= htmlspecialchars($current_user['avatar']) ?>" alt="" onerror="this.style.display='none'">
                <?php if (!empty($current_user['online'])): ?><span class="navbar-avatar-dot"></span><?php endif; ?>
            </span>
            <span class="navbar-profile-text">
                <span class="navbar-profile-name"><?= htmlspecialchars($current_user['name']) ?></span>
                <span class="navbar-profile-role"><?= htmlspecialchars($current_user['role']) ?></span>
            </span>
            <svg class="navbar-profile-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                 stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m5.5 8 4.5 4.5L14.5 8"/>
            </svg>
        </button>

    </div>

</header>
