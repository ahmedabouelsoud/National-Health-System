<?php
/**
 * Doctor - Patient Records Viewer
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('doctor');
require_once __DIR__ . '/../../classes/Doctor.php';
require_once __DIR__ . '/../../classes/User.php';

if (!isset($_GET['patient_id'])) {
    header("Location: patients.php");
    exit;
}

$patientId = (int)$_GET['patient_id'];
$doctorId = Auth::getUserId();

$doctor = new Doctor();
$records = $doctor->getPatientRecords($doctorId, $patientId);

// Get Patient Details using User class
$userClass = new User();
$patientDetails = $userClass->findById($patientId);

// Check if user exists and is a patient
if (!$patientDetails || $patientDetails['role'] !== 'patient') {
    die("Invalid patient specified.");
}


$pageTitle = 'Records: ' . $patientDetails['name'];
require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Action Bar & Info -->
<div class="flex flex-wrap justify-between items-center mb-6 gap-4">
    <div>
        <h2 class="text-2xl font-bold text-primary-dark mb-1">
            Records for <?php echo htmlspecialchars($patientDetails['name']); ?>
        </h2>
        <span class="text-slate-500"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($patientDetails['email']); ?></span>
    </div>
    <div class="flex gap-3">
        <a href="add_record.php?patient_id=<?php echo $patientId; ?>" class="inline-flex items-center gap-2 px-5 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light transition-all duration-200">
            <i class="fas fa-file-medical"></i> New Record
        </a>
        <a href="patients.php" class="inline-flex items-center gap-2 px-5 py-3 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 transition-all">Back to Patients</a>
    </div>
</div>

<?php if (isset($_SESSION['success_msg'])): ?>
    <div class="flex items-start gap-3 p-4 bg-emerald-50 text-emerald-800 rounded-lg mb-6 border-l-4 border-emerald-500">
        <i class="fas fa-check-circle text-xl mt-0.5"></i>
        <span><?php echo htmlspecialchars($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?></span>
    </div>
<?php endif; ?>

<!-- Records Timeline Display -->
<?php if (empty($records)): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 text-center">
            <div class="text-5xl text-slate-200 mb-4">
                <i class="fas fa-folder-open"></i>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 mb-2">No Medical Records Found</h3>
            <p class="text-slate-500 mb-6">You have not created any medical records for this patient yet.</p>
            <a href="add_record.php?patient_id=<?php echo $patientId; ?>" class="inline-flex items-center gap-2 px-5 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light transition-all duration-200">Create First Record</a>
        </div>
    </div>
<?php else: ?>
    <div class="timeline mt-8">
        <?php foreach ($records as $record): ?>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                    <div class="flex flex-wrap justify-between items-center mb-4 pb-4 border-b border-slate-200 gap-3">
                        <div class="font-semibold text-primary-dark flex items-center gap-2">
                            <i class="far fa-calendar-alt"></i> 
                            <?php echo date('F j, Y', strtotime($record['visit_date'])); ?>
                        </div>
                        <div class="flex gap-2">
                             <a href="prescriptions.php?record_id=<?php echo $record['id']; ?>" class="inline-flex items-center gap-2 px-3 py-1.5 border border-blue-200 text-blue-500 text-sm rounded-lg hover:bg-blue-50 transition-all">
                                <i class="fas fa-pills"></i> Prescriptions
                            </a>
                            <a href="edit_record.php?id=<?php echo $record['id']; ?>" class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-50 transition-all">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <span class="block text-xs uppercase text-slate-500 font-semibold tracking-widest mb-2">Diagnosis</span>
                        <div class="text-lg text-primary-dark font-medium">
                            <?php echo nl2br(htmlspecialchars($record['diagnosis'])); ?>
                        </div>
                    </div>
                    
                    <?php if (!empty($record['notes'])): ?>
                        <div>
                            <span class="block text-xs uppercase text-slate-500 font-semibold tracking-widest mb-2">Clinical Notes</span>
                            <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 text-[0.95rem]">
                                <?php echo nl2br(htmlspecialchars($record['notes'])); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
