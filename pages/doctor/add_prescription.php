<?php
/**
 * Doctor - Add Prescription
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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medicationName = trim($_POST['medication_name'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $instructions = trim($_POST['instructions'] ?? '');
    
    if (empty($instructions)) $instructions = null;
    
    $result = $doctor->addPrescription($doctorId, $recordId, $medicationName, $dosage, $instructions);
    
    if ($result['success']) {
        $_SESSION['success_msg'] = "Prescription added successfully.";
        header("Location: prescriptions.php?record_id=" . $recordId);
        exit;
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'Add Prescription';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden max-w-xl mx-auto">
    <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50">
        <h2 class="text-lg font-semibold text-primary-dark">Write Prescription</h2>
        <a href="prescriptions.php?record_id=<?php echo $recordId; ?>" class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-50 transition-all">Cancel</a>
    </div>
    
    <div class="p-6">
        <?php if ($error): ?>
            <div class="flex items-start gap-3 p-4 bg-red-50 text-red-800 rounded-lg mb-6 border-l-4 border-red-500">
                <i class="fas fa-exclamation-circle text-xl mt-0.5"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <div class="bg-slate-50 p-5 rounded-lg mb-6 border border-slate-200">
            <div class="mb-3">
                <span class="text-xs text-slate-500 uppercase tracking-widest block mb-1">Patient</span>
                <div class="font-medium text-slate-800"><?php echo htmlspecialchars($record['patient_name']); ?></div>
            </div>
            <div>
                <span class="text-xs text-slate-500 uppercase tracking-widest block mb-1">Diagnosis Context</span>
                <div class="font-semibold text-primary-dark"><?php echo htmlspecialchars($record['diagnosis']); ?></div>
            </div>
        </div>
        
        <form method="POST" action="">
            <div class="mb-5">
                <label for="medication_name" class="block mb-2 font-medium text-sm text-slate-700">Medication Name</label>
                <input type="text" id="medication_name" name="medication_name" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="e.g., Amoxicillin" value="<?php echo htmlspecialchars($_POST['medication_name'] ?? ''); ?>">
            </div>
            
            <div class="mb-5">
                <label for="dosage" class="block mb-2 font-medium text-sm text-slate-700">Dosage</label>
                <input type="text" id="dosage" name="dosage" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="e.g., 500mg, 1 tablet" value="<?php echo htmlspecialchars($_POST['dosage'] ?? ''); ?>">
            </div>
            
            <div class="mb-6">
                <label for="instructions" class="block mb-2 font-medium text-sm text-slate-700">Patient Instructions (Optional)</label>
                <textarea id="instructions" name="instructions" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10 resize-y min-h-[120px]" rows="4" placeholder="e.g., Take twice daily after meals for 7 days."><?php echo htmlspecialchars($_POST['instructions'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light hover:shadow-lg transition-all duration-200">
                <i class="fas fa-pills"></i> Add Prescription
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
