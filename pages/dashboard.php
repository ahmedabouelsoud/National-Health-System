<?php
/**
 * Dashboard Page (Role-Aware)
 * Shows different statistics and recent activity based on user role
 */

require_once __DIR__ . '/../includes/auth_check.php';
Auth::requireLogin();

$role = Auth::getUserRole();
$userId = Auth::getUserId();
$stats = [];

// Fetch role-specific stats
if ($role === 'admin') {
    require_once __DIR__ . '/../classes/Admin.php';
    $admin = new Admin();
    $stats = $admin->getDashboardStats();
} elseif ($role === 'doctor') {
    require_once __DIR__ . '/../classes/Doctor.php';
    $doctor = new Doctor();
    $stats = $doctor->getDashboardStats($userId);
} elseif ($role === 'patient') {
    require_once __DIR__ . '/../classes/Patient.php';
    $patient = new Patient();
    $stats = $patient->getDashboardStats($userId);
}

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Admin Dashboard -->
<?php if ($role === 'admin'): ?>
    <!-- Pass PHP data to JS for charts -->
    <script>
        const adminStats = {
            doctors: <?php echo $stats['users_by_role']['doctor'] ?? 0; ?>,
            patients: <?php echo $stats['users_by_role']['patient'] ?? 0; ?>
        };
    </script>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-100">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-violet-500/10 text-violet-500">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">Total Users</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['total_users'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-200">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-sky-500/10 text-sky-500">
                <i class="fas fa-user-md"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">Doctors</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['users_by_role']['doctor'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-300">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-emerald-500/10 text-emerald-500">
                <i class="fas fa-user-injured"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">Patients</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['users_by_role']['patient'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-300">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-amber-500/10 text-amber-500">
                <i class="fas fa-file-medical"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">Medical Records</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['total_records'] ?? 0; ?></div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Chart Section -->
        <div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden lg:col-span-1 flex flex-col animate-fade-in delay-300">
            <div class="px-6 py-5 border-b border-slate-200/50 flex justify-between items-center bg-white/50">
                <h2 class="text-lg font-semibold text-primary-dark">User Distribution</h2>
            </div>
            <div class="p-6 flex-1 flex items-center justify-center">
                <div class="relative h-64 w-full">
                    <canvas id="adminUserChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Records Section -->
        <div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden lg:col-span-2 animate-fade-in delay-300">
        <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50">
            <h2 class="text-lg font-semibold text-primary-dark">Recent Medical Records</h2>
        </div>
        <div class="p-6">
            <?php if (empty($stats['recent_records'])): ?>
                <p class="text-slate-500 text-center py-4">No medical records found in the system yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-200">Date</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-200">Patient</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-200">Doctor</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-200">Diagnosis</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['recent_records'] as $record): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 border-b border-slate-100"><?php echo date('M j, Y', strtotime($record['visit_date'])); ?></td>
                                    <td class="px-6 py-4 border-b border-slate-100">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 bg-primary-light rounded-full flex items-center justify-center text-white text-[10px]">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <?php echo htmlspecialchars($record['patient_name']); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 border-b border-slate-100">Dr. <?php echo htmlspecialchars($record['doctor_name']); ?></td>
                                    <td class="px-6 py-4 border-b border-slate-100"><?php echo htmlspecialchars(substr($record['diagnosis'], 0, 50)) . (strlen($record['diagnosis']) > 50 ? '...' : ''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

<!-- Doctor Dashboard -->
<?php elseif ($role === 'doctor'): ?>
    <script>
        const doctorStats = {
            patients: <?php echo $stats['patient_count'] ?? 0; ?>,
            records: <?php echo $stats['record_count'] ?? 0; ?>,
            prescriptions: <?php echo $stats['prescription_count'] ?? 0; ?>
        };
    </script>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-100">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-emerald-500/10 text-emerald-500">
                <i class="fas fa-hospital-user"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">My Patients</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['patient_count'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-200">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-amber-500/10 text-amber-500">
                <i class="fas fa-notes-medical"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">Records Created</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['record_count'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-300">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-blue-500/10 text-blue-500">
                <i class="fas fa-prescription-bottle-alt"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">Prescriptions Written</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['prescription_count'] ?? 0; ?></div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Activity Chart -->
        <div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden lg:col-span-1 animate-fade-in delay-300">
            <div class="px-6 py-5 border-b border-slate-200/50 flex justify-between items-center bg-white/50">
                <h2 class="text-lg font-semibold text-primary-dark">My Activity Summary</h2>
            </div>
            <div class="p-6 flex-1 flex items-center justify-center">
                <div class="relative h-64 w-full">
                    <canvas id="doctorActivityChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Records -->
        <div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden lg:col-span-2 animate-fade-in delay-300">
        <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50">
            <h2 class="text-lg font-semibold text-primary-dark">Recent Consultations</h2>
            <a href="doctor/add_record.php" class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-light transition-all duration-200">
                <i class="fas fa-plus"></i> New Record
            </a>
        </div>
        <div class="p-6">
            <?php if (empty($stats['recent_records'])): ?>
                <div class="text-center py-8">
                    <p class="text-slate-500 mb-4">You haven't created any medical records yet.</p>
                    <a href="doctor/add_record.php" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 transition-all">Create First Record</a>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-200">Date</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-200">Patient</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-200">Diagnosis</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-slate-500 uppercase tracking-wide bg-slate-50 border-b border-slate-200">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['recent_records'] as $record): ?>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 border-b border-slate-100"><?php echo date('M j, Y', strtotime($record['visit_date'])); ?></td>
                                    <td class="px-6 py-4 border-b border-slate-100">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 bg-primary-light rounded-full flex items-center justify-center text-white text-[10px]">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <?php echo htmlspecialchars($record['patient_name']); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 border-b border-slate-100"><?php echo htmlspecialchars(substr($record['diagnosis'], 0, 50)) . (strlen($record['diagnosis']) > 50 ? '...' : ''); ?></td>
                                    <td class="px-6 py-4 border-b border-slate-100">
                                        <a href="doctor/records.php?patient_id=<?php echo $record['patient_id']; ?>" class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-50 transition-all">
                                            <i class="fas fa-folder-open"></i> Open
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

<!-- Patient Dashboard -->
<?php elseif ($role === 'patient'): ?>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-100">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-amber-500/10 text-amber-500">
                <i class="fas fa-file-medical-alt"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">My Records</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['record_count'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-200">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-blue-500/10 text-blue-500">
                <i class="fas fa-pills"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">My Prescriptions</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['prescription_count'] ?? 0; ?></div>
            </div>
        </div>
        
        <div class="stat-card-hover glass-card rounded-2xl p-6 flex items-center gap-5 shadow-sm animate-fade-in delay-300">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center text-2xl bg-sky-500/10 text-sky-500">
                <i class="fas fa-user-md"></i>
            </div>
            <div>
                <div class="text-sm text-slate-500 font-medium mb-1">My Doctors</div>
                <div class="text-3xl font-bold text-slate-800"><?php echo $stats['doctor_count'] ?? 0; ?></div>
            </div>
        </div>
    </div>
    
    <div class="flex flex-wrap gap-6 animate-fade-in delay-300">
        <!-- Recent Records half width -->
        <div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex-1 min-w-[300px]">
            <div class="px-6 py-5 border-b border-slate-200/50 flex justify-between items-center bg-white/50">
                <h2 class="text-lg font-semibold text-primary-dark">Recent Visits</h2>
                <a href="patient/my_records.php" class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-50 transition-all bg-white/80">View Timeline</a>
            </div>
            <div>
                <?php if (empty($stats['recent_records'])): ?>
                    <div class="text-center py-10 px-4">
                        <div class="w-16 h-16 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <p class="text-slate-500 font-medium">No medical records found.</p>
                    </div>
                <?php else: ?>
                    <ul class="divide-y divide-slate-100">
                        <?php foreach ($stats['recent_records'] as $record): ?>
                            <li class="px-6 py-4 flex justify-between items-center hover:bg-slate-50/50 transition-colors">
                                <div>
                                    <div class="font-semibold text-slate-800 mb-1">
                                        <?php echo date('M j, Y', strtotime($record['visit_date'])); ?> 
                                        <span class="text-slate-400 mx-1">—</span> Dr. <?php echo htmlspecialchars($record['doctor_name']); ?>
                                    </div>
                                    <div class="text-sm text-slate-500">
                                        <?php echo htmlspecialchars(substr($record['diagnosis'], 0, 50)) . (strlen($record['diagnosis']) > 50 ? '...' : ''); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Prescriptions half width -->
        <div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden flex-1 min-w-[300px]">
            <div class="px-6 py-5 border-b border-slate-200/50 flex justify-between items-center bg-white/50">
                <h2 class="text-lg font-semibold text-primary-dark">Active Prescriptions</h2>
                <a href="patient/my_prescriptions.php" class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-50 transition-all bg-white/80">View All</a>
            </div>
            <div>
                <?php if (empty($stats['recent_prescriptions'])): ?>
                    <div class="text-center py-10 px-4">
                        <div class="w-16 h-16 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">
                            <i class="fas fa-prescription"></i>
                        </div>
                        <p class="text-slate-500 font-medium">No recent prescriptions.</p>
                    </div>
                <?php else: ?>
                    <ul class="divide-y divide-slate-100">
                        <?php foreach ($stats['recent_prescriptions'] as $rx): ?>
                            <li class="px-6 py-4 flex items-start gap-4 hover:bg-slate-50 transition-colors">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg bg-blue-500/10 text-blue-500 flex-shrink-0">
                                    <i class="fas fa-pills"></i>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-800 mb-1">
                                        <?php echo htmlspecialchars($rx['medication_name']); ?>
                                    </div>
                                    <div class="text-sm font-medium text-primary mb-1">
                                        <?php echo htmlspecialchars($rx['dosage']); ?>
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        Prescribed by Dr. <?php echo htmlspecialchars($rx['doctor_name']); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </div>
<?php endif; ?>

<!-- Chart Rendering Logic -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Shared Chart Config
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#64748b';
    
    // Admin Chart
    if (document.getElementById('adminUserChart') && typeof adminStats !== 'undefined') {
        const ctx = document.getElementById('adminUserChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Doctors', 'Patients'],
                datasets: [{
                    data: [adminStats.doctors, adminStats.patients],
                    backgroundColor: ['#0ea5e9', '#10b981'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // Doctor Chart
    if (document.getElementById('doctorActivityChart') && typeof doctorStats !== 'undefined') {
        const ctx = document.getElementById('doctorActivityChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Patients', 'Records', 'Prescriptions'],
                datasets: [{
                    label: 'Total Count',
                    data: [doctorStats.patients, doctorStats.records, doctorStats.prescriptions],
                    backgroundColor: ['#10b981', '#f59e0b', '#3b82f6'],
                    borderRadius: 6,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#e2e8f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
