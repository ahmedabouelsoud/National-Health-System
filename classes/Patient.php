<?php
/**
 * Patient Class — extends User
 * Access own medical records and prescriptions only
 */

require_once __DIR__ . '/User.php';

class Patient extends User
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->role = 'patient';
    }

    /**
     * Get own medical records — CRITICAL: filters by patient_id = logged-in user
     * @param int $patientId
     * @return array
     */
    public function getMyRecords(int $patientId): array
    {
        $stmt = $this->db->prepare(
            "SELECT mr.*, d.name as doctor_name
             FROM medical_records mr
             JOIN users d ON mr.doctor_id = d.id
             WHERE mr.patient_id = ?
             ORDER BY mr.visit_date DESC"
        );
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    /**
     * Get own prescriptions — CRITICAL: filters by patient_id
     * @param int $patientId
     * @return array
     */
    public function getMyPrescriptions(int $patientId): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, mr.diagnosis, mr.visit_date, d.name as doctor_name
             FROM prescriptions p
             JOIN medical_records mr ON p.record_id = mr.id
             JOIN users d ON mr.doctor_id = d.id
             WHERE mr.patient_id = ?
             ORDER BY p.prescribed_at DESC"
        );
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }

    /**
     * Get prescriptions for a specific record (only own records)
     * @param int $patientId
     * @param int $recordId
     * @return array
     */
    public function getRecordPrescriptions(int $patientId, int $recordId): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.* FROM prescriptions p
             JOIN medical_records mr ON p.record_id = mr.id
             WHERE mr.id = ? AND mr.patient_id = ?
             ORDER BY p.prescribed_at DESC"
        );
        $stmt->execute([$recordId, $patientId]);
        return $stmt->fetchAll();
    }

    /**
     * Get dashboard statistics for patient
     * @param int $patientId
     * @return array
     */
    public function getDashboardStats(int $patientId): array
    {
        $stats = [];

        // Total records
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as count FROM medical_records WHERE patient_id = ?"
        );
        $stmt->execute([$patientId]);
        $stats['record_count'] = $stmt->fetch()['count'];

        // Total prescriptions
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as count FROM prescriptions p
             JOIN medical_records mr ON p.record_id = mr.id
             WHERE mr.patient_id = ?"
        );
        $stmt->execute([$patientId]);
        $stats['prescription_count'] = $stmt->fetch()['count'];

        // Unique doctors
        $stmt = $this->db->prepare(
            "SELECT COUNT(DISTINCT doctor_id) as count FROM medical_records WHERE patient_id = ?"
        );
        $stmt->execute([$patientId]);
        $stats['doctor_count'] = $stmt->fetch()['count'];

        // Recent records
        $stmt = $this->db->prepare(
            "SELECT mr.*, d.name as doctor_name
             FROM medical_records mr
             JOIN users d ON mr.doctor_id = d.id
             WHERE mr.patient_id = ?
             ORDER BY mr.visit_date DESC
             LIMIT 5"
        );
        $stmt->execute([$patientId]);
        $stats['recent_records'] = $stmt->fetchAll();

        // Active prescriptions (recent)
        $stmt = $this->db->prepare(
            "SELECT p.*, mr.diagnosis, d.name as doctor_name
             FROM prescriptions p
             JOIN medical_records mr ON p.record_id = mr.id
             JOIN users d ON mr.doctor_id = d.id
             WHERE mr.patient_id = ?
             ORDER BY p.prescribed_at DESC
             LIMIT 5"
        );
        $stmt->execute([$patientId]);
        $stats['recent_prescriptions'] = $stmt->fetchAll();

        return $stats;
    }
}
