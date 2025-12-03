<?php
/**
 * Campus Event Management System
 * Delete Event Handler
 * File: admin/delete_event.php
 * Location: C:\xampp\htdocs\campus_events\admin\delete_event.php
 */

require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

init_session();
require_admin();

$event_id = $_GET['id'] ?? 0;

if (!$event_id) {
    set_error('Invalid event ID');
    redirect('events.php');
}

// Get event details before deletion
$event = get_event_by_id($event_id);

if (!$event) {
    set_error('Event not found');
    redirect('events.php');
}

// Get registration count
$reg_count = get_registration_count($event_id);

// Delete event (CASCADE will automatically delete registrations)
$sql = "DELETE FROM events WHERE event_id = ?";

if (db_query($sql, [$event_id])) {
    $message = 'Event "' . htmlspecialchars($event['event_name']) . '" deleted successfully';
    if ($reg_count > 0) {
        $message .= ' (' . $reg_count . ' registration(s) removed)';
    }
    set_success($message);
} else {
    set_error('Failed to delete event. Please try again.');
}

redirect('events.php');
?>