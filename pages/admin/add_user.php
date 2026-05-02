<?php
/**
 * Admin - Add User
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('admin');
require_once __DIR__ . '/../../classes/Admin.php';

$admin = new Admin();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    // Admin can only add doctor or patient
    $role = $_POST['role'] ?? ''; 
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($phone)) $phone = null;
    
    $result = $admin->addUser($name, $email, $password, $role, $phone);
    
    if ($result['success']) {
        $_SESSION['success_msg'] = "User added successfully.";
        header("Location: users.php");
        exit;
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'Add New User';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden max-w-xl mx-auto">
    <div class="px-6 py-5 border-b border-slate-200 flex justify-between items-center bg-slate-50">
        <h2 class="text-lg font-semibold text-primary-dark">Add Doctor or Patient</h2>
        <a href="users.php" class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-50 transition-all">Cancel</a>
    </div>
    
    <div class="p-6">
        <?php if ($error): ?>
            <div class="flex items-start gap-3 p-4 bg-red-50 text-red-800 rounded-lg mb-6 border-l-4 border-red-500">
                <i class="fas fa-exclamation-circle text-xl mt-0.5"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-5">
                <label for="name" class="block mb-2 font-medium text-sm text-slate-700">Full Name</label>
                <input type="text" id="name" name="name" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="e.g., Dr. Sarah Smith" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            
            <div class="mb-5">
                <label for="email" class="block mb-2 font-medium text-sm text-slate-700">Email Address</label>
                <input type="email" id="email" name="email" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="email@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div class="mb-5">
                <label for="phone" class="block mb-2 font-medium text-sm text-slate-700">Phone Number (Optional)</label>
                <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" placeholder="+1 234 567 8900" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
            
            <div class="mb-5">
                <label for="role" class="block mb-2 font-medium text-sm text-slate-700">Role</label>
                <select id="role" name="role" class="tw-select w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required>
                    <option value="">Select role</option>
                    <option value="doctor" <?php echo (isset($_POST['role']) && $_POST['role'] === 'doctor') ? 'selected' : ''; ?>>Doctor</option>
                    <option value="patient" <?php echo (isset($_POST['role']) && $_POST['role'] === 'patient') ? 'selected' : ''; ?>>Patient</option>
                </select>
                <small class="block mt-1 text-xs text-slate-500">Note: Administrators cannot create other administrator accounts.</small>
            </div>
            
            <div class="mb-5">
                <label for="password" class="block mb-2 font-medium text-sm text-slate-700">Temporary Password</label>
                <input type="password" id="password" name="password" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="At least 6 characters" minlength="6">
            </div>
            
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light hover:shadow-lg transition-all duration-200 mt-4">
                <i class="fas fa-user-plus"></i> Create User Account
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
