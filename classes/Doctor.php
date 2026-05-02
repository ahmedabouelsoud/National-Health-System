<?php
/**
 * Doctor Class — extends User
 * Manages medical records and prescriptions for assigned patients
 */

require_once __DIR__ . '/User.php';

class Doctor extends User
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->role = 'doctor';
    }

    /**
     * Get all patients that this doctor has records for, with optional search
     * @param int $doctorId
     * @param string|null $search
     * @return array
     */
    public function getMyPatients(int $doctorId, ?string $search = null): array
    {
        if ($search) {
            $stmt = $this->db->prepare(
                "SELECT DISTINCT u.id, u.name, u.email, u.phone, u.created_at,
                        COUNT(mr.id) as record_count,
                        MAX(mr.visit_date) as last_visit
                 FROM users u
                 JOIN medical_records mr ON u.id = mr.patient_id
                 WHERE mr.doctor_id = ? AND u.role = 'patient'
                   AND (u.name LIKE ? OR u.email LIKE ?)
                 GROUP BY u.id
                 ORDER BY last_visit DESC"
            );
            $searchTerm = "%{$search}%";
            $stmt->execute([$doctorId, $searchTerm, $searchTerm]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT DISTINCT u.id, u.name, u.email, u.phone, u.created_at,
                        COUNT(mr.id) as record_count,
                        MAX(mr.visit_date) as last_visit
                 FROM users u
                 JOIN medical_records mr ON u.id = mr.patient_id
                 WHERE mr.doctor_id = ? AND u.role = 'patient'
                 GROUP BY u.id
                 ORDER BY last_visit DESC"
            );
            $stmt->execute([$doctorId]);
        }

        return $stmt->fetchAll();
    }

    /**
     * Get all patients (for adding new records)
     * @param string|null $search
     * @return array
     */
    public function getAllPatients(?string $search = null): array
    {
        if ($search) {
            $stmt = $this->db->prepare(
                "SELECT id, name, email, phone FROM users 
                 WHERE role = 'patient' AND (name LIKE ? OR email LIKE ?)
                 ORDER BY name ASC"
            );
            $searchTerm = "%{$search}%";
            $stmt->execute([$searchTerm, $searchTerm]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT id, name, email, phone FROM users WHERE role = 'patient' ORDER BY name ASC"
            );
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    /**
     * Get patient records (only for this doctor's patients)
     * @param int $doctorId
     * @param int $patientId
     * @return array
     */
    public function getPatientRecords(int $doctorId, int $patientId): array
    {
        $stmt = $this->db->prepare(
            "SELECT mr.*, u.name as patient_name
             FROM medical_records mr
             JOIN users u ON mr.patient_id = u.id
             WHERE mr.doctor_id = ? AND mr.patient_id = ?
             ORDER BY mr.visit_date DESC"
        );
        $stmt->execute([$doctorId, $patientId]);
        return $stmt->fetchAll();
    }

    /**
     * Add a new medical record
     * @param int $doctorId
     * @param int $patientId
     * @param string $diagnosis
     * @param string|null $notes
     * @param string $visitDate
     * @return array
     */
    public function addRecord(int $doctorId, int $patientId, string $diagnosis, ?string $notes, string $visitDate): array
    {
        if (empty($diagnosis) || empty($visitDate)) {
            return ['success' => false, 'message' => 'Diagnosis and visit date are required.'];
        }

        // Verify patient exists
        $stmt = $this->db->prepare("SELECT id FROM users WHERE id = ? AND role = 'patient'");
        $stmt->execute([$patientId]);
        if (!$stmt->fetch()) {
            return ['success' => false, 'message' => 'Patient not found.'];
        }

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO medical_records (patient_id, doctor_id, diagnosis, notes, visit_date) 
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$patientId, $doctorId, $diagnosis, $notes, $visitDate]);
            return ['success' => true, 'message' => 'Medical record added successfully.', 'record_id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to add record.'];
        }
    }

    /**
     * Update diagnosis on an existing record (only own records)
     * @param int $doctorId
     * @param int $recordId
     * @param string $diagnosis
     * @param string|null $notes
     * @return array
     */
    public function updateDiagnosis(int $doctorId, int $recordId, string $diagnosis, ?string $notes = null): array
    {
        if (empty($diagnosis)) {
            return ['success' => false, 'message' => 'Diagnosis is required.'];
        }

        // Verify record belongs to this doctor
        $stmt = $this->db->prepare("SELECT id FROM medical_records WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$recordId, $doctorId]);
        if (!$stmt->fetch()) {
            return ['success' => false, 'message' => 'Record not found or access denied.'];
        }

        try {
            $stmt = $this->db->prepare(
                "UPDATE medical_records SET diagnosis = ?, notes = ? WHERE id = ? AND doctor_id = ?"
            );
            $stmt->execute([$diagnosis, $notes, $recordId, $doctorId]);
            return ['success' => true, 'message' => 'Diagnosis updated successfully.'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update diagnosis.'];
        }
    }

    /**
     * Add a prescription to a medical record (only own records)
     * @param int $doctorId
     * @param int $recordId
     * @param string $medicationName
     * @param string $dosage
     * @param string|null $instructions
     * @return array
     */
    public function addPrescription(int $doctorId, int $recordId, string $medicationName, string $dosage, ?string $instructions): array
    {
        if (empty($medicationName) || empty($dosage)) {
            return ['success' => false, 'message' => 'Medication name and dosage are required.'];
        }

        // Verify record belongs to this doctor
        $stmt = $this->db->prepare("SELECT id FROM medical_records WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$recordId, $doctorId]);
        if (!$stmt->fetch()) {
            return ['success' => false, 'message' => 'Record not found or access denied.'];
        }

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO prescriptions (record_id, medication_name, dosage, instructions) 
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$recordId, $medicationName, $dosage, $instructions]);
            return ['success' => true, 'message' => 'Prescription added successfully.'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to add prescription.'];
        }
    }

    /**
     * Get prescriptions for a specific record (only own records)
     * @param int $doctorId
     * @param int $recordId
     * @return array
     */
    public function getRecordPrescriptions(int $doctorId, int $recordId): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.* FROM prescriptions p
             JOIN medical_records mr ON p.record_id = mr.id
             WHERE mr.id = ? AND mr.doctor_id = ?
             ORDER BY p.prescribed_at DESC"
        );
        $stmt->execute([$recordId, $doctorId]);
        return $stmt->fetchAll();
    }

    /**
     * Get a single record by ID (only own records)
     * @param int $doctorId
     * @param int $recordId
     * @return array|false
     */
    public function getRecordById(int $doctorId, int $recordId)
    {
        $stmt = $this->db->prepare(
            "SELECT mr.*, u.name as patient_name
             FROM medical_records mr
             JOIN users u ON mr.patient_id = u.id
             WHERE mr.id = ? AND mr.doctor_id = ?"
        );
        $stmt->execute([$recordId, $doctorId]);
        return $stmt->fetch();
    }

    /**
     * Get dashboard statistics for doctor
     * @param int $doctorId
     * @return array
     */
    public function getDashboardStats(int $doctorId): array
    {
        $stats = [];

        // Patient count
        $stmt = $this->db->prepare(
            "SELECT COUNT(DISTINCT patient_id) as count FROM medical_records WHERE doctor_id = ?"
        );
        $stmt->execute([$doctorId]);
        $stats['patient_count'] = $stmt->fetch()['count'];

        // Total records
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as count FROM medical_records WHERE doctor_id = ?"
        );
        $stmt->execute([$doctorId]);
        $stats['record_count'] = $stmt->fetch()['count'];

        // Total prescriptions
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as count FROM prescriptions p
             JOIN medical_records mr ON p.record_id = mr.id
             WHERE mr.doctor_id = ?"
        );
        $stmt->execute([$doctorId]);
        $stats['prescription_count'] = $stmt->fetch()['count'];

        // Recent records
        $stmt = $this->db->prepare(
            "SELECT mr.*, u.name as patient_name
             FROM medical_records mr
             JOIN users u ON mr.patient_id = u.id
             WHERE mr.doctor_id = ?
             ORDER BY mr.created_at DESC
             LIMIT 5"
        );
        $stmt->execute([$doctorId]);
        $stats['recent_records'] = $stmt->fetchAll();

        return $stats;
    }
}
