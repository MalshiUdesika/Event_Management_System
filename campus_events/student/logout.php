<?php
/**
 * ========================================
 * FILE: student/logout.php (Logout Handler)
 * ========================================
 */

require_once '../includes/config.php';
require_once '../includes/functions.php';

init_session();

session_destroy();

redirect('../index.php');
?>
