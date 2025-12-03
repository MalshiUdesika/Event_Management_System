<?php
/**
 * Campus Event Management System
 * Admin Logout Handler
 * File: admin/logout.php
 * Location: C:\xampp\htdocs\campus_events\admin\logout.php
 */

require_once '../includes/config.php';
require_once '../includes/functions.php';

// Start session
init_session();

// Destroy all session data
session_unset();
session_destroy();

// Start new session for logout message
session_start();
set_success('You have been logged out successfully');

// Redirect to login page
redirect('../index.php');
?>