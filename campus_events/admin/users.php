<?php
/**
 * Campus Event Management System
 * Manage Users
 * File: admin/users.php
 * Location: C:\xampp\htdocs\campus_events\admin\users.php
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_admin();

// Get filter parameters
$role_filter = $_GET['role'] ?? '';
$department_filter = $_GET['department'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$sql = "SELECT u.*, 
        (SELECT COUNT(*) FROM registrations WHERE user_id = u.user_id) as total_registrations
        FROM users u WHERE 1=1";
$params = [];

if ($role_filter) {
    $sql .= " AND u.role = ?";
    $params[] = $role_filter;
}

if ($department_filter) {
    $sql .= " AND u.department = ?";
    $params[] = $department_filter;
}

if ($search) {
    $sql .= " AND (u.name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY u.created_at DESC";

$users = db_fetch_all($sql, $params);

// Get departments for filter
$departments_sql = "SELECT DISTINCT department FROM users WHERE department IS NOT NULL ORDER BY department";
$departments = db_fetch_all($departments_sql);

// Get statistics
$total_students = count(array_filter($users, fn($u) => $u['role'] === 'student'));
$total_admins = count(array_filter($users, fn($u) => $u['role'] === 'admin'));

$page_title = 'Manage Users';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-users"></i> Manage Users</h1>
    <p class="text-muted mb-0">View and manage all registered users</p>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <h3><?php echo count($users); ?></h3>
            <p><i class="fas fa-users"></i> Total Users</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
            <h3><?php echo $total_students; ?></h3>
            <p><i class="fas fa-user-graduate"></i> Students</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
            <h3><?php echo $total_admins; ?></h3>
            <p><i class="fas fa-user-shield"></i> Administrators</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" class="form-control" name="search" 
                       placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Role</label>
                <select class="form-select" name="role">
                    <option value="">All Roles</option>
                    <option value="student" <?php echo $role_filter === 'student' ? 'selected' : ''; ?>>Student</option>
                    <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Department</label>
                <select class="form-select" name="department">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo htmlspecialchars($dept['department']); ?>" 
                                <?php echo $department_filter === $dept['department'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dept['department']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card">
    <div class="card-body">
        <?php if ($users): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="20%">Name</th>
                        <th width="20%">Email</th>
                        <th width="10%">Role</th>
                        <th width="15%">Department</th>
                        <th width="12%">Phone</th>
                        <th width="10%">Events</th>
                        <th width="8%">Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['user_id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-primary text-white me-2" 
                                     style="width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                </div>
                            </div>
                        </td>
                        <td>
                            <i class="fas fa-envelope text-muted"></i>
                            <?php echo htmlspecialchars($user['email']); ?>
                        </td>
                        <td>
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="badge bg-danger">
                                    <i class="fas fa-user-shield"></i> Admin
                                </span>
                            <?php else: ?>
                                <span class="badge bg-primary">
                                    <i class="fas fa-user-graduate"></i> Student
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['department']): ?>
                                <i class="fas fa-building text-muted"></i>
                                <?php echo htmlspecialchars($user['department']); ?>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['phone']): ?>
                                <i class="fas fa-phone text-muted"></i>
                                <?php echo htmlspecialchars($user['phone']); ?>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($user['role'] === 'student'): ?>
                                <span class="badge bg-info">
                                    <?php echo $user['total_registrations']; ?> event(s)
                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small class="text-muted">
                                <?php echo format_date($user['created_at'], 'M d, Y'); ?>
                            </small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <p class="text-muted">
                <i class="fas fa-info-circle"></i> 
                Showing <?php echo count($users); ?> user(s)
            </p>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-users-slash fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No users found</h4>
            <p class="text-muted">
                <?php if ($search || $role_filter || $department_filter): ?>
                    Try adjusting your filters or <a href="users.php">clear filters</a>
                <?php else: ?>
                    No users registered yet
                <?php endif; ?>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Department Statistics -->
<?php if ($users): ?>
<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Department Distribution</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <?php
            // Count users by department
            $dept_counts = [];
            foreach ($users as $user) {
                if ($user['department'] && $user['role'] === 'student') {
                    if (!isset($dept_counts[$user['department']])) {
                        $dept_counts[$user['department']] = 0;
                    }
                    $dept_counts[$user['department']]++;
                }
            }
            arsort($dept_counts);
            ?>
            <?php foreach ($dept_counts as $dept => $count): ?>
            <div class="col-md-3 mb-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h3 class="text-primary"><?php echo $count; ?></h3>
                        <p class="mb-0 text-muted"><?php echo htmlspecialchars($dept); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>