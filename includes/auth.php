<?php
/**
 * includes/auth.php
 * Session bootstrap + simple auth guard. Replace with real checks.
 */
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login(): void
{
    // if (empty($_SESSION['user_id'])) {
    //     header('Location: login.php');
    //     exit;
    // }
}
