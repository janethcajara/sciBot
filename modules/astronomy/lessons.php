<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/session.php';

Session::start();
Session::requireLogin();

$user_role = Session::getUserRole();
$username = Session::get('username');
$full_name = Session::get('full_name');

$module_name = 'Astronomy';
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
    <title>Interactive Lessons - Astronomy - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .lessons-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .lesson-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            border-radius: 20px;
            padding: 3rem;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .lesson-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0IiBoZWlnaHQ9IjQiPgo8cmVjdCB3aWR0aD0iNCIgaGVpZ2h0PSI0IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDUiLz4KPC9zdmc+');
        }

        .lesson-header h1 {
            margin: 0;
            font-size: 2.5rem;
            position: relative;
            z-index: 1;
        }

        .lesson-header p {
            margin: 1rem 0 0;
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .lessons-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .lesson-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .lesson-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .lesson-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .lesson-image i {
            font-size: 4rem;
            color: white;
            opacity: 0.8;
        }

        .lesson-image .solar { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .lesson-image .stars { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .lesson-image .galaxy { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .lesson-image .space { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .lesson-image .universe { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
        .lesson-image .telescope { background: linear-gradient(135deg, #d299c2 0%, #fef9d7 100%); }

        .lesson-content {
            padding: 1.5rem;
        }

        .lesson-content h3 {
            margin: 0 0 0.5rem;
            color: #2c3e50;
            font-size: 1.25rem;
        }

        .lesson-content p {
            color: #7f8c8d;
            margin: 0 0 1rem;
            line-height: 1.6;
        }

        .lesson-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #ecf0f1;
        }

        .lesson-duration {
            color: #95a5a6;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-start {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-start:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .progress-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .progress-section h2 {
            margin: 0 0 1.5rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .progress-bar-container {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .progress-item {
            flex: 1;
            min-width: 150px;
            text-align: center;
        }

        .progress-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: conic-gradient(#667eea var(--progress), #ecf0f1 0);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            position: relative;
        }

        .progress-circle::before {
            content: '';
            position: absolute;
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
        }

        .progress-circle span {
            position: relative;
            z-index: 1;
            font-weight: bold;
            color: #2c3e50;
        }

        .progress-label {
            font-size: 0.9rem;
            color: #7f8c8d;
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

    <main class="lessons-container">
        <div class="lesson-header">
            <h1><i class="fas fa-meteor"></i> Interactive Astronomy Lessons</h1>
            <p>Explore the wonders of the universe through our interactive lessons and simulations.</p>
        </div>

        <div class="progress-section">
            <h2><i class="fas fa-chart-line"></i> Your Progress</h2>
            <div class="progress-bar-container">
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 75%;">
                        <span>75%</span>
                    </div>
                    <div class="progress-label">Solar System</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 50%;">
                        <span>50%</span>
                    </div>
                    <div class="progress-label">Stars</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 25%;">
                        <span>25%</span>
                    </div>
                    <div class="progress-label">Galaxies</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 0%;">
                        <span>0%</span>
                    </div>
                    <div class="progress-label">Space Exploration</div>
                </div>
            </div>
        </div>

        <div class="lessons-grid">
            <div class="lesson-card">
                <div class="lesson-image solar">
                    <i class="fas fa-sun"></i>
                </div>
                <div class="lesson-content">
                    <h3>The Solar System</h3>
                    <p>Explore our solar system with interactive 3D models of the Sun, planets, moons, and asteroids.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 30 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('solar')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image stars">
                    <i class="fas fa-star"></i>
                </div>
                <div class="lesson-content">
                    <h3>Stars and Stellar Evolution</h3>
                    <p>Learn about the life cycle of stars from birth to death, including supernovae and black holes.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 45 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('stars')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image galaxy">
                    <i class="fas fa-galaxy"></i>
                </div>
                <div class="lesson-content">
                    <h3>Galaxies and the Universe</h3>
                    <p>Discover the structure of galaxies, the Milky Way, and the large-scale structure of the universe.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 40 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('galaxies')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image space">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="lesson-content">
                    <h3>Space Exploration</h3>
                    <p>Journey through the history of space exploration, from the first satellite to Mars missions.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 35 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('exploration')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image universe">
                    <i class="fas fa-globe-americas"></i>
                </div>
                <div class="lesson-content">
                    <h3>Cosmology</h3>
                    <p>Explore the origins of the universe, the Big Bang theory, and the ultimate fate of the cosmos.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 50 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('cosmology')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image telescope">
                    <i class="fas fa-binoculars"></i>
                </div>
                <div class="lesson-content">
                    <h3>Telescopes and Observatories</h3>
                    <p>Learn about different types of telescopes and how they help us observe the universe.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 25 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('telescopes')">Start Lesson</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function startLesson(lessonName) {
            window.location.href = 'lesson_viewer.php?lesson=' + lessonName;
        }
    </script>
</body>
</html>
