<?php
/**
 * Header Include
 * Contains HTML head, navigation, and session-aware sidebar
 * Uses Tailwind CSS v4 CDN + custom overrides
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir  = basename(dirname($_SERVER['PHP_SELF']));
$isLoggedIn  = isset($_SESSION['user_id']);
$userRole    = $_SESSION['user_role'] ?? '';
$userName    = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="National Health Database System — Secure multi-role medical records platform">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' . APP_NAME : APP_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            DEFAULT: '#1e1b4b',
                            light: '#4338ca',
                            dark: '#0f0a3c',
                        },
                        secondary: {
                            DEFAULT: '#0d9488',
                            light: '#2dd4bf',
                            dark: '#0f766e',
                        },
                        role: {
                            admin: '#8b5cf6',
                            doctor: '#0ea5e9',
                            patient: '#10b981',
                        },
                        sidebar: '#10164e',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
</head>
<body class="font-sans bg-slate-50 text-slate-700 leading-relaxed overflow-x-hidden <?php echo $isLoggedIn ? 'has-sidebar' : ''; ?>">

<?php
    // Output session messages for Toast JS
    if (isset($_SESSION['success_msg'])) {
        echo '<input type="hidden" id="sessionFlashMsg" value="'.htmlspecialchars($_SESSION['success_msg']).'" data-type="success">';
        unset($_SESSION['success_msg']);
    } elseif (isset($_SESSION['error_msg'])) {
        echo '<input type="hidden" id="sessionFlashMsg" value="'.htmlspecialchars($_SESSION['error_msg']).'" data-type="error">';
        unset($_SESSION['error_msg']);
    }
?>

<?php if ($isLoggedIn): ?>
<!-- Sidebar Navigation -->
<aside class="sidebar-panel fixed top-0 left-0 w-64 h-screen glass-sidebar text-white flex flex-col z-50 transition-all duration-300 shadow-xl border-r border-white/10" id="sidebar">
    <div class="h-[70px] flex items-center justify-between px-6 bg-gradient-to-br from-white/5 to-transparent border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-teal-400 to-teal-600 rounded-xl flex items-center justify-center text-xl shadow-lg shadow-teal-500/30">
                <i class="fas fa-heartbeat"></i>
            </div>
            <div class="flex flex-col">
                <span class="font-bold text-xl tracking-wide">NHS</span>
                <span class="text-[0.7rem] opacity-70 uppercase tracking-widest">Health System</span>
            </div>
        </div>
        <button class="sidebar-toggle text-white/60 hover:text-white hidden md:block" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto py-6">
        <div class="mb-6">
            <span class="block px-6 text-xs uppercase tracking-widest text-white/40 mb-3 font-semibold">Main</span>
            <a href="<?php echo APP_URL; ?>/pages/dashboard.php" 
               class="flex items-center px-6 py-3 text-white/70 gap-4 border-l-[3px] border-transparent hover:text-white hover:bg-white/5 transition-all duration-200 <?php echo $currentPage === 'dashboard' ? 'nav-link-active !text-white' : ''; ?>" id="nav-dashboard">
                <i class="fas fa-th-large w-5 text-center text-lg"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <?php if ($userRole === 'admin'): ?>
        <div class="mb-6">
            <span class="block px-6 text-xs uppercase tracking-widest text-white/40 mb-3 font-semibold">Administration</span>
            <a href="<?php echo APP_URL; ?>/pages/admin/users.php" 
               class="flex items-center px-6 py-3 text-white/70 gap-4 border-l-[3px] border-transparent hover:text-white hover:bg-white/5 transition-all duration-200 <?php echo ($currentPage === 'users' || $currentPage === 'add_user') && $currentDir === 'admin' ? 'nav-link-active !text-white' : ''; ?>" id="nav-users">
                <i class="fas fa-users-cog w-5 text-center text-lg"></i>
                <span>User Management</span>
            </a>
        </div>

        <?php elseif ($userRole === 'doctor'): ?>
        <div class="mb-6">
            <span class="block px-6 text-xs uppercase tracking-widest text-white/40 mb-3 font-semibold">Medical</span>
            <a href="<?php echo APP_URL; ?>/pages/doctor/patients.php" 
               class="flex items-center px-6 py-3 text-white/70 gap-4 border-l-[3px] border-transparent hover:text-white hover:bg-white/5 transition-all duration-200 <?php echo $currentPage === 'patients' ? 'nav-link-active !text-white' : ''; ?>" id="nav-patients">
                <i class="fas fa-hospital-user w-5 text-center text-lg"></i>
                <span>My Patients</span>
            </a>
            <a href="<?php echo APP_URL; ?>/pages/doctor/add_record.php" 
               class="flex items-center px-6 py-3 text-white/70 gap-4 border-l-[3px] border-transparent hover:text-white hover:bg-white/5 transition-all duration-200 <?php echo $currentPage === 'add_record' && $currentDir === 'doctor' ? 'nav-link-active !text-white' : ''; ?>" id="nav-add-record">
                <i class="fas fa-file-medical w-5 text-center text-lg"></i>
                <span>New Record</span>
            </a>
        </div>

        <?php elseif ($userRole === 'patient'): ?>
        <div class="mb-6">
            <span class="block px-6 text-xs uppercase tracking-widest text-white/40 mb-3 font-semibold">My Health</span>
            <a href="<?php echo APP_URL; ?>/pages/patient/my_records.php" 
               class="flex items-center px-6 py-3 text-white/70 gap-4 border-l-[3px] border-transparent hover:text-white hover:bg-white/5 transition-all duration-200 <?php echo $currentPage === 'my_records' ? 'nav-link-active !text-white' : ''; ?>" id="nav-my-records">
                <i class="fas fa-notes-medical w-5 text-center text-lg"></i>
                <span>Medical Records</span>
            </a>
            <a href="<?php echo APP_URL; ?>/pages/patient/my_prescriptions.php" 
               class="flex items-center px-6 py-3 text-white/70 gap-4 border-l-[3px] border-transparent hover:text-white hover:bg-white/5 transition-all duration-200 <?php echo $currentPage === 'my_prescriptions' ? 'nav-link-active !text-white' : ''; ?>" id="nav-my-prescriptions">
                <i class="fas fa-prescription-bottle-medical w-5 text-center text-lg"></i>
                <span>Prescriptions</span>
            </a>
            <a href="<?php echo APP_URL; ?>/pages/patient/profile.php" 
               class="flex items-center px-6 py-3 text-white/70 gap-4 border-l-[3px] border-transparent hover:text-white hover:bg-white/5 transition-all duration-200 <?php echo $currentPage === 'profile' ? 'nav-link-active !text-white' : ''; ?>" id="nav-profile">
                <i class="fas fa-user-edit w-5 text-center text-lg"></i>
                <span>My Profile</span>
            </a>
        </div>
        <?php endif; ?>
    </nav>

    <div class="p-6 border-t border-white/10">
        <div class="flex items-center gap-4 mb-4 p-3 bg-black/20 rounded-lg">
            <div class="w-9 h-9 bg-primary-light rounded-full flex items-center justify-center text-white">
                <i class="fas fa-user"></i>
            </div>
            <div class="flex flex-col overflow-hidden">
                <span class="text-sm font-semibold whitespace-nowrap overflow-hidden text-ellipsis"><?php echo htmlspecialchars($userName); ?></span>
                <span class="text-xs text-secondary-light"><?php echo ucfirst(htmlspecialchars($userRole)); ?></span>
            </div>
        </div>
        <a href="<?php echo APP_URL; ?>/pages/logout.php" class="flex items-center justify-center gap-4 text-red-400 rounded-lg p-3 bg-red-500/10 hover:bg-red-500/20 hover:text-red-300 transition-all duration-200" id="nav-logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Main Content -->
<main class="main-panel w-full md:w-[calc(100%-16rem)] md:ml-64 transition-all duration-300 flex flex-col min-h-screen" id="mainContent">
    <!-- Top bar -->
    <header class="h-[70px] bg-white/80 backdrop-blur-md flex items-center justify-between px-8 shadow-sm sticky top-0 z-40 transition-all duration-300 border-b border-slate-200/50">
        <button class="md:hidden text-2xl text-slate-700 bg-transparent border-none cursor-pointer" id="mobileMenuBtn" aria-label="Open menu">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <h1 class="text-xl font-semibold text-primary-dark" id="page-title"><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard'; ?></h1>
        </div>
        <div class="flex items-center gap-4">
            <span>Hello, <strong><?php echo htmlspecialchars($userName); ?></strong></span>
            <?php
                $badgeColors = [
                    'admin'   => 'bg-violet-500/10 text-violet-500',
                    'doctor'  => 'bg-sky-500/10 text-sky-500',
                    'patient' => 'bg-emerald-500/10 text-emerald-500',
                ];
                $badgeClass = $badgeColors[$userRole] ?? 'bg-slate-100 text-slate-500';
            ?>
            <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wide <?php echo $badgeClass; ?>">
                <?php echo ucfirst(htmlspecialchars($userRole)); ?>
            </span>
        </div>
    </header>

    <div class="p-8 flex-1">
<?php else: ?>
<!-- Public content (login/register) -->
<main class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 to-indigo-100 p-8">
<?php endif; ?>
