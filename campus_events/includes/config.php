<?php
/**
 * Campus Event Management System
 * Configuration File
 * File: includes/config.php
 */

// Prevent direct access
if (!defined('ACCESS_ALLOWED')) {
    define('ACCESS_ALLOWED', true);
}

// ========================================
// Database Configuration
// ========================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'campus_events');
define('DB_CHARSET', 'utf8mb4');

// ========================================
// Site Configuration
// ========================================
define('SITE_NAME', 'Event Tracker');
define('SITE_URL', 'http://localhost/campus_events');
define('ADMIN_EMAIL', 'admin@campus.edu');

// ========================================
// Path Configuration
// ========================================
define('BASE_PATH', dirname(dirname(__FILE__)));
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('ASSETS_PATH', BASE_PATH . '/assets');
define('UPLOAD_PATH', BASE_PATH . '/uploads');

// ========================================
// Session Configuration
// ========================================
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// ========================================
// Error Reporting (Development)
// ========================================
// For development - show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

// For production - log errors, don't display
// error_reporting(E_ALL);
// ini_set('display_errors', 0);
// ini_set('log_errors', 1);
// ini_set('error_log', BASE_PATH . '/logs/error.log');

// ========================================
// Time Zone
// ========================================
date_default_timezone_set('Asia/Colombo'); // Change to your timezone

// ========================================
// Application Settings
// ========================================
define('ITEMS_PER_PAGE', 10);
define('MAX_UPLOAD_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// ========================================
// User Roles
// ========================================
define('ROLE_ADMIN', 'admin');
define('ROLE_STUDENT', 'student');

// ========================================
// Event Status
// ========================================
define('EVENT_UPCOMING', 'upcoming');
define('EVENT_ONGOING', 'ongoing');
define('EVENT_COMPLETED', 'completed');
define('EVENT_CANCELLED', 'cancelled');

// ========================================
// Registration Status
// ========================================
define('REG_REGISTERED', 'registered');
define('REG_ATTENDED', 'attended');
define('REG_CANCELLED', 'cancelled');

?>