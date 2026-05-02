<?php
/**
 * User Class — Base class for all user roles
 * Handles authentication, profile management, and shared user operations
 */

require_once __DIR__ . '/Database.php';

class User
{
    /** @var int */
    protected int $id;

    /** @var string */
    protected string $name;

    /** @var string */
    protected string $email;

    /** @var string */
    protected string $password;

    /** @var string */
    protected string $role;

    /** @var string|null */
    protected ?string $phone;

    /** @var PDO */
    protected PDO $db;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // ─── Getters ────────────────────────────────────────────────

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
    public function getPhone(): ?string { return $this->phone; }

    // ─── Authentication ─────────────────────────────────────────

    /**
     * Register a new user
     * @param string $name
     * @param string $email
     * @param string $password
     * @param string $role
     * @param string|null $phone
     * @return array ['success' => bool, 'message' => string]
     */
    public function register(string $name, string $email, string $password, string $role, ?string $phone = null, bool $allowAdmin = false): array
    {
        // Validate inputs
        if (empty($name) || empty($email) || empty($password) || empty($role)) {
            return ['success' => false, 'message' => 'All fields are required.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format.'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters.'];
        }

        if (!in_array($role, ['admin', 'doctor', 'patient'])) {
            return ['success' => false, 'message' => 'Invalid role selected.'];
        }

        // Security: prevent admin registration completely. 
        // Admin accounts can ONLY be added manually to the database.
        if ($role === 'admin') {
            return ['success' => false, 'message' => 'Admin accounts can only be added manually to the database. Registration of new admins is strictly forbidden.'];
        }

        // Check if email already exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already registered.'];
        }

        // Hash password and insert
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)"
        );

        try {
            $stmt->execute([$name, $email, $hashedPassword, $role, $phone]);
            return ['success' => true, 'message' => 'Registration successful.'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Registration failed. Please try again.'];
        }
    }

    /**
     * Login a user with email and password
     * @param string $email
     * @param string $password
     * @return array ['success' => bool, 'message' => string, 'user' => array|null]
     */
    public function login(string $email, string $password): array
    {
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email and password are required.'];
        }

        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }

        // Set session
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];

        return [
            'success' => true,
            'message' => 'Login successful.',
            'user'    => $user
        ];
    }

    /**
     * Logout — destroy session
     */
    public static function logout(): void
    {
        session_start();
        session_unset();
        session_destroy();
        header("Location: " . APP_URL . "/pages/login.php");
        exit;
    }

    // ─── Profile Management ─────────────────────────────────────

    /**
     * Find user by ID
     * @param int $id
     * @return array|false
     */
    public function findById(int $id)
    {
        $stmt = $this->db->prepare("SELECT id, name, email, role, phone, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Find user by email
     * @param string $email
     * @return array|false
     */
    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("SELECT id, name, email, role, phone, created_at FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Update user profile
     * @param int $id
     * @param string $name
     * @param string $email
     * @param string|null $phone
     * @param string|null $newPassword
     * @return array
     */
    public function updateProfile(int $id, string $name, string $email, ?string $phone = null, ?string $newPassword = null): array
    {
        if (empty($name) || empty($email)) {
            return ['success' => false, 'message' => 'Name and email are required.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format.'];
        }

        // Check email uniqueness (excluding current user)
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already in use by another account.'];
        }

        if ($newPassword) {
            if (strlen($newPassword) < 6) {
                return ['success' => false, 'message' => 'Password must be at least 6 characters.'];
            }

            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare(
                "UPDATE users SET name = ?, email = ?, phone = ?, password = ? WHERE id = ?"
            );
            $stmt->execute([$name, $email, $phone, $hashedPassword, $id]);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?"
            );
            $stmt->execute([$name, $email, $phone, $id]);
        }

        // Update session
        $_SESSION['user_name']  = $name;
        $_SESSION['user_email'] = $email;

        return ['success' => true, 'message' => 'Profile updated successfully.'];
    }
}
