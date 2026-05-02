<?php
/**
 * Patient - My Prescriptions Viewer
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('patient');
require_once __DIR__ . '/../../classes/Patient.php';

$patient = new Patient();
$patientId = Auth::getUserId();

// Can view all or filter by specific record
$recordIdFilter = isset($_GET['record_id']) ? (int)$_GET['record_id'] : null;

if ($recordIdFilter) {
    $prescriptions = $patient->getRecordPrescriptions($patientId, $recordIdFilter);
} else {
    $prescriptions = $patient->getMyPrescriptions($patientId);
}

$pageTitle = 'My Prescriptions';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-primary-dark mb-1">
            My Medications
        </h2>
        <span class="text-slate-500">
            <?php echo $recordIdFilter ? 'Showing prescriptions for specific visit' : 'All your prescribed medications'; ?>
        </span>
    </div>
    <?php if ($recordIdFilter): ?>
        <a href="my_prescriptions.php" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 transition-all font-medium">Show All Prescriptions</a>
    <?php endif; ?>
</div>

<?php if (empty($prescriptions)): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-8">
        <div class="p-8 text-center">
            <div class="text-5xl text-slate-200 mb-4">
                <i class="fas fa-pills"></i>
            </div>
            <h3 class="text-lg font-semibold text-slate-800 mb-2">No Prescriptions Found</h3>
            <p class="text-slate-500">You do not currently have any prescribed medications on record.</p>
        </div>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <?php foreach ($prescriptions as $rx): ?>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                <div class="rx-card-gradient-soft border-l-4 border-blue-500 p-5">
                    <div class="flex items-center gap-4">
                        <div class="text-blue-500 text-2xl">
                            <i class="fas fa-prescription-bottle-medical"></i>
                        </div>
                        <div>
                            <h3 class="text-slate-800 text-xl font-bold m-0 leading-tight">
                                <?php echo htmlspecialchars($rx['medication_name']); ?>
                            </h3>
                            <div class="text-primary font-semibold text-[0.95rem] mt-1">
                                <?php echo htmlspecialchars($rx['dosage']); ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="p-6 flex-1">
                    <?php if (!empty($rx['instructions'])): ?>
                        <div class="mb-5">
                            <span class="block text-[0.7rem] uppercase text-slate-500 font-bold tracking-widest mb-2">
                                Instructions from Doctor
                            </span>
                            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-xl border border-emerald-200 text-[0.95rem] flex items-start gap-3">
                                <i class="fas fa-info-circle mt-1 shrink-0"></i>
                                <span class="leading-relaxed"><?php echo nl2br(htmlspecialchars($rx['instructions'])); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="text-sm text-slate-500 space-y-2">
                        <div>
                            <strong class="text-slate-700">Diagnosis:</strong> <?php echo htmlspecialchars(isset($rx['diagnosis']) ? $rx['diagnosis'] : 'Unknown'); ?>
                        </div>
                        <div>
                            <strong class="text-slate-700">Prescribed by:</strong> Dr. <?php echo htmlspecialchars(isset($rx['doctor_name']) ? $rx['doctor_name'] : 'Unknown'); ?>
                        </div>
                    </div>
                </div>
                
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 text-xs text-slate-500 flex justify-between items-center">
                    <span>Date Prescribed</span>
                    <span class="font-bold text-slate-700">
                        <?php echo date('M j, Y', strtotime($rx['prescribed_at'])); ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
