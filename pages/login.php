<?php
/**
 * Login Page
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $user = new User();
    $result = $user->login($email, $password);
    
    if ($result['success']) {
        header("Location: " . APP_URL . "/pages/dashboard.php");
        exit;
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif']
                    },
                    colors: {
                        primary: { DEFAULT: '#1e1b4b', light: '#4f46e5', dark: '#0f0a3c' },
                        secondary: { DEFAULT: '#0d9488', light: '#2dd4bf' },
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans min-h-screen flex items-center justify-center bg-[url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center bg-fixed relative p-8">
    
    <!-- Background Overlay -->
    <div class="absolute inset-0 bg-primary-dark/60 backdrop-blur-sm z-0"></div>
    
    <!-- Toast Message Container -->
    <?php if ($error): ?>
        <input type="hidden" id="sessionFlashMsg" value="<?php echo htmlspecialchars($error); ?>" data-type="error">
    <?php endif; ?>

    <div class="glass-card rounded-2xl shadow-2xl w-full max-w-md overflow-hidden z-10 animate-fade-in border border-white/20">
        <div class="p-10 text-center border-b border-white/10">
            <div class="mb-4 inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-secondary-light to-secondary text-white shadow-lg shadow-teal-500/40">
                <i class="fas fa-heartbeat text-4xl"></i>
            </div>
            <h1 class="text-3xl font-display font-bold mb-2 text-primary-dark">Welcome Back</h1>
            <p class="text-slate-500 text-sm">Login to access the National Health System</p>
        </div>
        
        <div class="p-8 pt-6">
            <form method="POST" action="">
                <div class="mb-5 relative group">
                    <label for="email" class="block mb-2 font-medium text-sm text-slate-700">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-primary-light transition-colors">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <input type="email" id="email" name="email" class="w-full pl-11 pr-4 py-3 text-base border border-slate-200 rounded-xl bg-white/50 backdrop-blur-sm transition-all duration-300 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-4 focus:ring-primary-light/10" required autofocus placeholder="nurse@hospital.com">
                    </div>
                </div>
                
                <div class="mb-6 relative group">
                    <label for="password" class="block mb-2 font-medium text-sm text-slate-700">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-primary-light transition-colors">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" id="password" name="password" class="w-full pl-11 pr-4 py-3 text-base border border-slate-200 rounded-xl bg-white/50 backdrop-blur-sm transition-all duration-300 focus:outline-none focus:border-primary-light focus:bg-white focus:ring-4 focus:ring-primary-light/10" required placeholder="••••••••">
                    </div>
                </div>
                
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-3.5 bg-primary text-white font-semibold rounded-xl hover:bg-primary-light hover:-translate-y-0.5 hover:shadow-lg hover:shadow-primary-light/30 transition-all duration-300 mt-2">
                    <i class="fas fa-sign-in-alt"></i> Secure Login
                </button>
                
                <div class="text-center mt-6">
                    <p class="text-slate-500">Don't have an account? <a href="register.php" class="text-primary hover:text-primary-light transition-colors">Register here</a></p>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
