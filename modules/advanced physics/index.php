<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/session.php';

Session::start();
Session::requireLogin();

$user_role = Session::getUserRole();
$username = Session::get('username');
$full_name = Session::get('full_name');

$module_name = 'Advanced Physics';
$module = Functions::getModuleByName($module_name, $user_role);

if (!$module) {
    // If module doesn't exist in database, use default values
    $module = [
        'name' => 'Advanced Physics',
        'description' => 'Explore advanced topics in physics including quantum mechanics, relativity, and more.',
        'icon' => '<i class="fas fa-atom"></i>'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $module['name']; ?> - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .module-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 3rem;
            color: white;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .module-header h1 {
            margin: 0;
            font-size: 2.5rem;
        }
        
        .module-header p {
            margin: 1rem 0 0;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .content-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .content-card h3 {
            color: #2c3e50;
            margin-top: 0;
        }
        
        .content-card ul {
            list-style: none;
            padding: 0;
        }
        
        .content-card li {
            padding: 0.5rem 0;
            color: #555;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .content-card li:last-child {
            border-bottom: none;
        }
        
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 1rem;
        }
        
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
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
        <div class="module-header">
            <h1><i class="fas fa-atom"></i> <?php echo $module['name']; ?></h1>
            <p><?php echo $module['description']; ?></p>
        </div>

        <div class="content-grid">
            <div class="content-card">
                <h3>Topics Covered</h3>
                <ul>
                    <li><i class="fas fa-flask"></i> Quantum Mechanics</li>
                    <li><i class="fas fa-clock"></i> Special Relativity</li>
                    <li><i class="fas fa-globe"></i> General Relativity</li>
                    <li><i class="fas fa-atom"></i> Particle Physics</li>
                    <li><i class="fas fa-wave-square"></i> Wave Mechanics</li>
                    <li><i class="fas fa-thermostat"></i> Thermodynamics</li>
                </ul>
            </div>
            <div class="content-card">
                <h3>Interactive Lessons</h3>
                <p>Engage with interactive physics lessons and simulations.</p>
                <a href="lessons.php" class="btn">Start Learning</a>
            </div>
            <div class="content-card">
                <h3>Practice Tests</h3>
                <p>Test your knowledge with our physics practice tests.</p>
                <a href="test.php" class="btn">Take Test</a>
            </div>
        </div>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>
