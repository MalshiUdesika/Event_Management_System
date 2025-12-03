<?php
/**
 * Campus Event Management System
 * Database Connection File
 * File: includes/db.php
 */

// Include configuration
require_once 'config.php';

// ========================================
// PDO Database Connection
// ========================================
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_PERSISTENT         => false
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    // Log the error (in production)
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Display user-friendly error
    die("
    <!DOCTYPE html>
    <html>
    <head>
        <title>Database Error</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 50px; }
            .error-box { background: white; padding: 30px; border-radius: 10px; max-width: 600px; 
                         margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            .error-box h2 { color: #e74c3c; }
            .error-box p { color: #555; line-height: 1.6; }
            .error-box ul { color: #555; }
            .error-box code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h2>⚠️ Database Connection Failed</h2>
            <p>Unable to connect to the database. Please check the following:</p>
            <ul>
                <li>MySQL/MariaDB service is running</li>
                <li>Database <code>" . DB_NAME . "</code> exists</li>
                <li>Database credentials in <code>includes/config.php</code> are correct</li>
                <li>User has proper permissions</li>
            </ul>
            <p><strong>Technical Details (Development Only):</strong><br>
            <code>" . htmlspecialchars($e->getMessage()) . "</code></p>
            <hr>
            <p><small>To create the database, open phpMyAdmin and run the <code>database.sql</code> script.</small></p>
        </div>
    </body>
    </html>
    ");
}

// ========================================
// Alternative: MySQLi Connection
// (Uncomment if you prefer MySQLi over PDO)
// ========================================
/*
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset(DB_CHARSET);
*/

// ========================================
// Database Helper Functions
// ========================================

/**
 * Execute a query and return results
 */
function db_query($sql, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get single row from database
 */
function db_fetch($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? $stmt->fetch() : false;
}

/**
 * Get all rows from database
 */
function db_fetch_all($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? $stmt->fetchAll() : false;
}

/**
 * Get count of rows
 */
function db_count($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? $stmt->rowCount() : 0;
}

/**
 * Get last inserted ID
 */
function db_insert_id() {
    global $pdo;
    return $pdo->lastInsertId();
}

/**
 * Begin transaction
 */
function db_begin() {
    global $pdo;
    return $pdo->beginTransaction();
}

/**
 * Commit transaction
 */
function db_commit() {
    global $pdo;
    return $pdo->commit();
}

/**
 * Rollback transaction
 */
function db_rollback() {
    global $pdo;
    return $pdo->rollBack();
}

?>