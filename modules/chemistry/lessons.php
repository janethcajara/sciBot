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
    <title>Interactive Lessons - Chemistry - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .lessons-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .lesson-header {
            background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%);
            border-radius: 20px;
            padding: 3rem;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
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

        .lesson-image.atomic { background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%); }
        .lesson-image.periodic { background: linear-gradient(135deg, #F12711 0%, #f5af19 100%); }
        .lesson-image.bonding { background: linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%); }
        .lesson-image.reactions { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); }
        .lesson-image.organic { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .lesson-image.acids { background: linear-gradient(135deg, #e65c00 0%, #F9D423 100%); }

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
            background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-start:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(142, 45, 226, 0.4);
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
            background: conic-gradient(#8E2DE2 var(--progress), #ecf0f1 0);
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
            <h1><i class="fas fa-atom"></i> Interactive Chemistry Lessons</h1>
            <p>Discover the building blocks of matter through our interactive lessons and simulations.</p>
        </div>

        <div class="progress-section">
            <h2><i class="fas fa-chart-line"></i> Your Progress</h2>
            <div class="progress-bar-container">
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 70%;">
                        <span>70%</span>
                    </div>
                    <div class="progress-label">Atomic Theory</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 50%;">
                        <span>50%</span>
                    </div>
                    <div class="progress-label">Chemical Bonding</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 30%;">
                        <span>30%</span>
                    </div>
                    <div class="progress-label">Organic Chemistry</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 0%;">
                        <span>0%</span>
                    </div>
                    <div class="progress-label">Acids & Bases</div>
                </div>
            </div>
        </div>

        <div class="lessons-grid">
            <div class="lesson-card">
                <div class="lesson-image atomic">
                    <i class="fas fa-atom"></i>
                </div>
                <div class="lesson-content">
                    <h3>Atomic Structure</h3>
                    <p>Explore the structure of atoms, subatomic particles, and electron configurations.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 40 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('atomic')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image periodic">
                    <i class="fas fa-flask"></i>
                </div>
                <div class="lesson-content">
                    <h3>Periodic Table</h3>
                    <p>Master the periodic table, element properties, and periodic trends.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 35 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('periodic')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image bonding">
                    <i class="fas fa-link"></i>
                </div>
                <div class="lesson-content">
                    <h3>Chemical Bonding</h3>
                    <p>Learn about ionic, covalent, and metallic bonds.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 45 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('bonding')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image reactions">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="lesson-content">
                    <h3>Chemical Reactions</h3>
                    <p>Understand types of reactions, balancing equations, and reaction rates.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 50 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('reactions')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image organic">
                    <i class="fas fa-molecule"></i>
                </div>
                <div class="lesson-content">
                    <h3>Organic Chemistry</h3>
                    <p>Explore hydrocarbons, functional groups, and organic synthesis.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 55 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('organic')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image acids">
                    <i class="fas fa-vial"></i>
                </div>
                <div class="lesson-content">
                    <h3>Acids and Bases</h3>
                    <p>Learn about pH, titration, and acid-base reactions.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 40 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('acids')">Start Lesson</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function startLesson(lessonName) {
            alert('Starting lesson: ' + lessonName + '\n\nThis would launch the interactive ' + lessonName + ' simulation!');
        }
    </script>
</body>
</html>
