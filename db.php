<?php
// ============================================
// db.php - Database Connection
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // Default XAMPP MySQL password is empty
define('DB_NAME', 'passport_tracker');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("<div style='font-family:sans-serif;color:red;padding:20px;'>
            <h2>Database Connection Failed</h2>
            <p>" . mysqli_connect_error() . "</p>
            <p>Please ensure XAMPP MySQL is running and you have imported <b>passport_db.sql</b>.</p>
         </div>");
}

// Set charset
mysqli_set_charset($conn, 'utf8');
?>
