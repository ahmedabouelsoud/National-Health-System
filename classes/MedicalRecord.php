<?php
/**
 * MedicalRecord Class
 * Provides CRUD operations for medical records with role-based filtering
 */

require_once __DIR__ . '/Database.php';

class MedicalRecord
{
    /** @var PDO */
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Get a record by ID
     * @param int $id
     * @return array|false
     */
    public function findById(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT mr.*, 
                    p.name as patient_name, p.email as patient_email,
                    d.name as doctor_name, d.email as doctor_email
             FROM medical_records mr
             JOIN users p ON mr.patient_id = p.id
             JOIN users d ON mr.doctor_id = d.id
             WHERE mr.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get all records (admin use)
     * @return array
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            "SELECT mr.*, p.name as patient_name, d.name as doctor_name
             FROM medical_records mr
             JOIN users p ON mr.patient_id = p.id
             JOIN users d ON mr.doctor_id = d.id
             ORDER BY mr.created_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Create a new record
     * @param int $patientId
     * @param int $doctorId
     * @param string $diagnosis
     * @param string|null $notes
     * @param string $visitDate
     * @return int|false Last insert ID or false
     */
    public function create(int $patientId, int $doctorId, string $diagnosis, ?string $notes, string $visitDate)
    {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO medical_records (patient_id, doctor_id, diagnosis, notes, visit_date) 
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$patientId, $doctorId, $diagnosis, $notes, $visitDate]);
            return (int)$this->db->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Update a record
     * @param int $id
     * @param string $diagnosis
     * @param string|null $notes
     * @return bool
     */
    public function update(int $id, string $diagnosis, ?string $notes): bool
    {
        try {
            $stmt = $this->db->prepare(
                "UPDATE medical_records SET diagnosis = ?, notes = ? WHERE id = ?"
            );
            $stmt->execute([$diagnosis, $notes, $id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Delete a record
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM medical_records WHERE id = ?");
            $stmt->execute([$id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}
