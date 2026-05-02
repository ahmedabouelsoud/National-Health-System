<?php
/**
 * Doctor - Record Prescriptions Viewer
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('doctor');
require_once __DIR__ . '/../../classes/Doctor.php';

if (!isset($_GET['record_id'])) {
    header("Location: patients.php");
    exit;
}

$recordId = (int)$_GET['record_id'];
$doctorId = Auth::getUserId();

$doctor = new Doctor();
$record = $doctor->getRecordById($doctorId, $recordId);

if (!$record) {
    die("Record not found or access denied.");
}

$prescriptions = $doctor->getRecordPrescriptions($doctorId, $recordId);

$pageTitle = 'Prescriptions for Record #' . $recordId;
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="flex flex-wrap justify-between items-center mb-6 gap-4">
    <div>
        <h2 class="text-2xl font-bold text-primary-dark mb-1">
            Prescriptions
        </h2>
        <span class="text-slate-500">
            For <?php echo htmlspecialchars($record['patient_name']); ?> | 
            <?php echo date('F j, Y', strtotime($record['visit_date'])); ?>
        </span>
    </div>
    <div class="flex gap-3">
        <a href="add_prescription.php?record_id=<?php echo $recordId; ?>" class="inline-flex items-center gap-2 px-5 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light transition-all duration-200">
            <i class="fas fa-plus"></i> Add Prescription
        </a>
        <a href="records.php?patient_id=<?php echo $record['patient_id']; ?>" class="inline-flex items-center gap-2 px-5 py-3 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 transition-all">Back to Records</a>
    </div>
</div>

<?php if (isset($_SESSION['success_msg'])): ?>
    <div class="flex items-start gap-3 p-4 bg-emerald-50 text-emerald-800 rounded-lg mb-6 border-l-4 border-emerald-500">
        <i class="fas fa-check-circle text-xl mt-0.5"></i>
        <span><?php echo htmlspecialchars($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?></span>
    </div>
<?php endif; ?>

<!-- Record Summary context box -->
<div class="bg-slate-50 border-l-4 border-primary rounded-r-xl shadow-sm mb-6">
    <div class="p-4">
        <div class="text-xs text-slate-500 uppercase font-semibold mb-1 tracking-widest">Diagnosis Reference</div>
        <div class="font-medium text-slate-800">
            <?php echo htmlspecialchars($record['diagnosis']); ?>
        </div>
    </div>
</div>

<?php if (empty($prescriptions)): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-6">
        <div class="p-8 text-center">
            <div class="text-5xl text-slate-200 mb-4">
                <i class="fas fa-prescription-bottle-alt"></i>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 mb-2">No Prescriptions</h3>
            <p class="text-slate-500 mb-6">There are no medications prescribed for this consultation.</p>
            <a href="add_prescription.php?record_id=<?php echo $recordId; ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-light transition-all duration-200">Add First Prescription</a>
        </div>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <?php foreach ($prescriptions as $rx): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                <div class="rx-card-gradient border-l-4 border-blue-500 p-5">
                    <div class="flex items-center gap-4">
                        <div class="text-blue-500 text-2xl">
                            <i class="fas fa-pills"></i>
                        </div>
                        <div>
                            <h3 class="text-slate-800 text-lg font-bold m-0">
                                <?php echo htmlspecialchars($rx['medication_name']); ?>
                            </h3>
                            <div class="text-primary font-semibold text-sm">
                                <?php echo htmlspecialchars($rx['dosage']); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if (!empty($rx['instructions'])): ?>
                    <div class="p-5 flex-1">
                        <div class="text-xs text-slate-500 uppercase font-semibold mb-2 tracking-widest">
                            Instructions
                        </div>
                        <p class="text-[0.95rem] m-0 leading-relaxed text-slate-700">
                            <?php echo nl2br(htmlspecialchars($rx['instructions'])); ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="p-5 flex-1"></div>
                <?php endif; ?>
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 text-xs text-slate-500 text-right">
                    Prescribed on <?php echo date('M j, Y \a\t g:i A', strtotime($rx['prescribed_at'])); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
