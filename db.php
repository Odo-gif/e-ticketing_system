<?php
/**
 * =====================================================================
 *  ETS - DATABASE CONNECTION
 *  Module 5: Implementation
 * ---------------------------------------------------------------------
 *  Opens one shared MySQLi connection (using XAMPP defaults) that every
 *  other page in the project includes via: require_once 'config/db.php';
 * =====================================================================
 */

// ---- Connection settings (edit if your XAMPP setup differs) ----------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // default XAMPP root password is blank
define('DB_NAME', 'ets_db');

// ---- Create connection ------------------------------------------------
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ---- Halt with a clear message if the connection fails ---------------
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

// ---- Start a session on every page that needs login state -------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
