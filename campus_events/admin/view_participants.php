<?php
/**
 * Campus Event Management System
 * View Event Participants
 * File: admin/view_participants.php
 * Location: C:\xampp\htdocs\campus_events\admin\view_participants.php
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

// Get participants with detailed information
$sql = "SELECT u.*, r.reg_date, r.status as reg_status, r.reg_id
        FROM registrations r 
        JOIN users u ON r.user_id = u.user_id 
        WHERE r.event_id = ? 
        ORDER BY r.reg_date DESC";
$participants = db_fetch_all($sql, [$event_id]);

$page_title = 'Event Participants';
require_once '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-users"></i> Event Participants</h1>
    <h4 class="text-muted"><?php echo htmlspecialchars($event['event_name']); ?></h4>
</div>

<!-- Event Details Card -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-info-circle"></i> Event Details</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong><i class="fas fa-calendar text-primary"></i> Date:</strong> 
                            <?php echo format_date($event['date'], 'l, F d, Y'); ?>
                        </p>
                        <p class="mb-2">
                            <strong><i class="fas fa-clock text-primary"></i> Time:</strong> 
                            <?php echo format_time($event['time']); ?>
                        </p>
                        <p class="mb-2">
                            <strong><i class="fas fa-map-marker-alt text-danger"></i> Venue:</strong> 
                            <?php echo htmlspecialchars($event['venue']); ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">
                            <strong><i class="fas fa-tag text-info"></i> Category:</strong> 
                            <span class="badge bg-info"><?php echo htmlspecialchars($event['category']); ?></span>
                        </p>
                        <p class="mb-2">
                            <strong><i class="fas fa-signal text-success"></i> Status:</strong> 
                            <?php
                            $badge_colors = [
                                'upcoming' => 'success',
                                'ongoing' => 'primary',
                                'completed' => 'secondary',
                                'cancelled' => 'danger'
                            ];
                            ?>
                            <span class="badge bg-<?php echo $badge_colors[$event['status']]; ?>">
                                <?php echo ucfirst($event['status']); ?>
                            </span>
                        </p>
                        <p class="mb-2">
                            <strong><i class="fas fa-users text-warning"></i> Capacity:</strong> 
                            <?php echo count($participants); ?>
                            <?php if ($event['max_participants']): ?>
                                / <?php echo $event['max_participants']; ?>
                                (<?php echo round((count($participants) / $event['max_participants']) * 100); ?>%)
                            <?php else: ?>
                                (Unlimited)
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Card -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="display-4 text-primary"><?php echo count($participants); ?></h1>
                <p class="text-muted mb-0">Total Participants</p>
                <hr>
                <div class="d-grid gap-2">
                    <a href="edit_event.php?id=<?php echo $event_id; ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit"></i> Edit Event
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-print"></i> Print List
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Participants Table -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list"></i> Registered Participants</h5>
        <span class="badge bg-primary"><?php echo count($participants); ?> Students</span>
    </div>
    <div class="card-body">
        <?php if ($participants): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="participantsTable">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="20%">Name</th>
                        <th width="20%">Email</th>
                        <th width="15%">Department</th>
                        <th width="15%">Phone</th>
                        <th width="15%">Registration Date</th>
                        <th width="10%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $count = 1; ?>
                    <?php foreach ($participants as $participant): ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($participant['name']); ?></strong>
                            <br>
                            <small class="text-muted">ID: <?php echo $participant['user_id']; ?></small>
                        </td>
                        <td>
                            <i class="fas fa-envelope text-muted"></i>
                            <?php echo htmlspecialchars($participant['email']); ?>
                        </td>
                        <td>
                            <?php if ($participant['department']): ?>
                                <i class="fas fa-building text-muted"></i>
                                <?php echo htmlspecialchars($participant['department']); ?>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($participant['phone']): ?>
                                <i class="fas fa-phone text-muted"></i>
                                <?php echo htmlspecialchars($participant['phone']); ?>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo format_datetime($participant['reg_date'], 'M d, Y'); ?>
                            <br>
                            <small class="text-muted"><?php echo time_ago($participant['reg_date']); ?></small>
                        </td>
                        <td>
                            <?php
                            $status_colors = [
                                'registered' => 'success',
                                'attended' => 'info',
                                'cancelled' => 'danger'
                            ];
                            $status_color = $status_colors[$participant['reg_status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo $status_color; ?>">
                                <?php echo ucfirst($participant['reg_status']); ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Summary -->
        <div class="mt-4 p-3 bg-light rounded">
            <div class="row">
                <div class="col-md-4">
                    <p class="mb-0">
                        <i class="fas fa-check-circle text-success"></i>
                        <strong>Registered:</strong> 
                        <?php 
                        $registered = array_filter($participants, fn($p) => $p['reg_status'] === 'registered');
                        echo count($registered);
                        ?>
                    </p>
                </div>
                <div class="col-md-4">
                    <p class="mb-0">
                        <i class="fas fa-user-check text-info"></i>
                        <strong>Attended:</strong> 
                        <?php 
                        $attended = array_filter($participants, fn($p) => $p['reg_status'] === 'attended');
                        echo count($attended);
                        ?>
                    </p>
                </div>
                <div class="col-md-4">
                    <p class="mb-0">
                        <i class="fas fa-times-circle text-danger"></i>
                        <strong>Cancelled:</strong> 
                        <?php 
                        $cancelled = array_filter($participants, fn($p) => $p['reg_status'] === 'cancelled');
                        echo count($cancelled);
                        ?>
                    </p>
                </div>
            </div>
        </div>
        
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-users-slash fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No Participants Yet</h4>
            <p class="text-muted">No students have registered for this event yet.</p>
        </div>
        <?php endif; ?>
        
        <!-- Action Buttons -->
        <div class="mt-4 d-flex gap-2">
            <a href="events.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
            <a href="edit_event.php?id=<?php echo $event_id; ?>" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Event
            </a>
            <?php if ($participants): ?>
            <button onclick="exportToCSV()" class="btn btn-success">
                <i class="fas fa-file-csv"></i> Export to CSV
            </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
@media print {
    .navbar, .btn, .card-header .badge, footer {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>

<script>
// Export to CSV function
function exportToCSV() {
    const table = document.getElementById('participantsTable');
    let csv = [];
    
    // Get headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));
    
    // Get data rows
    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => {
            let text = td.textContent.trim().replace(/\n/g, ' ').replace(/,/g, ';');
            row.push(text);
        });
        csv.push(row.join(','));
    });
    
    // Create download
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = '<?php echo sanitize($event['event_name']); ?>_participants.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>

<?php require_once '../includes/footer.php'; ?>