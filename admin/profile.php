<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

Session::start();
Session::requireRole('admin');

$user_id = Session::get('user_id');
$username = Session::get('username');
$full_name = Session::get('full_name');
$user_role = Session::getUserRole();

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_profile') {
            $new_full_name = $_POST['full_name'] ?? '';
            $new_email = $_POST['email'] ?? '';
            
            global $conn;
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $new_full_name, $new_email, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['full_name'] = $new_full_name;
                $full_name = $new_full_name;
                $message = 'Profile updated successfully!';
                $message_type = 'success';
            } else {
                $message = 'Failed to update profile.';
                $message_type = 'error';
            }
        } elseif ($_POST['action'] === 'change_password') {
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            global $conn;
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($user = $result->fetch_assoc()) {
                if (!password_verify($current_password, $user['password'])) {
                    $message = 'Current password is incorrect.';
                    $message_type = 'error';
                } elseif ($new_password !== $confirm_password) {
                    $message = 'New passwords do not match.';
                    $message_type = 'error';
                } elseif (strlen($new_password) < 6) {
                    $message = 'Password must be at least 6 characters.';
                    $message_type = 'error';
                } else {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->bind_param("si", $hashed_password, $user_id);
                    
                    if ($stmt->execute()) {
                        $message = 'Password changed successfully!';
                        $message_type = 'success';
                    } else {
                        $message = 'Failed to change password.';
                        $message_type = 'error';
                    }
                }
            }
        }
    }
}

