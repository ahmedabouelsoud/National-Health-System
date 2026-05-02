<?php
/**
 * Registration Page
 */
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/User.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: " . APP_URL . "/pages/dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    // Only allow patient/doctor self-registration; admin accounts are created by existing admins only
    $role = $_POST['role'] ?? '';
    
    // Security: block admin registration from public form
    if ($role === 'admin') {
        $error = 'Admin accounts cannot be created through self-registration.';
    }
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($phone)) $phone = null;
    
    if (empty($error)) {
        $user = new User();
        $result = $user->register($name, $email, $password, $role, $phone);
        
        if ($result['success']) {
            $success = "Registration successful. You can now login.";
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Register';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: { DEFAULT: '#1e1b4b', light: '#4338ca', dark: '#0f0a3c' },
                        secondary: { DEFAULT: '#0d9488', light: '#2dd4bf' },
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
</head>
<body class="font-sans min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 to-indigo-100 p-8">
    
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
        <div class="bg-gradient-to-br from-primary to-primary-light text-white py-10 px-8 text-center">
            <div class="mb-4">
                <i class="fas fa-user-plus text-5xl text-secondary-light"></i>
            </div>
            <h1 class="text-2xl font-bold mb-2">Create Account</h1>
            <p class="text-white/80 text-sm">Join the National Health System</p>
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
                <div class="text-center mt-4">
                    <a href="login.php" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light transition-all duration-200">Go to Login</a>
                </div>
            <?php else: ?>
            
            <form method="POST" action="" id="registerForm">
                <div class="mb-5">
                    <label for="name" class="block mb-2 font-medium text-sm text-slate-700">Full Name</label>
                    <input type="text" id="name" name="name" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="John Doe">
                </div>
                
                <div class="mb-5">
                    <label for="email" class="block mb-2 font-medium text-sm text-slate-700">Email Address</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="john@example.com">
                </div>
                
                <div class="mb-5">
                    <label for="phone" class="block mb-2 font-medium text-sm text-slate-700">Phone Number (Optional)</label>
                    <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" placeholder="+1 234 567 8900">
                </div>
                
                <div class="mb-5">
                    <label for="role" class="block mb-2 font-medium text-sm text-slate-700">I am a...</label>
                    <select id="role" name="role" class="tw-select w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required>
                        <option value="">Select your role</option>
                        <option value="patient">Patient</option>
                        <option value="doctor">Doctor</option>
                    </select>
                </div>
                
                <div class="mb-5">
                    <label for="password" class="block mb-2 font-medium text-sm text-slate-700">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="At least 6 characters" minlength="6">
                </div>
                
                <div class="mb-5">
                    <label for="confirm_password" class="block mb-2 font-medium text-sm text-slate-700">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="w-full px-4 py-3 text-base border border-slate-200 rounded-lg bg-slate-50 transition-all duration-200 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-2 focus:ring-primary-light/10" required placeholder="Repeat password" minlength="6">
                </div>
                
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-primary-light hover:shadow-lg transition-all duration-200 mt-4">
                    <i class="fas fa-user-plus"></i> Register
                </button>
                
                <div class="text-center mt-6">
                    <p class="text-slate-500">Already have an account? <a href="login.php" class="text-primary hover:text-primary-light transition-colors">Login here</a></p>
                </div>
            </form>
            
            <?php endif; ?>
        </div>
    </div>

    <script src="<?php echo APP_URL; ?>/assets/js/app.js"></script>
</body>
</html>
