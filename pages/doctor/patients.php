<?php
/**
 * Doctor - My Patients List
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('doctor');
require_once __DIR__ . '/../../classes/Doctor.php';

$doctor = new Doctor();
$doctorId = Auth::getUserId();
$search = $_GET['search'] ?? '';

// Fetch patients Assigned to this doctor
$patients = $doctor->getMyPatients($doctorId, $search);

$pageTitle = 'My Patients';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden animate-fade-in mt-6">
    <div class="px-6 py-5 border-b border-slate-200/50 flex justify-between items-center bg-white/50">
        <h2 class="text-xl font-bold text-primary-dark flex items-center gap-2">
            <i class="fas fa-hospital-user text-secondary"></i> Patient Directory
        </h2>
        <a href="add_record.php" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-light transition-all duration-200 shadow-sm">
            <i class="fas fa-plus"></i> New Record
        </a>
    </div>
    
    <div class="p-6">
        <form action="" method="GET" class="flex flex-col md:flex-row gap-4 mb-6">
            <div class="relative flex-1 group">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                    <i class="fas fa-search"></i>
                </div>
                <input type="text" name="search" class="w-full pl-11 pr-4 py-3 text-base border border-slate-200 rounded-xl bg-white/60 transition-all duration-300 focus:outline-none focus:border-secondary focus:bg-white focus:ring-4 focus:ring-secondary/10 shadow-sm" placeholder="Search patients by name or email..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-secondary text-white font-semibold rounded-xl hover:bg-secondary-light hover:shadow-lg transition-all duration-200">
                    Search
                </button>
                <?php if ($search): ?>
                    <a href="patients.php" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-700 font-semibold rounded-xl hover:bg-slate-50 hover:text-red-500 transition-all duration-200 shadow-sm">
                        Clear
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="overflow-x-auto rounded-xl border border-slate-200/50 shadow-sm">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50">Patient Name</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50">Email / Contact</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50">Associated Records</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50">Last Visit Date</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white/40">
                    <?php if (empty($patients)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center">
                                <div class="w-16 h-16 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <?php if ($search): ?>
                                    <p class="text-slate-500 font-medium">No patients found matching your search.</p>
                                <?php else: ?>
                                    <p class="text-slate-500 font-medium">You don't have any patients in your directory yet.</p>
                                    <a href="add_record.php" class="inline-block mt-3 text-primary font-semibold hover:text-primary-light transition-colors">Add your first medical record <i class="fas fa-arrow-right text-sm ml-1"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($patients as $patient): ?>
                            <tr class="hover:bg-white/80 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary/10 to-primary/5 flex items-center justify-center text-primary shadow-inner">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <span class="font-bold text-slate-800">
                                            <?php echo htmlspecialchars($patient['name']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-slate-600"><i class="fas fa-envelope-open text-slate-400 text-xs w-4"></i> <?php echo htmlspecialchars($patient['email']); ?></div>
                                    <?php if ($patient['phone']): ?>
                                        <div class="mt-1 text-sm text-slate-500"><i class="fas fa-phone text-slate-400 text-xs w-4"></i> <?php echo htmlspecialchars($patient['phone']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 border border-blue-200">
                                        <i class="fas fa-folder text-blue-400 mr-1"></i> <?php echo $patient['record_count']; ?> Records
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500 font-medium">
                                    <?php echo $patient['last_visit'] ? date('M j, Y', strtotime($patient['last_visit'])) : 'N/A'; ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="records.php?patient_id=<?php echo $patient['id']; ?>" class="inline-flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 hover:text-primary transition-all duration-200 shadow-sm">
                                        <i class="fas fa-notes-medical text-primary"></i> View Records
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
