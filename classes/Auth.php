<?php
/**
 * Auth Class — Middleware-style Permission Checker (Bonus Feature)
 * Checks permissions before any action; prevents unauthorized access programmatically
 */

class Auth
{
    /**
     * Require user to be logged in — redirect to login if not
     */
    public static function requireLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header("Location: " . APP_URL . "/pages/login.php");
            exit;
        }
    }

    /**
     * Require a specific role — show 403 if unauthorized
     * @param string|array $roles Single role or array of allowed roles
     */
    public static function requireRole($roles): void
    {
        self::requireLogin();

        if (is_string($roles)) {
            $roles = [$roles];
        }

        if (!in_array($_SESSION['user_role'], $roles)) {
            http_response_code(403);
            include __DIR__ . '/../pages/403.php';
            exit;
        }
    }

    /**
     * Check if the current user owns the resource
     * @param int $resourceUserId The user ID that owns the resource
     * @return bool
     */
    public static function checkOwnership(int $resourceUserId): bool
    {
        self::requireLogin();
        return $_SESSION['user_id'] === $resourceUserId;
    }

    /**
     * Get the currently logged-in user ID
     * @return int|null
     */
    public static function getUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get the currently logged-in user role
     * @return string|null
     */
    public static function getUserRole(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }

    /**
     * Get the currently logged-in user name
     * @return string|null
     */
    public static function getUserName(): ?string
    {
        return $_SESSION['user_name'] ?? null;
    }

    /**
     * Check if user is logged in
     * @return bool
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check if current user has a specific role
     * @param string $role
     * @return bool
     */
    public static function hasRole(string $role): bool
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
    }
}
