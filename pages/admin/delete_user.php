<?php
/**
 * Admin - Delete User Action
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('admin');
require_once __DIR__ . '/../../classes/Admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $userIdToDelete = (int)$_POST['user_id'];
    $currentAdminId = Auth::getUserId();
    
    $admin = new Admin();
    $result = $admin->deleteUser($userIdToDelete, $currentAdminId);
    
    if ($result['success']) {
        $_SESSION['success_msg'] = $result['message'];
    } else {
        $_SESSION['error_msg'] = $result['message'];
    }
}

// Redirect back to users list
header("Location: users.php");
exit;
