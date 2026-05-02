<?php
/**
 * Admin Class — extends User
 * Manages user accounts and provides admin-level statistics
 */

require_once __DIR__ . '/User.php';

class Admin extends User
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->role = 'admin';
    }

    /**
     * Get all users with optional search
     * @param string|null $search
     * @return array
     */
    public function getUsers(?string $search = null): array
    {
        if ($search) {
            $stmt = $this->db->prepare(
                "SELECT id, name, email, role, phone, created_at FROM users 
                 WHERE role != 'admin' AND (name LIKE ? OR email LIKE ?) 
                 ORDER BY created_at DESC"
            );
            $searchTerm = "%{$search}%";
            $stmt->execute([$searchTerm, $searchTerm]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT id, name, email, role, phone, created_at FROM users WHERE role != 'admin' ORDER BY created_at DESC"
            );
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    /**
     * Add a new doctor or patient account
     * @param string $name
     * @param string $email
     * @param string $password
     * @param string $role
     * @param string|null $phone
     * @return array
     */
    public function addUser(string $name, string $email, string $password, string $role, ?string $phone = null): array
    {
        if (!in_array($role, ['doctor', 'patient'])) {
            return ['success' => false, 'message' => 'Admin can only add doctors and patients.'];
        }

        return $this->register($name, $email, $password, $role, $phone);
    }

    /**
     * Delete a user by ID — cannot delete self
     * @param int $userId
     * @param int $currentAdminId
     * @return array
     */
    public function deleteUser(int $userId, int $currentAdminId): array
    {
        if ($userId === $currentAdminId) {
            return ['success' => false, 'message' => 'You cannot delete your own account.'];
        }

        // Check user exists and is not an admin
        $stmt = $this->db->prepare("SELECT id, name, role FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'User not found.'];
        }

        if ($user['role'] === 'admin') {
            return ['success' => false, 'message' => 'Admin accounts cannot be deleted.'];
        }

        try {
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            return ['success' => true, 'message' => "User '{$user['name']}' deleted successfully."];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete user. They may have associated records.'];
        }
    }

    /**
     * Get dashboard statistics for admin
     * @return array
     */
    public function getDashboardStats(): array
    {
        $stats = [];

        // Total users by role (excluding admins)
        $stmt = $this->db->prepare("SELECT role, COUNT(*) as count FROM users WHERE role != 'admin' GROUP BY role");
        $stmt->execute();
        $roleCounts = $stmt->fetchAll();
        $stats['users_by_role'] = [];
        $stats['total_users'] = 0;
        foreach ($roleCounts as $rc) {
            $stats['users_by_role'][$rc['role']] = $rc['count'];
            $stats['total_users'] += $rc['count'];
        }

        // Total medical records
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM medical_records");
        $stmt->execute();
        $stats['total_records'] = $stmt->fetch()['count'];

        // Total prescriptions
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM prescriptions");
        $stmt->execute();
        $stats['total_prescriptions'] = $stmt->fetch()['count'];

        // Recent records
        $stmt = $this->db->prepare(
            "SELECT mr.*, 
                    p.name as patient_name, 
                    d.name as doctor_name
             FROM medical_records mr
             JOIN users p ON mr.patient_id = p.id
             JOIN users d ON mr.doctor_id = d.id
             ORDER BY mr.created_at DESC
             LIMIT 5"
        );
        $stmt->execute();
        $stats['recent_records'] = $stmt->fetchAll();

        return $stats;
    }
}
