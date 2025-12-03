<?php
/**
 * ========================================
 * FILE: student/index.php (Student Dashboard)
 * ========================================
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_login();

if (is_admin()) {
    redirect('../admin/index.php');
}

$user_id = get_user_id();

// Get statistics
$total_events_sql = "SELECT COUNT(*) as count FROM events WHERE status = 'upcoming'";
$total_events = db_fetch($total_events_sql)['count'];

$my_registrations_sql = "SELECT COUNT(*) as count FROM registrations WHERE user_id = ? AND status != 'cancelled'";
$my_registrations = db_fetch($my_registrations_sql, [$user_id])['count'];

// Get upcoming events
$upcoming_events_sql = "SELECT * FROM events WHERE status = 'upcoming' AND date >= CURDATE() ORDER BY date ASC LIMIT 6";
$upcoming_events = db_fetch_all($upcoming_events_sql);

$page_title = 'Dashboard';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-home"></i> Welcome, <?php echo get_user_name(); ?>!</h1>
    <p class="text-muted mb-0">Here's your event overview</p>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <h3><?php echo $total_events; ?></h3>
            <p><i class="fas fa-calendar"></i> Upcoming Events</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
            <h3><?php echo $my_registrations; ?></h3>
            <p><i class="fas fa-check-circle"></i> My Registrations</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Upcoming Events</h5>
    </div>
    <div class="card-body">
        <?php if ($upcoming_events): ?>
        <div class="row">
            <?php foreach ($upcoming_events as $event): ?>
                <?php $is_registered = is_registered($user_id, $event['event_id']); ?>
                <div class="col-md-6 mb-3">
                    <div class="card event-card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                            <p class="card-text"><?php echo truncate($event['description'], 100); ?></p>
                            <div class="event-detail">
                                <i class="fas fa-calendar"></i>
                                <span><?php echo format_date($event['date']); ?></span>
                            </div>
                            <div class="event-detail">
                                <i class="fas fa-clock"></i>
                                <span><?php echo format_time($event['time']); ?></span>
                            </div>
                            <div class="event-detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($event['venue']); ?></span>
                            </div>
                            <div class="mt-3">
                                <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm">
                                    View Details
                                </a>
                                <?php if ($is_registered): ?>
                                    <span class="badge bg-success">Registered</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-3">
            <a href="events.php" class="btn btn-outline-primary">View All Events</a>
        </div>
        <?php else: ?>
            <p class="text-muted text-center">No upcoming events at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
