<?php

require_once "includes/config.php";
include "includes/header.php";

?>

<div class="container">

    <?php include "includes/sidebar.php"; ?>

    <div class="main-content">

        <?php include "includes/navbar.php"; ?>

        <?php

        $page = $_GET['page'] ?? 'dashboard';

        $allowed_pages = [
            'dashboard',
            'patients',
            'monitoring',
            'incubators',
            'alerts',
            'ai',
            'reports',
            'history',
            'settings',
            'users'
        ];

        if (!in_array($page, $allowed_pages)) {
            $page = 'dashboard';
        }

        include "pages/" . $page . ".php";

        ?>

    </div>

</div>

<?php include "includes/footer.php"; ?>