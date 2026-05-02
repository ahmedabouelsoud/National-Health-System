<?php
/**
 * Admin - User Management
 */
require_once __DIR__ . '/../../includes/auth_check.php';
Auth::requireRole('admin');
require_once __DIR__ . '/../../classes/Admin.php';

$admin = new Admin();
$search = $_GET['search'] ?? '';

// Handle pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Fetch users
$users = $admin->getUsers($search);
$totalUsers = count($users);
$totalPages = ceil($totalUsers / $limit);

// Slice array for pagination since we don't have limit in the base query
$paginatedUsers = array_slice($users, $offset, $limit);

$pageTitle = 'User Management';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="glass-card rounded-2xl shadow-sm border border-slate-200 overflow-hidden animate-fade-in mt-6">
    <div class="px-6 py-5 border-b border-slate-200/50 flex justify-between items-center bg-white/50">
        <h2 class="text-xl font-bold text-primary-dark flex items-center gap-2">
            <i class="fas fa-users-cog text-secondary"></i> System Users
        </h2>
        <a href="add_user.php" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-light hover:shadow-lg transition-all duration-200">
            <i class="fas fa-plus"></i> Add User
        </a>
    </div>
    
    <div class="p-6">
        <form action="" method="GET" class="flex flex-col md:flex-row gap-4 mb-6">
            <div class="relative flex-1 group">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 group-focus-within:text-primary transition-colors">
                    <i class="fas fa-search"></i>
                </div>
                <input type="text" name="search" class="w-full pl-11 pr-4 py-3 text-base border border-slate-200 rounded-xl bg-white/60 transition-all duration-300 focus:outline-none focus:border-secondary focus:bg-white focus:ring-4 focus:ring-secondary/10 shadow-sm" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-secondary text-white font-semibold rounded-xl hover:bg-secondary-light hover:shadow-lg transition-all duration-200">
                    Search
                </button>
                <?php if ($search): ?>
                    <a href="users.php" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-700 font-semibold rounded-xl hover:bg-slate-50 hover:text-red-500 transition-all duration-200 shadow-sm">
                        Clear
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <div class="overflow-x-auto rounded-xl border border-slate-200/50 shadow-sm">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50">Name</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50">Email</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50">Role</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50">Joined Date</th>
                        <th class="px-6 py-4 font-semibold border-b border-slate-200/50 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white/40">
                    <?php if (empty($paginatedUsers)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center">
                                <div class="w-16 h-16 bg-slate-100 text-slate-300 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">
                                    <i class="fas fa-users-slash"></i>
                                </div>
                                <p class="text-slate-500 font-medium">No users found.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($paginatedUsers as $user): ?>
                            <tr class="hover:bg-white/80 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary/10 to-primary/5 flex items-center justify-center text-primary shadow-inner">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <span class="font-bold text-slate-800"><?php echo htmlspecialchars($user['name']); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td class="px-6 py-4">
                                    <?php
                                        $roleColors = [
                                            'admin' => 'bg-violet-100 text-violet-700 border-violet-200',
                                            'doctor' => 'bg-sky-100 text-sky-700 border-sky-200',
                                            'patient' => 'bg-emerald-100 text-emerald-700 border-emerald-200'
                                        ];
                                        $colorClass = $roleColors[$user['role']] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                                    ?>
                                    <span class="px-3 py-1 text-xs font-semibold uppercase tracking-wide rounded-full border <?php echo $colorClass; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500 font-medium"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <?php if ($user['id'] != Auth::getUserId()): ?>
                                            <form action="delete_user.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-red-400 hover:bg-red-50 hover:text-red-600 transition-colors" title="Delete User">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="px-3 py-1 bg-slate-100 text-slate-400 rounded-lg text-xs font-semibold">You</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination controls -->
        <?php if ($totalPages > 1): ?>
            <div class="flex flex-col sm:flex-row justify-between items-center mt-6 pt-6 border-t border-slate-200/50 gap-4">
                <div class="text-sm text-slate-500 font-medium">
                    Showing <span class="text-slate-800"><?php echo $offset + 1; ?></span> to <span class="text-slate-800"><?php echo min($offset + $limit, $totalUsers); ?></span> of <span class="text-slate-800"><?php echo $totalUsers; ?></span> users
                </div>
                <div class="flex gap-2">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition-all duration-200 shadow-sm">
                            <i class="fas fa-chevron-left mr-1"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition-all duration-200 shadow-sm">
                            Next <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
