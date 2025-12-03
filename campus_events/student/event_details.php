<?php
/**
 * ========================================
 * FILE: student/event_details.php (Single Event View)
 * ========================================
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_login();

$event_id = $_GET['id'] ?? 0;
$user_id = get_user_id();

$event = get_event_by_id($event_id);

if (!$event) {
    set_error('Event not found');
    redirect('events.php');
}

$is_registered = is_registered($user_id, $event_id);
$reg_count = get_registration_count($event_id);

$page_title = $event['event_name'];
require_once '../includes/header.php';
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2><?php echo htmlspecialchars($event['event_name']); ?></h2>
                    <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($event['category']); ?></span>
                </div>

                <p class="lead"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>

                <hr>

                <h5><i class="fas fa-info-circle"></i> Event Details</h5>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="event-detail mb-3">
                            <i class="fas fa-calendar"></i>
                            <span><strong>Date:</strong> <?php echo format_date($event['date'], 'l, F d, Y'); ?></span>
                        </div>

                        <div class="event-detail mb-3">
                            <i class="fas fa-clock"></i>
                            <span><strong>Time:</strong> <?php echo format_time($event['time']); ?></span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="event-detail mb-3">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><strong>Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?></span>
                        </div>

                        <div class="event-detail mb-3">
                            <i class="fas fa-users"></i>
                            <span><strong>Registered:</strong> <?php echo $reg_count; ?> participants</span>
                        </div>
                    </div>
                </div>

                <?php if ($event['max_participants']): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Maximum capacity: <?php echo $event['max_participants']; ?> participants
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">

                <h5 class="card-title">Registration</h5>

                <?php if ($is_registered): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> You are registered for this event!
                    </div>

                    <a href="my_registrations.php" class="btn btn-outline-primary w-100">
                        <i class="fas fa-list"></i> View My Registrations
                    </a>
                <?php else: ?>

                    <p class="text-muted">Click below to register for this event</p>

                    <a href="register_event.php?id=<?php echo $event_id; ?>"
                       class="btn btn-primary w-100"
                       onclick="return confirm('Do you want to register for this event?')">
                        <i class="fas fa-user-plus"></i> Register Now
                    </a>

                <?php endif; ?>

                <hr>

                <a href="events.php" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Back to Events
                </a>

            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
