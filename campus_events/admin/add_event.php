<?php
/**
 * Campus Event Management System
 * Add New Event
 * File: admin/add_event.php
 * Location: C:\xampp\htdocs\campus_events\admin\add_event.php
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_admin();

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
    $created_by = get_user_id();
    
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
    } elseif (!validate_date($date)) {
        $errors[] = 'Invalid date format';
    }
    
    if (!validate_required($time)) {
        $errors[] = 'Time is required';
    }
    
    if (!validate_required($venue)) {
        $errors[] = 'Venue is required';
    }
    
    if ($max_participants && $max_participants < 1) {
        $errors[] = 'Maximum participants must be at least 1';
    }
    
    if (empty($errors)) {
        $sql = "INSERT INTO events (event_name, description, date, time, venue, category, max_participants, status, created_by) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        if (db_query($sql, [$event_name, $description, $date, $time, $venue, $category, $max_participants, $status, $created_by])) {
            set_success('Event "' . $event_name . '" created successfully!');
            redirect('events.php');
        } else {
            set_error('Failed to create event. Please try again.');
        }
    } else {
        foreach ($errors as $error) {
            set_error($error);
        }
    }
}

$page_title = 'Add New Event';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-plus"></i> Add New Event</h1>
    <p class="text-muted mb-0">Create a new campus event</p>
</div>

<div class="row">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="" id="eventForm">
                    <div class="row">
                        <!-- Event Name -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Event Name *</label>
                            <input type="text" class="form-control" name="event_name" 
                                   placeholder="e.g., Tech Fest 2025" required
                                   value="<?php echo isset($_POST['event_name']) ? htmlspecialchars($_POST['event_name']) : ''; ?>">
                            <small class="text-muted">Give your event a catchy, descriptive name</small>
                        </div>
                        
                        <!-- Category -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category *</label>
                            <select class="form-select" name="category" required>
                                <option value="General">General</option>
                                <option value="Technical">Technical</option>
                                <option value="Cultural">Cultural</option>
                                <option value="Sports">Sports</option>
                                <option value="Academic">Academic</option>
                                <option value="Workshop">Workshop</option>
                                <option value="Career">Career</option>
                                <option value="Social">Social</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="description" rows="4" 
                                  placeholder="Provide detailed information about the event..." required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                        <small class="text-muted">Describe what attendees can expect from this event</small>
                    </div>
                    
                    <div class="row">
                        <!-- Date -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Event Date *</label>
                            <input type="date" class="form-control" name="date" required
                                   min="<?php echo date('Y-m-d'); ?>"
                                   value="<?php echo isset($_POST['date']) ? htmlspecialchars($_POST['date']) : ''; ?>">
                        </div>
                        
                        <!-- Time -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Event Time *</label>
                            <input type="time" class="form-control" name="time" required
                                   value="<?php echo isset($_POST['time']) ? htmlspecialchars($_POST['time']) : ''; ?>">
                        </div>
                        
                        <!-- Max Participants -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Max Participants</label>
                            <input type="number" class="form-control" name="max_participants" 
                                   min="1" placeholder="Optional (leave empty for unlimited)"
                                   value="<?php echo isset($_POST['max_participants']) ? htmlspecialchars($_POST['max_participants']) : ''; ?>">
                            <small class="text-muted">Leave empty for no limit</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <!-- Venue -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Venue/Location *</label>
                            <input type="text" class="form-control" name="venue" 
                                   placeholder="e.g., Main Auditorium, Room 101" required
                                   value="<?php echo isset($_POST['venue']) ? htmlspecialchars($_POST['venue']) : ''; ?>">
                        </div>
                        
                        <!-- Status -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Event Status *</label>
                            <select class="form-select" name="status" required>
                                <option value="upcoming" selected>Upcoming</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Additional Info Box -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Note:</strong> All fields marked with * are required. 
                        Make sure all details are accurate before creating the event.
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Event
                        </button>
                        <a href="events.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Help Sidebar -->
    <div class="col-lg-2">
        <div class="card">
            <div class="card-body">
                <h6><i class="fas fa-lightbulb"></i> Tips</h6>
                <ul class="small text-muted ps-3">
                    <li>Use clear, descriptive names</li>
                    <li>Provide complete details</li>
                    <li>Set realistic capacity limits</li>
                    <li>Double-check date and time</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation
document.getElementById('eventForm').addEventListener('submit', function(e) {
    const date = new Date(document.querySelector('input[name="date"]').value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (date < today) {
        e.preventDefault();
        alert('Event date cannot be in the past');
        return false;
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>