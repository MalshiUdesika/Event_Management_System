<?php
/**
 * ========================================
 * FILE: student/register_event.php (Event Registration Handler)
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

// Already registered?
if (is_registered($user_id, $event_id)) {
    set_error('You are already registered for this event');
    redirect('event_details.php?id=' . $event_id);
}

// Check capacity
if ($event['max_participants']) {
    $current_count = get_registration_count($event_id);
    if ($current_count >= $event['max_participants']) {
        set_error('Sorry, this event has reached maximum capacity');
        redirect('event_details.php?id=' . $event_id);
    }
}

// Register
$sql = "INSERT INTO registrations (user_id, event_id, status) VALUES (?, ?, 'registered')";

if (db_query($sql, [$user_id, $event_id])) {
    set_success('Successfully registered for ' . $event['event_name'] . '!');
    redirect('my_registrations.php');
} else {
    set_error('Registration failed. Please try again.');
    redirect('event_details.php?id=' . $event_id);
}
?>
