<?php
/**
 * Doctor - Edit Medical Record
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('doctor');
require_once __DIR__ . '/../../classes/Doctor.php';

if (!isset($_GET['id'])) {
    header("Location: patients.php");
    exit;
}

$recordId = (int)$_GET['id'];
$doctorId = Auth::getUserId();
$doctor = new Doctor();

// Verify ownership and fetch record
$record = $doctor->getRecordById($doctorId, $recordId);

if (!$record) {
    die("Record not found or you do not have permission to edit it.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    
    if (empty($notes)) $notes = null;
    
    $result = $doctor->updateDiagnosis($doctorId, $recordId, $diagnosis, $notes);
    
    if ($result['success']) {
        $_SESSION['success_msg'] = "Medical record updated successfully.";
        header("Location: records.php?patient_id=" . $record['patient_id']);
        exit;
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'Edit Medical Record';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl mx-auto">
    <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50">
        <h2 class="text-lg font-semibold text-primary-dark">Edit Consultation Record</h2>
        <a href="records.php?patient_id=<?php echo $record['patient_id']; ?>" class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-50 transition-all">Cancel</a>
    </div>
    
    <div class="p-6">
        <?php if ($error): ?>
            <div class="flex items-start gap-3 p-4 bg-red-50 text-red-800 rounded-lg mb-6 border-l-4 border-red-500">
                <i class="fas fa-exclamation-circle text-xl mt-0.5"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <div class="bg-slate-50 px-6 py-4 rounded-lg mb-6 flex gap-8 border border-slate-200">
            <div>
                <span class="text-xs text-slate-500 uppercase">Patient</span>
                <div class="font-semibold text-primary-dark"><?php echo htmlspecialchars($record['patient_name']); ?></div>
            </div>
            <div>
                <span class="text-xs text-slate-500 uppercase">Visit Date</span>
                <div class="font-semibold text-primary-dark"><?php echo date('F j, Y', strtotime($record['visit_date'])); ?></div>
            </div>
        </div>
        
        <form method="POST" action="">
            <div class="mb-5">
                <label for="diagnosis" class="block mb-2 font-medium text-sm text-slate-700">Diagnosis</label>
                <input type="text" id="diagnosis" name="diagnosis" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required value="<?php echo htmlspecialchars($_POST['diagnosis'] ?? $record['diagnosis']); ?>">
            </div>
            
            <div class="mb-5">
                <label for="notes" class="block mb-2 font-medium text-sm text-slate-700">Clinical Notes</label>
                <textarea id="notes" name="notes" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10 resize-y min-h-[120px]" rows="8"><?php echo htmlspecialchars($_POST['notes'] ?? $record['notes'] ?? ''); ?></textarea>
            </div>
            
            <div class="text-right mt-6 pt-6 border-t border-slate-200">
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light hover:shadow-lg transition-all duration-200">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
