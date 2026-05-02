<?php
/**
 * Logout Route
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/User.php';

User::logout();
