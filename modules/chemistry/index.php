<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/session.php';

Session::start();
Session::requireLogin();

$user_role = Session::getUserRole();
$username = Session::get('username');
$full_name = Session::get('full_name');

$module_name = 'Chemistry';
$module = Functions::getModuleByName($module_name, $user_role);

if (!$module) {
    header('Location: ' . BASE_URL . 'dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $module_name; ?> - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <div class="logo">
                <i class="fas fa-robot"></i>
                <span>SciBot</span>
            </div>
            <div class="nav-links">
                <a href="../../dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="../../search.php"><i class="fas fa-search"></i> Search</a>
                <a href="../../profile.php"><i class="fas fa-user"></i> Profile</a>
                <?php if ($user_role == 'admin'): ?>
                    <a href="../../admin/index.php"><i class="fas fa-cog"></i> Admin</a>
                <?php endif; ?>
                <a href="../../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <main class="container" style="padding-top: 80px;">
        <section class="module-header">
            <h1><?php echo $module['icon']; ?> <?php echo $module['name']; ?></h1>
            <p><?php echo $module['description']; ?></p>
        </section>

        <section class="module-content">
            <div class="content-grid">
                <div class="content-card">
                    <h3>Topics Covered</h3>
                    <ul>
                        <li>Atomic Structure</li>
                        <li>Chemical Reactions</li>
                        <li>Periodic Table</li>
                        <li>Organic Chemistry</li>
                        <li>Thermodynamics</li>
                    </ul>
                </div>
                <div class="content-card">
                    <h3>Interactive Lessons</h3>
                    <p>Engage with interactive chemistry lessons and experiments.</p>
                    <a href="lessons.php" class="btn">Start Learning</a>
                </div>
                <div class="content-card">
                    <h3>Practice Tests</h3>
                    <p>Test your knowledge with our chemistry practice tests.</p>
                    <a href="test.php" class="btn">Take Test</a>
                </div>
            </div>
        </section>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>
