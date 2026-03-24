<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

Session::start();
Session::requireRole('admin');

$username = Session::get('username');
$full_name = Session::get('full_name');

$activities = Functions::getRecentActivities(100);
$analytics = Functions::getAnalytics();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - SciBot Admin</title>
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
        .footer-version { background: #3498db; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        
        .main-content { margin-left: 260px; padding: 2rem; flex: 1; padding-bottom: 80px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-header h1 { color: #2c3e50; font-size: 1.75rem; display: flex; align-items: center; gap: 0.75rem; }
        .page-header h1 i { color: #3498db; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; }
        .stat-card h3 { font-size: 0.9rem; color: #7f8c8d; margin-bottom: 0.5rem; }
        .stat-card .number { font-size: 2rem; font-weight: bold; color: #2c3e50; }
        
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
            <a href="activities.php" class="active"><i class="fas fa-history"></i><span>Activities</span></a>
            <div class="sidebar-menu-title" style="margin-top: 1rem;">Account</div>
            <a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a>
        </div>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </nav>
    <main class="main-content">
        <div class="page-header">
            <h1><i class="fas fa-history"></i> Activity Logs</h1>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><h3>Total Activities</h3><div class="number"><?php echo $analytics['total_activities']; ?></div></div>
            <div class="stat-card"><h3>Active Today</h3><div class="number"><?php echo $analytics['active_sessions']; ?></div></div>
            <div class="stat-card"><h3>Registered Today</h3><div class="number"><?php echo $analytics['registered_today']; ?></div></div>
            <div class="stat-card"><h3>Total Users</h3><div class="number"><?php echo $analytics['total_users']; ?></div></div>
        </div>
        <table id="activitiesTable" class="activities-table">
            <thead>
                <tr><th>User</th><th>Activity</th><th>Time</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php if (!empty($activities)): ?>
                    <?php foreach ($activities as $activity): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($activity['username']); ?></td>
                            <td><?php echo htmlspecialchars($activity['action']); ?></td>
                            <td><?php echo $activity['time_ago']; ?></td>
                            <td><?php echo date('M d, Y h:i A', strtotime($activity['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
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

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() { $('#activitiesTable').DataTable({ responsive: true, language: { search: "Search:", lengthMenu: "Show _MENU_ entries", info: "Showing _START_ to _END_ of _TOTAL_ activities" }, order: [[2, 'asc']], pageLength: 10 }); });
    </script>
</body>
</html>
