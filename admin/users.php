<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

Session::start();
Session::requireRole('admin');

$username = Session::get('username');
$full_name = Session::get('full_name');

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $user_id = $_POST['user_id'] ?? 0;
        if ($_POST['action'] === 'delete') {
            if (Functions::deleteUser($user_id)) {
                $message = 'User deleted successfully!';
                $message_type = 'success';
            } else {
                $message = 'Failed to delete user.';
                $message_type = 'error';
            }
        } elseif ($_POST['action'] === 'update_role') {
            $new_role = $_POST['new_role'] ?? 'student';
            if (Functions::updateUserRole($user_id, $new_role)) {
                $message = 'User role updated successfully!';
                $message_type = 'success';
            } else {
                $message = 'Failed to update user role.';
                $message_type = 'error';
            }
        }
    }
}

$users = Functions::getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - SciBot Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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
        .footer-text a { color: #3498db; text-decoration: none; }
        .footer-version { background: #3498db; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        
        .main-content { margin-left: 260px; padding: 2rem; flex: 1; padding-bottom: 80px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-header h1 { color: #2c3e50; font-size: 1.75rem; display: flex; align-items: center; gap: 0.75rem; }
        .page-header h1 i { color: #3498db; }
        .message { padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .users-table-container { background: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .users-table { width: 100%; border-collapse: collapse; }
        .users-table th, .users-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
        .users-table th { background: #f8f9fa; color: #2c3e50; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
        .users-table tr:hover { background: #f8f9fa; }
        .role-badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; }
        .role-admin { background: #dc3545; color: white; }
        .role-student { background: #28a745; color: white; }
        .role-faculty { background: #17a2b8; color: white; }
        .action-buttons { display: flex; gap: 0.5rem; }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.85rem; border: none; border-radius: 6px; cursor: pointer; transition: all 0.3s; }
        .btn-edit { background: #17a2b8; color: white; }
        .btn-edit:hover { background: #138496; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-delete:hover { background: #c82333; }
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
        .modal-content { background-color: white; margin: 10% auto; padding: 2rem; border-radius: 16px; width: 400px; max-width: 90%; box-shadow: 0 4px 20px rgba(0,0,0,0.2); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .modal-header h2 { color: #2c3e50; margin: 0; }
        .close { font-size: 1.5rem; cursor: pointer; color: #666; }
        .close:hover { color: #333; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333; }
        .form-control { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
        .form-control:focus { outline: none; border-color: #3498db; }
        .btn-submit { background: #3498db; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-size: 1rem; width: 100%; transition: background 0.3s; }
        .btn-submit:hover { background: #2980b9; }
        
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
            <a href="users.php" class="active"><i class="fas fa-users"></i><span>Users</span></a>
            <a href="modules.php"><i class="fas fa-book"></i><span>Modules</span></a>
            <a href="activities.php"><i class="fas fa-history"></i><span>Activities</span></a>
            <div class="sidebar-menu-title" style="margin-top: 1rem;">Account</div>
            <a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a>
        </div>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </nav>
    <main class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-users"></i> User Management</h1>
            <div><span style="color: #7f8c8d;">Total Users: <strong style="color: #2c3e50;"><?php echo count($users); ?></strong></span></div>
        </div>
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
        <table id="usersTable" class="users-table">
            <thead>
                <tr><th>ID</th><th>Username</th><th>Full Name</th><th>Email</th><th>Role</th><th>Institution</th><th>Joined</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><span class="role-badge role-<?php echo $user['role']; ?>"><?php echo htmlspecialchars($user['role']); ?></span></td>
                        <td><?php echo htmlspecialchars($user['institution'] ?? 'N/A'); ?></td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-sm btn-edit" onclick="openRoleModal(<?php echo $user['id']; ?>, '<?php echo $user['role']; ?>')"><i class="fas fa-edit"></i> Role</button>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <button class="btn-sm btn-delete" onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')"><i class="fas fa-trash"></i></button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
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

    <div id="roleModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2>Update User Role</h2><span class="close" onclick="closeRoleModal()">&times;</span></div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="update_role">
                <input type="hidden" name="user_id" id="modalUserId">
                <div class="form-group">
                    <label for="new_role">Select Role</label>
                    <select name="new_role" id="modalNewRole" class="form-control" required>
                        <option value="student">Student</option>
                        <option value="faculty">Faculty/Teacher</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">Update Role</button>
            </form>
        </div>
    </div>
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2>Confirm Delete</h2><span class="close" onclick="closeDeleteModal()">&times;</span></div>
            <p id="deleteMessage"></p>
            <form method="POST" action="">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="user_id" id="deleteUserId">
                <button type="submit" class="btn-submit" style="background: #dc3545;">Yes, Delete User</button>
                <button type="button" class="btn-submit" style="background: #6c757d; margin-top: 0.5rem;" onclick="closeDeleteModal()">Cancel</button>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() { $('#usersTable').DataTable({ responsive: true, language: { search: "Search:", lengthMenu: "Show _MENU_ entries", info: "Showing _START_ to _END_ of _TOTAL_ users" }, order: [[0, 'desc']], pageLength: 10 }); });
        function openRoleModal(userId, currentRole) { document.getElementById('modalUserId').value = userId; document.getElementById('modalNewRole').value = currentRole; document.getElementById('roleModal').style.display = 'block'; }
        function closeRoleModal() { document.getElementById('roleModal').style.display = 'none'; }
        function confirmDelete(userId, username) { document.getElementById('deleteUserId').value = userId; document.getElementById('deleteMessage').innerHTML = 'Are you sure you want to delete user <strong>' + username + '</strong>?'; document.getElementById('deleteModal').style.display = 'block'; }
        function closeDeleteModal() { document.getElementById('deleteModal').style.display = 'none'; }
        window.onclick = function(event) { if (event.target.classList.contains('modal')) { event.target.style.display = 'none'; } }
    </script>
</body>
</html>
