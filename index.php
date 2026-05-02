<?php
/**
 * Application Entry Point
 * Redirects user based on authentication status
 */

session_start();

require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: " . APP_URL . "/pages/dashboard.php");
} else {
    header("Location: " . APP_URL . "/pages/login.php");
}
exit;
