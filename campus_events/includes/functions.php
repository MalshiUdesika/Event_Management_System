<?php
/**
 * Campus Event Management System
 * Helper Functions
 * File: includes/functions.php
 */

// ========================================
// Security Functions
// ========================================

/**
 * Sanitize input data
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Hash password
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ========================================
// Session Management
// ========================================

/**
 * Start session if not already started
 */
function init_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === ROLE_ADMIN;
}

/**
 * Check if user is student
 */
function is_student() {
    return isset($_SESSION['role']) && $_SESSION['role'] === ROLE_STUDENT;
}

/**
 * Require login
 */
function require_login() {
    if (!is_logged_in()) {
        redirect('index.php');
        exit;
    }
}

/**
 * Require admin role
 */
function require_admin() {
    require_login();
    if (!is_admin()) {
        redirect('student/index.php');
        exit;
    }
}

/**
 * Get current user ID
 */
function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user name
 */
function get_user_name() {
    return $_SESSION['user_name'] ?? 'Guest';
}

/**
 * Get current user email
 */
function get_user_email() {
    return $_SESSION['user_email'] ?? '';
}

/**
 * Get current user role
 */
function get_user_role() {
    return $_SESSION['role'] ?? '';
}

// ========================================
// Navigation & Redirect
// ========================================

/**
 * Redirect to a page
 */
function redirect($url) {
    if (!headers_sent()) {
        header("Location: " . $url);
    } else {
        echo "<script>window.location.href='" . $url . "';</script>";
    }
    exit;
}

/**
 * Get base URL
 */
function base_url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 */
function asset_url($path = '') {
    return SITE_URL . '/assets/' . ltrim($path, '/');
}

// ========================================
// Alert Messages
// ========================================

/**
 * Set success message
 */
function set_success($message) {
    $_SESSION['success_message'] = $message;
}

/**
 * Set error message
 */
function set_error($message) {
    $_SESSION['error_message'] = $message;
}

/**
 * Set info message
 */
function set_info($message) {
    $_SESSION['info_message'] = $message;
}

/**
 * Display alert messages
 */
function display_alerts() {
    $html = '';
    
    if (isset($_SESSION['success_message'])) {
        $html .= '<div class="alert alert-success alert-dismissible fade show" role="alert">';
        $html .= htmlspecialchars($_SESSION['success_message']);
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        $html .= '</div>';
        unset($_SESSION['success_message']);
    }
    
    if (isset($_SESSION['error_message'])) {
        $html .= '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
        $html .= htmlspecialchars($_SESSION['error_message']);
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        $html .= '</div>';
        unset($_SESSION['error_message']);
    }
    
    if (isset($_SESSION['info_message'])) {
        $html .= '<div class="alert alert-info alert-dismissible fade show" role="alert">';
        $html .= htmlspecialchars($_SESSION['info_message']);
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        $html .= '</div>';
        unset($_SESSION['info_message']);
    }
    
    return $html;
}

// ========================================
// Date & Time Functions
// ========================================

/**
 * Format date
 */
function format_date($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Format time
 */
function format_time($time, $format = 'h:i A') {
    return date($format, strtotime($time));
}

/**
 * Format datetime
 */
function format_datetime($datetime, $format = 'M d, Y h:i A') {
    return date($format, strtotime($datetime));
}

/**
 * Get time ago
 */
function time_ago($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;
    
    if ($difference < 60) {
        return 'just now';
    } elseif ($difference < 3600) {
        $minutes = floor($difference / 60);
        return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
    } elseif ($difference < 86400) {
        $hours = floor($difference / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($difference < 604800) {
        $days = floor($difference / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return format_date($datetime);
    }
}

// ========================================
// Validation Functions
// ========================================

/**
 * Validate required field
 */
function validate_required($value) {
    return !empty(trim($value));
}

/**
 * Validate minimum length
 */
function validate_min_length($value, $min) {
    return strlen($value) >= $min;
}

/**
 * Validate maximum length
 */
function validate_max_length($value, $max) {
    return strlen($value) <= $max;
}

/**
 * Validate phone number
 */
function validate_phone($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

/**
 * Validate date format
 */
function validate_date($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// ========================================
// User Functions
// ========================================

/**
 * Get user by ID
 */
function get_user_by_id($user_id) {
    $sql = "SELECT * FROM users WHERE user_id = ?";
    return db_fetch($sql, [$user_id]);
}

/**
 * Get user by email
 */
function get_user_by_email($email) {
    $sql = "SELECT * FROM users WHERE email = ?";
    return db_fetch($sql, [$email]);
}

/**
 * Check if email exists
 */
function email_exists($email, $exclude_id = null) {
    if ($exclude_id) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = ? AND user_id != ?";
        $result = db_fetch($sql, [$email, $exclude_id]);
    } else {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = ?";
        $result = db_fetch($sql, [$email]);
    }
    return $result && $result['count'] > 0;
}

// ========================================
// Event Functions
// ========================================

/**
 * Get event by ID
 */
function get_event_by_id($event_id) {
    $sql = "SELECT e.*, u.name as created_by_name 
            FROM events e 
            LEFT JOIN users u ON e.created_by = u.user_id 
            WHERE e.event_id = ?";
    return db_fetch($sql, [$event_id]);
}

/**
 * Check if user is registered for event
 */
function is_registered($user_id, $event_id) {
    $sql = "SELECT COUNT(*) as count FROM registrations 
            WHERE user_id = ? AND event_id = ? AND status != 'cancelled'";
    $result = db_fetch($sql, [$user_id, $event_id]);
    return $result && $result['count'] > 0;
}

/**
 * Get registration count for event
 */
function get_registration_count($event_id) {
    $sql = "SELECT COUNT(*) as count FROM registrations 
            WHERE event_id = ? AND status != 'cancelled'";
    $result = db_fetch($sql, [$event_id]);
    return $result ? $result['count'] : 0;
}

// ========================================
// Utility Functions
// ========================================

/**
 * Debug function
 */
function dd($data) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    die();
}

/**
 * Generate random string
 */
function generate_random_string($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Truncate text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . $suffix;
    }
    return $text;
}

?>