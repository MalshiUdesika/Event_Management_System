<?php
/**
 * Campus Event Management System
 * Edit Event
 * File: admin/edit_event.php
 * Location: C:\xampp\htdocs\campus_events\admin\edit_event.php
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_admin();

$event_id = $_GET['id'] ?? 0;
$event = get_event_by_id($event_id);

if (!$event) {
    set_error('Event not found');
    redirect('events.php');
}

// Get registration count
$reg_count = get_registration_count($event_id);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_name = sanitize($_POST['event_name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $date = sanitize($_POST['date'] ?? '');
    $time = sanitize($_POST['time'] ?? '');
    $venue = sanitize($_POST['venue'] ?? '');
    $category = sanitize($_POST['category'] ?? 'General');
    $max_participants = !empty($_POST['max_participants']) ? (int)$_POST['max_participants'] : null;
    $status = sanitize($_POST['status'] ?? 'upcoming');
    
    $errors = [];
    
    // Validation
    if (!validate_required($event_name)) {
        $errors[] = 'Event name is required';
    }
    
    if (!validate_required($description)) {
        $errors[] = 'Description is required';
    }
    
    if (!validate_required($date)) {
        $errors[] = 'Date is required';
    }
    
    if (!validate_required($time)) {
        $errors[] = 'Time is required';
    }
    
    if (!validate_required($venue)) {
        $errors[] = 'Venue is required';
    }
    
    // Check if max_participants is being reduced below current registration count
    if ($max_participants && $max_participants < $reg_count) {
        $errors[] = "Cannot set max participants to $max_participants. There are already $reg_count registrations.";
    }
    
    if (empty($errors)) {
        $sql = "UPDATE events SET 
                event_name = ?, 
                description = ?, 
                date = ?, 
                time = ?, 
                venue = ?, 
                category = ?, 
                max_participants = ?, 
                status = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE event_id = ?";
        
        if (db_query($sql, [$event_name, $description, $date, $time, $venue, $category, $max_participants, $status, $event_id])) {
            set_success('Event "' . $event_name . '" updated successfully!');
            redirect('events.php');
        } else {
            set_error('Failed to update event. Please try again.');
        }
    } else {
        foreach ($errors as $error) {
            set_error($error);
        }
    }
}

$page_title = 'Edit Event';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-edit"></i> Edit Event</h1>
    <p class="text-muted mb-0">Update event information</p>
</div>

<div class="row">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-body p-4">
                <!-- Event Info Alert -->
                <div class="alert alert-info">
                    <strong><i class="fas fa-info-circle"></i> Current Registrations:</strong> 
                    <?php echo $reg_count; ?> student(s) registered for this event
                    <?php if ($event['max_participants']): ?>
                        (<?php echo round(($reg_count / $event['max_participants']) * 100); ?>% capacity)
                    <?php endif; ?>
                </div>
                
                <form method="POST" action="">
                    <div class="row">
                        <!-- Event Name -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Event Name *</label>
                            <input type="text" class="form-control" name="event_name" 
                                   value="<?php echo htmlspecialchars($event['event_name']); ?>" required>
                        </div>
                        
                        <!-- Category -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category *</label>
                            <select class="form-select" name="category" required>
                                <option value="General" <?php echo $event['category'] === 'General' ? 'selected' : ''; ?>>General</option>
                                <option value="Technical" <?php echo $event['category'] === 'Technical' ? 'selected' : ''; ?>>Technical</option>
                                <option value="Cultural" <?php echo $event['category'] === 'Cultural' ? 'selected' : ''; ?>>Cultural</option>
                                <option value="Sports" <?php echo $event['category'] === 'Sports' ? 'selected' : ''; ?>>Sports</option>
                                <option value="Academic" <?php echo $event['category'] === 'Academic' ? 'selected' : ''; ?>>Academic</option>
                                <option value="Workshop" <?php echo $event['category'] === 'Workshop' ? 'selected' : ''; ?>>Workshop</option>
                                <option value="Career" <?php echo $event['category'] === 'Career' ? 'selected' : ''; ?>>Career</option>
                                <option value="Social" <?php echo $event['category'] === 'Social' ? 'selected' : ''; ?>>Social</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <!-- Date -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Event Date *</label>
                            <input type="date" class="form-control" name="date" 
                                   value="<?php echo $event['date']; ?>" required>
                        </div>
                        
                        <!-- Time -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Event Time *</label>
                            <input type="time" class="form-control" name="time" 
                                   value="<?php echo $event['time']; ?>" required>
                        </div>
                        
                        <!-- Max Participants -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Max Participants</label>
                            <input type="number" class="form-control" name="max_participants" 
                                   value="<?php echo $event['max_participants']; ?>" 
                                   min="<?php echo $reg_count; ?>"
                                   placeholder="Leave empty for unlimited">
                            <?php if ($reg_count > 0): ?>
                                <small class="text-muted">Minimum: <?php echo $reg_count; ?> (current registrations)</small>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Venue -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Venue/Location *</label>
                            <input type="text" class="form-control" name="venue" 
                                   value="<?php echo htmlspecialchars($event['venue']); ?>" required>
                        </div>
                        
                        <!-- Status -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Event Status *</label>
                            <select class="form-select" name="status" required>
                                <option value="upcoming" <?php echo $event['status'] === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="ongoing" <?php echo $event['status'] === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                                <option value="completed" <?php echo $event['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $event['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Warning for Status Change -->
                    <?php if ($event['status'] !== 'cancelled' && $reg_count > 0): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Warning:</strong> Changing the status to "Cancelled" will affect 
                        <?php echo $reg_count; ?> registered participant(s).
                    </div>
                    <?php endif; ?>
                    
                    <!-- Event History -->
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Event History</h6>
                            <p class="mb-1"><small><strong>Created:</strong> <?php echo format_datetime($event['created_at']); ?></small></p>
                            <p class="mb-0"><small><strong>Last Updated:</strong> <?php echo format_datetime($event['updated_at']); ?></small></p>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Event
                        </button>
                        <a href="view_participants.php?id=<?php echo $event_id; ?>" class="btn btn-info">
                            <i class="fas fa-users"></i> View Participants
                        </a>
                        <a href="events.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Events
                        </a>
                        <a href="delete_event.php?id=<?php echo $event_id; ?>" 
                           class="btn btn-danger ms-auto"
                           onclick="return confirm('Are you sure you want to delete this event? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete Event
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats Sidebar -->
    <div class="col-lg-2">
        <div class="card">
            <div class="card-body">
                <h6><i class="fas fa-chart-bar"></i> Stats</h6>
                <p class="mb-2"><small><strong>Registrations:</strong><br><?php echo $reg_count; ?></small></p>
                <?php if ($event['max_participants']): ?>
                <p class="mb-2"><small><strong>Capacity:</strong><br><?php echo $event['max_participants']; ?></small></p>
                <p class="mb-0"><small><strong>Available:</strong><br><?php echo max(0, $event['max_participants'] - $reg_count); ?></small></p>
                <?php else: ?>
                <p class="mb-0"><small><strong>Capacity:</strong><br>Unlimited</small></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>