global $conn;
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile - SciBot</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f6fa; min-height: 100vh; display: flex; flex-direction: column; }
        .sidebar { position: fixed; left: 0; top: 0; width: 260px; height: 100vh; background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%); padding: 1.5rem; display: flex; flex-direction: column; z-index: 1000; box-shadow: 4px 0 15px rgba(0,0,0,0.1); }
        .sidebar-logo { display: flex; align-items: center; gap: 0.75rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 1.5rem; }
        .sidebar-logo i { font-size: 2rem; color: #3498db; }
        .sidebar-logo span { font-size: 1.5rem; font-weight: bold; color: white; }
        .sidebar-user { background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center; }
        .sidebar-user .avatar { width: 60px; height: 60px; background: #3498db; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.75rem; font-size: 1.5rem; color: white; }
        .sidebar-user .name { color: white; font-weight: 600; font-size: 0.95rem; }
        .sidebar-user .role { color: #bdc3c7; font-size: 0.8rem; margin-top: 0.25rem; }
        .sidebar-menu { flex: 1; overflow-y: auto; }
        .sidebar-menu-title { color: #7f8c8d; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.75rem; padding-left: 0.5rem; }
        .sidebar-menu a { display: flex; align-items: center; gap: 0.75rem; padding: 0.875rem 1rem; color: #bdc3c7; text-decoration: none; border-radius: 10px; margin-bottom: 0.5rem; transition: all 0.3s; font-size: 0.95rem; }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-menu a.active { background: #3498db; color: white; box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3); }
        .sidebar-menu a i { width: 20px; text-align: center; }
        .sidebar-footer { margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
        .sidebar-footer a { display: flex; align-items: center; justify-content: center; gap: 0.75rem; padding: 0.875rem 1rem; color: white; text-decoration: none; border-radius: 10px; transition: all 0.3s; font-size: 0.95rem; background: #e74c3c; font-weight: 600; }
        .sidebar-footer a:hover { background: #c0392b; }
        
        /* Footer Styles */
        .footer { background: white; padding: 1.5rem 2rem; margin-left: 260px; text-align: center; border-top: 1px solid #ecf0f1; box-shadow: 0 -2px 10px rgba(0,0,0,0.05); }
        .footer-content { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; }
        .footer-text { color: #7f8c8d; font-size: 0.9rem; }
        .footer-version { background: #3498db; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        
        .main-content { margin-left: 260px; padding: 2rem; flex: 1; padding-bottom: 80px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-header h1 { color: #2c3e50; font-size: 1.75rem; display: flex; align-items: center; gap: 0.75rem; }
        .page-header h1 i { color: #3498db; }
        .message { padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .profile-grid { display: grid; grid-template-columns: 300px 1fr; gap: 2rem; }
        @media (max-width: 900px) { .profile-grid { grid-template-columns: 1fr; } }
        .profile-card { background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; }
        .profile-avatar { width: 120px; height: 120px; background: linear-gradient(135deg, #3498db, #9b59b6); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 3rem; color: white; }
        .profile-card h2 { color: #2c3e50; margin-bottom: 0.5rem; }
        .profile-card .role-badge { display: inline-block; padding: 0.5rem 1rem; background: #e74c3c; color: white; border-radius: 20px; font-size: 0.9rem; font-weight: bold; text-transform: uppercase; margin-bottom: 1rem; }
        .profile-card .info-item { text-align: left; padding: 0.75rem 0; border-bottom: 1px solid #eee; }
        .profile-card .info-item:last-child { border-bottom: none; }
        .profile-card .info-label { color: #7f8c8d; font-size: 0.85rem; margin-bottom: 0.25rem; }
        .profile-card .info-value { color: #2c3e50; font-weight: 500; }
        .settings-card { background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .settings-card h2 { color: #2c3e50; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; }
        .settings-card h2 i { color: #3498db; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333; }
        .form-control { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
        .form-control:focus { outline: none; border-color: #3498db; }
        .btn { padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem; transition: all 0.3s; }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .form-section { margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid #eee; }
        .form-section:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
        
        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 1rem; }
            .sidebar-logo span, .sidebar-user .name, .sidebar-user .role, .sidebar-menu-title, .sidebar-footer span { display: none; }
            .sidebar-menu a, .sidebar-footer a { justify-content: center; padding: 0.875rem; }
            .main-content { margin-left: 80px; }
            .footer { margin-left: 80px; }
            .footer-content { flex-direction: column; gap: 0.5rem; }
        }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="sidebar-logo"><i class="fas fa-robot"></i><span>SciBot</span></div>
        <div class="sidebar-user">
            <div class="avatar"><i class="fas fa-user"></i></div>
            <div class="name"><?php echo htmlspecialchars($full_name); ?></div>
            <div class="role">Administrator</div>
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-menu-title">Main Menu</div>
            <a href="index.php"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
            <a href="users.php"><i class="fas fa-users"></i><span>Users</span></a>
            <a href="modules.php"><i class="fas fa-book"></i><span>Modules</span></a>
            <a href="activities.php"><i class="fas fa-history"></i><span>Activities</span></a>
            <div class="sidebar-menu-title" style="margin-top: 1rem;">Account</div>
            <a href="profile.php" class="active"><i class="fas fa-user"></i><span>Profile</span></a>
        </div>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </nav>
    <main class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-user-circle"></i> My Profile</h1>
        </div>
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
        <div class="profile-grid">
            <div class="profile-card">
                <div class="profile-avatar"><i class="fas fa-user"></i></div>
                <h2><?php echo htmlspecialchars($full_name); ?></h2>
                <div class="role-badge">Administrator</div>
                <div class="info-item"><div class="info-label">Username</div><div class="info-value"><?php echo htmlspecialchars($username); ?></div></div>
                <div class="info-item"><div class="info-label">Email</div><div class="info-value"><?php echo htmlspecialchars($user_data['email']); ?></div></div>
                <div class="info-item"><div class="info-label">Institution</div><div class="info-value"><?php echo htmlspecialchars($user_data['institution'] ?? 'N/A'); ?></div></div>
                <div class="info-item"><div class="info-label">Member Since</div><div class="info-value"><?php echo date('M d, Y', strtotime($user_data['created_at'])); ?></div></div>
            </div>
            <div class="settings-card">
                <h2><i class="fas fa-cog"></i> Account Settings</h2>
                <form method="POST" action="">
                    <div class="form-section">
                        <h3><i class="fas fa-user-edit"></i> Update Profile</h3>
                        <input type="hidden" name="action" value="update_profile">
                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo htmlspecialchars($full_name); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                    </div>
                </form>
                <form method="POST" action="">
                    <div class="form-section">
                        <h3><i class="fas fa-lock"></i> Change Password</h3>
                        <input type="hidden" name="action" value="change_password">
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-text">
                &copy; <?php echo date('Y'); ?> <a href="#">SciBot</a> Admin Panel. All rights reserved.
            </div>
            <div class="footer-version">Version 1.0.0</div>
        </div>
    </footer>
</body>
</html>
