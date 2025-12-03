<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_login();

$user_id = get_user_id();

// Get all events
$sql = "SELECT * FROM events WHERE status = 'upcoming' ORDER BY date ASC";
$events = db_fetch_all($sql);

$page_title = 'All Events';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-calendar"></i> All Events</h1>
</div>

<div class="card">
    <div class="card-body">
        <?php if ($events): ?>
        <div class="row">
            <?php foreach ($events as $event): ?>
                <?php 
                $is_registered = is_registered($user_id, $event['event_id']);
                $reg_count = get_registration_count($event['event_id']);
                ?>

                <div class="col-md-6 mb-4">
                    <div class="card event-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                            </div>

                            <p class="card-text"><?php echo truncate($event['description'], 120); ?></p>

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

                            <div class="event-detail">
                                <i class="fas fa-users"></i>
                                <span><?php echo $reg_count; ?> participants registered</span>
                            </div>

                            <div class="mt-3 d-flex gap-2">
                                <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-info-circle"></i> Details
                                </a>

                                <?php if ($is_registered): ?>
                                    <button class="btn btn-success btn-sm" disabled>
                                        <i class="fas fa-check"></i> Registered
                                    </button>
                                <?php else: ?>
                                    <a href="register_event.php?id=<?php echo $event['event_id']; ?>"
                                       class="btn btn-outline-primary btn-sm"
                                       onclick="return confirm('Do you want to register for this event?')">
                                        <i class="fas fa-user-plus"></i> Register
                                    </a>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>

        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                <p class="text-muted">No events available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
