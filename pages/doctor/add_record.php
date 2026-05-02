<?php
/**
 * Doctor - Add Medical Record
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('doctor');
require_once __DIR__ . '/../../classes/Doctor.php';

$doctor = new Doctor();
$doctorId = Auth::getUserId();

$error = '';
$success = '';

// Pre-select patient if provided in URL
$selectedPatientId = isset($_GET['patient_id']) ? (int)$_GET['patient_id'] : '';

// Get all patients for the dropdown
$allPatients = $doctor->getAllPatients();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientId = (int)$_POST['patient_id'];
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $visitDate = $_POST['visit_date'] ?? date('Y-m-d');
    
    if (empty($notes)) $notes = null;
    
    $result = $doctor->addRecord($doctorId, $patientId, $diagnosis, $notes, $visitDate);
    
    if ($result['success']) {
        $_SESSION['success_msg'] = "Medical record added successfully.";
        header("Location: records.php?patient_id=" . $patientId);
        exit;
    } else {
        $error = $result['message'];
        $selectedPatientId = $patientId; // keep selected on error
    }
}

$pageTitle = 'Add Medical Record';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl mx-auto animate-fade-in mt-6">
    <div class="px-6 py-5 border-b border-slate-200/50 flex justify-between items-center bg-white/50">
        <h2 class="text-xl font-bold text-primary-dark flex items-center gap-2">
            <i class="fas fa-file-medical text-secondary"></i> New Medical Consultation
        </h2>
        <?php if ($selectedPatientId): ?>
            <a href="records.php?patient_id=<?php echo $selectedPatientId; ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 hover:text-red-600 transition-all duration-200 shadow-sm">
                <i class="fas fa-times"></i> Cancel
            </a>
        <?php else: ?>
            <a href="patients.php" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 hover:text-red-600 transition-all duration-200 shadow-sm">
                <i class="fas fa-times"></i> Cancel
            </a>
        <?php endif; ?>
    </div>
    
    <div class="p-6">
        <?php if ($error): ?>
            <div class="flex items-start gap-3 p-4 bg-red-50 text-red-800 rounded-lg mb-6 border-l-4 border-red-500">
                <i class="fas fa-exclamation-circle text-xl mt-0.5"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" class="space-y-6">
            <div class="group">
                <label for="patient_id" class="block mb-2 font-semibold text-sm text-slate-700 uppercase tracking-wide">Select Patient</label>
                <select id="patient_id" name="patient_id" class="tw-select w-full px-4 py-3.5 text-base border border-slate-200 rounded-xl bg-white/60 transition-all duration-300 focus:outline-none focus:border-secondary focus:bg-white focus:ring-4 focus:ring-secondary/10 shadow-sm" required>
                    <option value="">-- Select a patient --</option>
                    <?php foreach ($allPatients as $patient): ?>
                        <option value="<?php echo $patient['id']; ?>" <?php echo ($selectedPatientId === $patient['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($patient['name']); ?> (<?php echo htmlspecialchars($patient['email']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="group">
                <label for="visit_date" class="block mb-2 font-semibold text-sm text-slate-700 uppercase tracking-wide">Visit Date</label>
                <div class="relative">
                    <input type="date" id="visit_date" name="visit_date" class="w-full px-4 py-3.5 text-base border border-slate-200 rounded-xl bg-white/60 transition-all duration-300 focus:outline-none focus:border-secondary focus:bg-white focus:ring-4 focus:ring-secondary/10 shadow-sm" required value="<?php echo htmlspecialchars($_POST['visit_date'] ?? date('Y-m-d')); ?>">
                </div>
            </div>
            
            <div class="group">
                <label for="diagnosis" class="block mb-2 font-semibold text-sm text-slate-700 uppercase tracking-wide">Primary Diagnosis</label>
                <input type="text" id="diagnosis" name="diagnosis" class="w-full px-4 py-3.5 text-base border border-slate-200 rounded-xl bg-white/60 transition-all duration-300 focus:outline-none focus:border-secondary focus:bg-white focus:ring-4 focus:ring-secondary/10 shadow-sm" required placeholder="e.g., Acute Bronchitis" value="<?php echo htmlspecialchars($_POST['diagnosis'] ?? ''); ?>">
            </div>
            
            <div class="group">
                <label for="notes" class="block mb-2 font-semibold text-sm text-slate-700 uppercase tracking-wide">Clinical Notes (Optional)</label>
                <textarea id="notes" name="notes" class="w-full px-4 py-3.5 text-base border border-slate-200 rounded-xl bg-white/60 transition-all duration-300 focus:outline-none focus:border-secondary focus:bg-white focus:ring-4 focus:ring-secondary/10 shadow-sm resize-y min-h-[140px]" rows="5" placeholder="Detailed symptoms, observations, and treatment plan..."><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
            </div>
            
            <div class="flex justify-between items-center mt-6 pt-6 border-t border-slate-200">
                <p class="text-slate-500 text-sm">
                    <i class="fas fa-info-circle"></i> After saving, you can attach prescriptions to this record.
                </p>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light hover:shadow-lg transition-all duration-200">
                    <i class="fas fa-save"></i> Save Medical Record
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
