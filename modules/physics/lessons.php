<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/session.php';

Session::start();
Session::requireLogin();

$user_role = Session::getUserRole();
$username = Session::get('username');
$full_name = Session::get('full_name');

$module_name = 'Physics';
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
    <title>Interactive Lessons - Physics - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .lessons-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .lesson-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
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

        .lesson-image.mechanics { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
        .lesson-image.electricity { background: linear-gradient(135deg, #f12711 0%, #f5af19 100%); }
        .lesson-image.thermo { background: linear-gradient(135deg, #ff9966 0%, #ff5e62 100%); }
        .lesson-image.optics { background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%); }
        .lesson-image.quantum { background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%); }
        .lesson-image.waves { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }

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
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-start:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(30, 60, 114, 0.4);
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
            background: conic-gradient(#1e3c72 var(--progress), #ecf0f1 0);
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
            <h1><i class="fas fa-cogs"></i> Interactive Physics Lessons</h1>
            <p>Explore the laws of the universe through our interactive lessons and simulations.</p>
        </div>

        <div class="progress-section">
            <h2><i class="fas fa-chart-line"></i> Your Progress</h2>
            <div class="progress-bar-container">
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 65%;">
                        <span>65%</span>
                    </div>
                    <div class="progress-label">Mechanics</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 45%;">
                        <span>45%</span>
                    </div>
                    <div class="progress-label">Electricity</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 30%;">
                        <span>30%</span>
                    </div>
                    <div class="progress-label">Thermodynamics</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 0%;">
                        <span>0%</span>
                    </div>
                    <div class="progress-label">Quantum Physics</div>
                </div>
            </div>
        </div>

        <div class="lessons-grid">
            <div class="lesson-card">
                <div class="lesson-image mechanics">
                    <i class="fas fa-car"></i>
                </div>
                <div class="lesson-content">
                    <h3>Mechanics</h3>
                    <p>Master Newton's laws, motion, energy, and momentum.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 45 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('mechanics')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image electricity">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="lesson-content">
                    <h3>Electricity and Magnetism</h3>
                    <p>Explore electric circuits, magnetic fields, and electromagnetic induction.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 50 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('electricity')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image thermo">
                    <i class="fas fa-temperature-high"></i>
                </div>
                <div class="lesson-content">
                    <h3>Thermodynamics</h3>
                    <p>Learn about heat, temperature, and the laws of thermodynamics.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 40 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('thermo')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image optics">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div class="lesson-content">
                    <h3>Optics</h3>
                    <p>Discover light, reflection, refraction, and optical instruments.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 35 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('optics')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image quantum">
                    <i class="fas fa-atom"></i>
                </div>
                <div class="lesson-content">
                    <h3>Quantum Physics</h3>
                    <p>Explore the strange world of quantum mechanics and wave-particle duality.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 55 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('quantum')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image waves">
                    <i class="fas fa-water"></i>
                </div>
                <div class="lesson-content">
                    <h3>Waves and Sound</h3>
                    <p>Understand wave properties, sound waves, and wave interference.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 40 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('waves')">Start Lesson</a>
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
