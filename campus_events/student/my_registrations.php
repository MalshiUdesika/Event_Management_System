<?php
/**
 * ========================================
 * FILE: student/my_registrations.php (View Registered Events)
 * ========================================
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_login();

$user_id = get_user_id();

$sql = "SELECT e.*, r.reg_date, r.status as reg_status 
        FROM registrations r 
        JOIN events e ON r.event_id = e.event_id 
        WHERE r.user_id = ? AND r.status != 'cancelled' 
        ORDER BY e.date ASC";

$registrations = db_fetch_all($sql, [$user_id]);

$page_title = 'My Registrations';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-check-circle"></i> My Event Registrations</h1>
</div>

<div class="card">
    <div class="card-body">

        <?php if ($registrations): ?>
        <div class="row">

            <?php foreach ($registrations as $reg): ?>
                <div class="col-md-6 mb-4">
                    <div class="card event-card h-100">
                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0"><?php echo htmlspecialchars($reg['event_name']); ?></h5>
                                <span class="badge bg-success">Registered</span>
                            </div>

                            <p class="card-text"><?php echo truncate($reg['description'], 100); ?></p>

                            <div class="event-detail">
                                <i class="fas fa-calendar"></i>
                                <span><?php echo format_date($reg['date']); ?></span>
                            </div>

                            <div class="event-detail">
                                <i class="fas fa-clock"></i>
                                <span><?php echo format_time($reg['time']); ?></span>
                            </div>

                            <div class="event-detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($reg['venue']); ?></span>
                            </div>

                            <div class="event-detail">
                                <i class="fas fa-check-circle"></i>
                                <span>Registered: <?php echo time_ago($reg['reg_date']); ?></span>
                            </div>

                            <div class="mt-3">
                                <a href="event_details.php?id=<?php echo $reg['event_id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-info-circle"></i> View Details
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>

        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No registrations yet</h4>
                <p class="text-muted">Start exploring and register for events!</p>

                <a href="events.php" class="btn btn-primary mt-3">
                    <i class="fas fa-calendar"></i> Browse Events
                </a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
