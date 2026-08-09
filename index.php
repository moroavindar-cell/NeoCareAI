<?php
/**
 * index.php
 * Front controller — includes header, sidebar, navbar, the requested
 * page, then footer. Extend $routes as new pages are added.
 */
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

$routes = [
    'dashboard' => __DIR__ . '/pages/dashboard.php',
    // 'patients'   => __DIR__ . '/pages/patients.php',
    // 'monitoring' => __DIR__ . '/pages/monitoring.php',
];

$page = $_GET['page'] ?? 'dashboard';
$page_file = $routes[$page] ?? $routes['dashboard'];

require __DIR__ . '/includes/header.php';
?>
    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <div class="app-main">
        <?php require __DIR__ . '/includes/navbar.php'; ?>
        <?php require $page_file; ?>
    </div>
<?php
require __DIR__ . '/includes/footer.php';
