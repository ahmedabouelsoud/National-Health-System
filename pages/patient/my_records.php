<?php
/**
 * Patient - My Medical Records Viewer
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('patient');
require_once __DIR__ . '/../../classes/Patient.php';

$patient = new Patient();
$patientId = Auth::getUserId();
$records = $patient->getMyRecords($patientId);

$pageTitle = 'Medical History';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-primary-dark mb-1">
            My Medical History Timeline
        </h2>
        <span class="text-slate-500">A chronological view of all your consultations</span>
    </div>
</div>

<?php if (empty($records)): ?>
    <div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-8 animate-fade-in">
        <div class="p-12 text-center">
            <div class="w-24 h-24 bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400 rounded-full flex items-center justify-center text-4xl mx-auto mb-6 shadow-inner">
                <i class="fas fa-file-medical-alt"></i>
            </div>
            <h3 class="text-xl font-semibold text-slate-800 mb-2">No Medical Records Found</h3>
            <p class="text-slate-500 max-w-md mx-auto">Your medical history is currently empty. Records will appear here when a doctor adds them after a consultation.</p>
        </div>
    </div>
<?php else: ?>
    <div class="timeline mt-8">
        <?php foreach ($records as $record): ?>
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="glass-card rounded-2xl p-6 shadow-sm border border-slate-200 transition-all duration-300 hover:shadow-md hover:border-slate-300">
                    <div class="flex flex-wrap justify-between items-center mb-5 pb-4 border-b border-slate-200/50 gap-3">
                        <div class="font-semibold text-primary-dark flex items-center gap-2 text-lg">
                            <div class="w-8 h-8 rounded-full bg-primary/5 flex items-center justify-center text-primary">
                                <i class="far fa-calendar-alt"></i> 
                            </div>
                            <?php echo date('F j, Y', strtotime($record['visit_date'])); ?>
                        </div>
                        <div>
                            <a href="my_prescriptions.php?record_id=<?php echo $record['id']; ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white/80 border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-all duration-200">
                                <i class="fas fa-pills text-blue-500"></i> View Prescriptions
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap gap-6 mb-6">
                        <div class="flex-1 min-w-[200px]">
                            <span class="block text-xs uppercase text-slate-500 font-semibold tracking-widest mb-2">Attending Doctor</span>
                            <div class="text-slate-800 font-medium text-lg flex items-center gap-2">
                                <i class="fas fa-user-md text-secondary"></i> Dr. <?php echo htmlspecialchars($record['doctor_name']); ?>
                            </div>
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <span class="block text-xs uppercase text-slate-500 font-semibold tracking-widest mb-2">Primary Diagnosis</span>
                            <div class="text-xl text-primary-dark font-bold">
                                <?php echo htmlspecialchars($record['diagnosis']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($record['notes'])): ?>
                        <div class="mt-2">
                            <span class="block text-xs uppercase text-slate-500 font-semibold tracking-widest mb-2">Clinical Notes</span>
                            <div class="bg-white/60 p-5 rounded-xl border border-slate-200/50 text-[0.95rem] leading-relaxed text-slate-700 shadow-sm">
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
