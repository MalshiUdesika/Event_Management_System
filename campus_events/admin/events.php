<?php
/**
 * Campus Event Management System
 * Manage All Events
 * File: admin/events.php
 * Location: C:\xampp\htdocs\campus_events\admin\events.php
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_admin();

// Get filter parameters
$status_filter = $_GET['status'] ?? '';
$category_filter = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$sql = "SELECT * FROM events WHERE 1=1";
$params = [];

if ($status_filter) {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
}

if ($category_filter) {
    $sql .= " AND category = ?";
    $params[] = $category_filter;
}

if ($search) {
    $sql .= " AND (event_name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY date DESC";

$events = db_fetch_all($sql, $params);

// Get categories for filter
$categories_sql = "SELECT DISTINCT category FROM events ORDER BY category";
$categories = db_fetch_all($categories_sql);

$page_title = 'Manage Events';
require_once '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-calendar"></i> Manage Events</h1>
        <p class="text-muted mb-0">View and manage all campus events</p>
    </div>
    <div>
        <a href="add_event.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Event
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" class="form-control" name="search" 
                       placeholder="Search events..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="upcoming" <?php echo $status_filter === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                    <option value="ongoing" <?php echo $status_filter === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                    <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select class="form-select" name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat['category']); ?>" 
                                <?php echo $category_filter === $cat['category'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category']); ?>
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

<!-- Events Table -->
<div class="card">
    <div class="card-body">
        <?php if ($events): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="25%">Event Name</th>
                        <th width="15%">Date & Time</th>
                        <th width="15%">Venue</th>
                        <th width="10%">Category</th>
                        <th width="10%">Status</th>
                        <th width="10%">Participants</th>
                        <th width="10%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo $event['event_id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($event['event_name']); ?></strong>
                            <br>
                            <small class="text-muted">
                                <?php echo truncate($event['description'], 50); ?>
                            </small>
                        </td>
                        <td>
                            <i class="fas fa-calendar text-primary"></i>
                            <?php echo format_date($event['date']); ?>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-clock"></i>
                                <?php echo format_time($event['time']); ?>
                            </small>
                        </td>
                        <td>
                            <i class="fas fa-map-marker-alt text-danger"></i>
                            <?php echo htmlspecialchars($event['venue']); ?>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                <?php echo htmlspecialchars($event['category']); ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $badge_color = [
                                'upcoming' => 'success',
                                'ongoing' => 'primary',
                                'completed' => 'secondary',
                                'cancelled' => 'danger'
                            ];
                            ?>
                            <span class="badge bg-<?php echo $badge_color[$event['status']] ?? 'secondary'; ?>">
                                <?php echo ucfirst($event['status']); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php $count = get_registration_count($event['event_id']); ?>
                            <strong><?php echo $count; ?></strong>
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
                                   class="btn btn-primary" title="Edit Event">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete_event.php?id=<?php echo $event['event_id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this event? All registrations will be removed.')" 
                                   title="Delete Event">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <p class="text-muted">
                <i class="fas fa-info-circle"></i> 
                Showing <?php echo count($events); ?> event(s)
            </p>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No events found</h4>
            <p class="text-muted">
                <?php if ($search || $status_filter || $category_filter): ?>
                    Try adjusting your filters or <a href="events.php">clear filters</a>
                <?php else: ?>
                    Start by creating your first event
                <?php endif; ?>
            </p>
            <a href="add_event.php" class="btn btn-primary mt-3">
                <i class="fas fa-plus"></i> Create First Event
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>