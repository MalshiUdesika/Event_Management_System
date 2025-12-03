<?php
/**
 * Campus Event Management System
 * Admin Dashboard
 * File: admin/index.php
 * Location: C:\xampp\htdocs\campus_events\admin\index.php
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Start session and check authentication
init_session();
require_admin();

$user_id = get_user_id();

// Get statistics
$total_users_sql = "SELECT COUNT(*) as count FROM users WHERE role = 'student'";
$total_users = db_fetch($total_users_sql)['count'];

$total_events_sql = "SELECT COUNT(*) as count FROM events";
$total_events = db_fetch($total_events_sql)['count'];

$upcoming_events_sql = "SELECT COUNT(*) as count FROM events WHERE status = 'upcoming'";
$upcoming_events = db_fetch($upcoming_events_sql)['count'];

$total_registrations_sql = "SELECT COUNT(*) as count FROM registrations WHERE status != 'cancelled'";
$total_registrations = db_fetch($total_registrations_sql)['count'];

// Get recent events
$recent_events_sql = "SELECT * FROM events ORDER BY created_at DESC LIMIT 5";
$recent_events = db_fetch_all($recent_events_sql);

// Get recent registrations
$recent_registrations_sql = "SELECT r.*, u.name as user_name, e.event_name 
                             FROM registrations r 
                             JOIN users u ON r.user_id = u.user_id 
                             JOIN events e ON r.event_id = e.event_id 
                             ORDER BY r.reg_date DESC LIMIT 5";
$recent_registrations = db_fetch_all($recent_registrations_sql);

$page_title = 'Admin Dashboard';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
    <p class="text-muted mb-0">Welcome back, <?php echo get_user_name(); ?>!</p>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <h3><?php echo $total_users; ?></h3>
            <p><i class="fas fa-users"></i> Total Students</p>
            <small class="text-white-50">Registered Users</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
            <h3><?php echo $total_events; ?></h3>
            <p><i class="fas fa-calendar"></i> Total Events</p>
            <small class="text-white-50">All Time</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
            <h3><?php echo $upcoming_events; ?></h3>
            <p><i class="fas fa-calendar-check"></i> Upcoming Events</p>
            <small class="text-white-50">Active</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <h3><?php echo $total_registrations; ?></h3>
            <p><i class="fas fa-user-check"></i> Total Registrations</p>
            <small class="text-white-50">All Events</small>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Events -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Recent Events</h5>
                <a href="events.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if ($recent_events): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Participants</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_events as $event): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($event['event_name']); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo htmlspecialchars($event['category']); ?></small>
                                </td>
                                <td>
                                    <?php echo format_date($event['date']); ?>
                                    <br>
                                    <small class="text-muted"><?php echo format_time($event['time']); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $event['status'] === 'upcoming' ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($event['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?php echo get_registration_count($event['event_id']); ?></strong>
                                    <?php if ($event['max_participants']): ?>
                                        / <?php echo $event['max_participants']; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="view_participants.php?id=<?php echo $event['event_id']; ?>" 
                                           class="btn btn-info" title="View Participants">
                                            <i class="fas fa-users"></i>
                                        </a>
                                        <a href="edit_event.php?id=<?php echo $event['event_id']; ?>" 
                                           class="btn btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-3">
                    <p class="text-muted">No events yet</p>
                    <a href="add_event.php" class="btn btn-primary">Create First Event</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Registrations -->
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-user-plus"></i> Recent Registrations</h5>
            </div>
            <div class="card-body">
                <?php if ($recent_registrations): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Event</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_registrations as $reg): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($reg['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($reg['event_name']); ?></td>
                                <td><?php echo time_ago($reg['reg_date']); ?></td>
                                <td><span class="badge bg-success"><?php echo ucfirst($reg['status']); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-muted text-center">No registrations yet</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions Sidebar -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-tasks"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="add_event.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Event
                    </a>
                    <a href="events.php" class="btn btn-outline-primary">
                        <i class="fas fa-calendar"></i> Manage Events
                    </a>
                    <a href="users.php" class="btn btn-outline-primary">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> System Info</h5>
            </div>
            <div class="card-body">
                <p><strong>Server Time:</strong><br><?php echo date('F d, Y h:i A'); ?></p>
                <p><strong>Database:</strong><br><?php echo DB_NAME; ?></p>
                <p><strong>PHP Version:</strong><br><?php echo phpversion(); ?></p>
                <hr>
                <p class="text-muted mb-0"><small>Last login: <?php echo time_ago(date('Y-m-d H:i:s')); ?></small></p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>