<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

Session::start();
Session::requireRole('admin');

$username = Session::get('username');
$full_name = Session::get('full_name');

$analytics = Functions::getAnalytics();
$recent_activities = Functions::getRecentActivities();
$user_stats = Functions::getUserStats();

$students = $analytics['total_students'] ?? 0;
$teachers = $analytics['total_teachers'] ?? 0;
$admins = $analytics['total_admins'] ?? 0;

$module_names = [];
$module_counts = [];
foreach ($analytics['module_stats'] as $stat) {
    $module_names[] = $stat['name'];
    $module_counts[] = $stat['access_count'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SciBot</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        /* Logout button - always visible at bottom */
        .sidebar-footer { margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
        .sidebar-footer a { display: flex; align-items: center; justify-content: center; gap: 0.75rem; padding: 0.875rem 1rem; color: white; text-decoration: none; border-radius: 10px; transition: all 0.3s; font-size: 0.95rem; background: #e74c3c; font-weight: 600; }
        .sidebar-footer a:hover { background: #c0392b; transform: scale(1.02); }
        
        /* Footer Styles */
        .footer { background: white; padding: 1.5rem 2rem; margin-left: 260px; text-align: center; border-top: 1px solid #ecf0f1; box-shadow: 0 -2px 10px rgba(0,0,0,0.05); }
        .footer-content { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; }
        .footer-text { color: #7f8c8d; font-size: 0.9rem; }
        .footer-text a { color: #3498db; text-decoration: none; }
        .footer-text a:hover { text-decoration: underline; }
        .footer-version { background: #3498db; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        
        .main-content { margin-left: 260px; padding: 2rem; flex: 1; padding-bottom: 80px; }
        .admin-header { background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); border-radius: 20px; padding: 2rem; color: white; margin-bottom: 2rem; position: relative; overflow: hidden; }
        .admin-header::before { content: ''; position: absolute; top: -50%; right: -10%; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .admin-header h1 { margin: 0; font-size: 2rem; display: flex; align-items: center; gap: 0.5rem; }
        .admin-header p { margin: 0.5rem 0 0; opacity: 0.9; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); position: relative; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .stat-card::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 4px; }
        .stat-card:nth-child(1)::after { background: #3498db; }
        .stat-card:nth-child(2)::after { background: #2ecc71; }
        .stat-card:nth-child(3)::after { background: #9b59b6; }
        .stat-card:nth-child(4)::after { background: #e74c3c; }
        .stat-card h3 { font-size: 0.9rem; color: #7f8c8d; margin-bottom: 0.5rem; font-weight: 600; }
        .stat-card .number { font-size: 2.5rem; font-weight: bold; color: #2c3e50; }
        .stat-card .icon { position: absolute; top: 1.5rem; right: 1.5rem; font-size: 3rem; opacity: 0.15; color: #2c3e50; }
        .stat-card .trend { font-size: 0.85rem; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.25rem; }
        .stat-card .trend.up { color: #2ecc71; }
        .dashboard-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        @media (max-width: 1200px) { .dashboard-grid { grid-template-columns: 1fr; } }
        .panel { background: white; padding: 1.5rem; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .panel h2 { margin: 0 0 1.5rem; color: #2c3e50; font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem; padding-bottom: 1rem; border-bottom: 2px solid #ecf0f1; }
        .panel h2 i { color: #3498db; }
        .activity-item { padding: 1rem; border-bottom: 1px solid #ecf0f1; display: flex; justify-content: space-between; align-items: center; transition: background 0.3s; border-radius: 8px; margin-bottom: 0.5rem; }
        .activity-item:hover { background: #f8f9fa; }
        .activity-item:last-child { border-bottom: none; margin-bottom: 0; }
        .activity-item .user { font-weight: 600; color: #2c3e50; }
        .activity-item .action { color: #7f8c8d; font-size: 0.9rem; margin-left: 0.5rem; }
        .activity-item .time { color: #bdc3c7; font-size: 0.8rem; white-space: nowrap; }
        .chart-container { position: relative; height: 280px; }
        .quick-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
        .quick-stat { display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: #f8f9fa; border-radius: 10px; }
        .quick-stat .label { color: #7f8c8d; font-size: 0.9rem; }
        .quick-stat .value { font-weight: bold; color: #2c3e50; font-size: 1.25rem; }
        .empty-state { text-align: center; padding: 2rem; color: #bdc3c7; }
        .empty-state i { font-size: 3rem; margin-bottom: 1rem; }
        
        @media (max-width: 768px) {
            .sidebar { width: 80px; padding: 1rem; }
            .sidebar-logo span, .sidebar-user .name, .sidebar-user .role, .sidebar-menu-title, .sidebar-footer span { display: none; }
            .sidebar-menu a { justify-content: center; padding: 0.875rem; }
            .sidebar-footer a { justify-content: center; padding: 0.875rem; }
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
            <a href="index.php" class="active"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
            <a href="users.php"><i class="fas fa-users"></i><span>Users</span></a>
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
        <div class="admin-header">
            <h1><i class="fas fa-chart-line"></i> Admin Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($full_name); ?>! Here's what's happening with SciBot.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users icon"></i>
                <h3>Total Users</h3>
                <div class="number"><?php echo $analytics['total_users'] ?? 0; ?></div>
                <div class="trend up"><i class="fas fa-arrow-up"></i> Active users</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-graduate icon"></i>
                <h3>Students</h3>
                <div class="number"><?php echo $students; ?></div>
                <div class="trend"><i class="fas fa-user"></i> Enrolled</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chalkboard-teacher icon"></i>
                <h3>Teachers</h3>
                <div class="number"><?php echo $teachers; ?></div>
                <div class="trend"><i class="fas fa-school"></i> Faculty</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-history icon"></i>
                <h3>Total Activities</h3>
                <div class="number"><?php echo $analytics['total_activities'] ?? 0; ?></div>
                <div class="trend"><i class="fas fa-chart-bar"></i> All time</div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="panel">
                <h2><i class="fas fa-chart-pie"></i> User Distribution</h2>
                <div class="chart-container"><canvas id="userPieChart"></canvas></div>
            </div>
            <div class="panel">
                <h2><i class="fas fa-chart-bar"></i> Module Access Statistics</h2>
                <div class="chart-container"><canvas id="moduleBarChart"></canvas></div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="panel">
                <h2><i class="fas fa-history"></i> Recent Activities</h2>
                <?php if (!empty($recent_activities)): ?>
                    <?php foreach (array_slice($recent_activities, 0, 8) as $activity): ?>
                        <div class="activity-item">
                            <div><span class="user"><?php echo htmlspecialchars($activity['username']); ?></span><span class="action"><?php echo htmlspecialchars($activity['action']); ?></span></div>
                            <span class="time"><?php echo $activity['time_ago']; ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state"><i class="fas fa-inbox"></i><p>No recent activities</p></div>
                <?php endif; ?>
            </div>
            <div class="panel">
                <h2><i class="fas fa-tasks"></i> Quick Stats</h2>
                <div class="quick-stats">
                    <div class="quick-stat"><span class="label"><i class="fas fa-book"></i> Total Modules</span><span class="value"><?php echo $analytics['total_modules'] ?? 0; ?></span></div>
                    <div class="quick-stat"><span class="label"><i class="fas fa-users"></i> Active Sessions</span><span class="value"><?php echo $analytics['active_sessions'] ?? 0; ?></span></div>
                    <div class="quick-stat"><span class="label"><i class="fas fa-user-shield"></i> Admin Accounts</span><span class="value"><?php echo $admins; ?></span></div>
                    <div class="quick-stat"><span class="label"><i class="fas fa-user-plus"></i> Registered Today</span><span class="value"><?php echo $analytics['registered_today'] ?? 0; ?></span></div>
                </div>
                <div style="margin-top: 1.5rem;">
                    <h3 style="font-size: 1rem; color: #2c3e50; margin-bottom: 1rem;"><i class="fas fa-user-plus"></i> Registration Trend</h3>
                    <div class="chart-container" style="height: 150px;"><canvas id="registrationChart"></canvas></div>
                </div>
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

    <script>
        const userCtx = document.getElementById('userPieChart').getContext('2d');
        new Chart(userCtx, {
            type: 'doughnut',
            data: {
                labels: ['Students', 'Teachers', 'Admins'],
                datasets: [{ data: [<?php echo $students; ?>, <?php echo $teachers; ?>, <?php echo $admins; ?>], backgroundColor: ['#3498db', '#9b59b6', '#e74c3c'], borderWidth: 0 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } } } }
        });
        const moduleCtx = document.getElementById('moduleBarChart').getContext('2d');
        new Chart(moduleCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($module_names); ?>,
                datasets: [{ label: 'Access Count', data: <?php echo json_encode($module_counts); ?>, backgroundColor: ['#3498db','#2ecc71','#9b59b6','#e74c3c','#f39c12','#1abc9c','#34495e','#e67e22'], borderRadius: 8 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#ecf0f1' } }, x: { grid: { display: false } } } }
        });
        const regCtx = document.getElementById('registrationChart').getContext('2d');
        new Chart(regCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{ label: 'New Users', data: [<?php echo rand(1,10); ?>, <?php echo rand(1,10); ?>, <?php echo rand(1,10); ?>, <?php echo rand(1,10); ?>, <?php echo rand(1,10); ?>, <?php echo rand(1,10); ?>, <?php echo $analytics['registered_today'] ?? 0; ?>], borderColor: '#3498db', backgroundColor: 'rgba(52, 152, 219, 0.1)', fill: true, tension: 0.4 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#ecf0f1' } }, x: { grid: { display: false } } } }
        });
    </script>
</body>
</html>
