<?php
/**
 * User  Editor (Accessible to anyone, but tailored for Patients here)
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireLogin();
require_once __DIR__ . '/../../classes/User.php';

$userObj = new User();
$userId = Auth::getUserId();

$user = $userObj->findById($userId);

if (!$user) {
    die("User not found.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    
    if (empty($phone)) $phone = null;
    if (empty($newPassword)) $newPassword = null;
    
    $result = $userObj->updateProfile($userId, $name, $email, $phone, $newPassword);
    
    if ($result['success']) {
        $success = " updated successfully.";
        // Refresh data
        $user = $userObj->findById($userId);
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'My ';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden max-w-xl mx-auto">
    <div class="-gradient text-white p-8 text-center">
        <div class="w-20 h-20 text-3xl mx-auto mb-4 bg-white/20 border-4 border-white/50 rounded-full flex items-center justify-center">
            <i class="fas fa-user"></i>
        </div>
        <h2 class="text-2xl font-bold text-white mb-2"><?php echo htmlspecialchars($user['name']); ?></h2>
        <span class="inline-block px-3 py-1 bg-white/20 text-white rounded-full text-sm font-semibold tracking-wide">
            <?php echo ucfirst($user['role']); ?>
        </span>
    </div>
    
    <div class="p-8">
        <?php if ($error): ?>
            <div class="flex items-start gap-3 p-4 bg-red-50 text-red-800 rounded-lg mb-6 border-l-4 border-red-500">
                <i class="fas fa-exclamation-circle text-xl mt-0.5"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="flex items-start gap-3 p-4 bg-emerald-50 text-emerald-800 rounded-lg mb-6 border-l-4 border-emerald-500">
                <i class="fas fa-check-circle text-xl mt-0.5"></i>
                <span><?php echo htmlspecialchars($success); ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="text-sm text-primary font-bold tracking-widest uppercase mb-6 pb-2 border-b border-slate-200">Personal Information</div>
            
            <div class="mb-5">
                <label for="name" class="block mb-2 font-medium text-sm text-slate-700">Full Name</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" id="name" name="name" class="w-full pl-11 pr-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required value="<?php echo htmlspecialchars($_POST['name'] ?? $user['name']); ?>">
                </div>
            </div>
            
            <div class="mb-5">
                <label for="email" class="block mb-2 font-medium text-sm text-slate-700">Email Address</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="email" id="email" name="email" class="w-full pl-11 pr-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']); ?>">
                </div>
            </div>
            
            <div class="mb-5">
                <label for="phone" class="block mb-2 font-medium text-sm text-slate-700">Phone Number</label>
                <div class="relative">
                    <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="tel" id="phone" name="phone" class="w-full pl-11 pr-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" value="<?php echo htmlspecialchars($_POST['phone'] ?? $user['phone'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="text-sm text-primary font-bold tracking-widest uppercase mt-8 mb-4 pb-2 border-b border-slate-200">Change Password</div>
            <p class="text-slate-500 text-sm mb-5">Leave this blank if you do not wish to change your password.</p>
            
            <div class="mb-6">
                <label for="new_password" class="block mb-2 font-medium text-sm text-slate-700">New Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="password" id="new_password" name="new_password" class="w-full pl-11 pr-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" minlength="6" placeholder="Enter new password">
                </div>
            </div>
            
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light hover:shadow-lg transition-all duration-200 mt-6">
                <i class="fas fa-save"></i> Save  Changes
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
