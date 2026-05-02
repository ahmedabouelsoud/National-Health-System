<?php
/**
 * Prescription Class
 * CRUD operations for prescriptions
 */

require_once __DIR__ . '/Database.php';

class Prescription
{
    /** @var PDO */
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Find prescription by ID
     * @param int $id
     * @return array|false
     */
    public function findById(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, mr.diagnosis, mr.visit_date, mr.patient_id, mr.doctor_id
             FROM prescriptions p
             JOIN medical_records mr ON p.record_id = mr.id
             WHERE p.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get prescriptions by record ID
     * @param int $recordId
     * @return array
     */
    public function getByRecord(int $recordId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM prescriptions WHERE record_id = ? ORDER BY prescribed_at DESC"
        );
        $stmt->execute([$recordId]);
        return $stmt->fetchAll();
    }

    /**
     * Add a prescription
     * @param int $recordId
     * @param string $medicationName
     * @param string $dosage
     * @param string|null $instructions
     * @return int|false
     */
    public function add(int $recordId, string $medicationName, string $dosage, ?string $instructions)
    {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO prescriptions (record_id, medication_name, dosage, instructions) 
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$recordId, $medicationName, $dosage, $instructions]);
            return (int)$this->db->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Get all prescriptions (admin use)
     * @return array
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, mr.diagnosis, mr.visit_date, 
                    pat.name as patient_name, doc.name as doctor_name
             FROM prescriptions p
             JOIN medical_records mr ON p.record_id = mr.id
             JOIN users pat ON mr.patient_id = pat.id
             JOIN users doc ON mr.doctor_id = doc.id
             ORDER BY p.prescribed_at DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
