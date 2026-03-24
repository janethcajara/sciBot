<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'scibot_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
$conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
$conn->options(MYSQLI_INIT_COMMAND, 'SET SESSION wait_timeout = 28800, SESSION max_allowed_packet = 64M');
$conn->autocommit(true);

// Session configuration
session_start();

// Base URL
define('BASE_URL', 'http://localhost/sciBot/');

// Default timezone
date_default_timezone_set('Asia/Manila');

// Create default admin account if not exists
if (!$conn->ping()) {
    $conn->close();
    $conn->reconnect();
}
$check_admin = $conn->query("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
if ($check_admin->num_rows == 0) {
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, full_name, institution, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $admin_username = 'admin';
    $admin_email = 'admin@scibot.local';
    $admin_role = 'admin';
    $admin_fullname = 'Administrator';
    $admin_institution = 'SciBot System';
    $stmt->bind_param("ssssss", $admin_username, $admin_email, $admin_password, $admin_role, $admin_fullname, $admin_institution);
    $stmt->execute();
}

// Check if created_at column exists in users table (with ping)
if (!$conn->ping()) {
    $conn->close();
    $conn->reconnect();
}
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'created_at'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
}

// Check if created_at column exists in user_activity table (with ping)
if (!$conn->ping()) {
    $conn->close();
    $conn->reconnect();
}
$result = $conn->query("SHOW COLUMNS FROM user_activity LIKE 'created_at'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE user_activity ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
}

// Check if timestamp column exists in user_activity table (with ping)
if (!$conn->ping()) {
    $conn->close();
    $conn->reconnect();
}
$result = $conn->query("SHOW COLUMNS FROM user_activity LIKE 'timestamp'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE user_activity ADD COLUMN timestamp DATETIME DEFAULT CURRENT_TIMESTAMP");
}
?>
