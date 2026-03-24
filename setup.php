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

echo "Setting up database...<br>";

// Check if created_at column exists in users table
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'created_at'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
    echo "Added created_at column to users table<br>";
} else {
    echo "created_at column already exists in users table<br>";
}

// Check if created_at column exists in user_activity table
$result = $conn->query("SHOW COLUMNS FROM user_activity LIKE 'created_at'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE user_activity ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
    echo "Added created_at column to user_activity table<br>";
} else {
    echo "created_at column already exists in user_activity table<br>";
}

// Check if timestamp column exists in user_activity table
$result = $conn->query("SHOW COLUMNS FROM user_activity LIKE 'timestamp'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE user_activity ADD COLUMN timestamp DATETIME DEFAULT CURRENT_TIMESTAMP");
    echo "Added timestamp column to user_activity table<br>";
} else {
    echo "timestamp column already exists in user_activity table<br>";
}

// Create default admin account if not exists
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
    echo "Created default admin account (admin / admin123)<br>";
} else {
    echo "Admin account already exists<br>";
}

echo "<br>Setup complete! <a href='login.php'>Go to Login</a>";
?>
