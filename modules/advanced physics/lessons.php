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
    $module = [
        'id' => 0,
        'name' => 'Advanced Physics',
        'description' => 'Explore advanced topics in physics.',
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interactive Lessons - Advanced Physics - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .lessons-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .lesson-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 3rem;
            color: white;
            margin-bottom: 2rem;
        }

        .lesson-header h1 {
            margin: 0;
            font-size: 2.5rem;
        }

        .lesson-header p {
            margin: 1rem 0 0;
            font-size: 1.1rem;
            opacity: 0.9;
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
        }

        .lesson-image i {
            font-size: 4rem;
            color: white;
            opacity: 0.8;
        }

        .lesson-image.quantum { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .lesson-image.relativity { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .lesson-image.particle { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .lesson-image.thermo { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .lesson-image.wave { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .lesson-image.nuclear { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }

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
            border: none;
            cursor: pointer;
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
            <h1><i class="fas fa-atom"></i> Interactive Advanced Physics Lessons</h1>
            <p>Explore the frontiers of physics with our interactive lessons and simulations.</p>
        </div>

        <div class="progress-section">
            <h2><i class="fas fa-chart-line"></i> Your Progress</h2>
            <div class="progress-bar-container">
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 60%;">
                        <span>60%</span>
                    </div>
                    <div class="progress-label">Quantum Mechanics</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 40%;">
                        <span>40%</span>
                    </div>
                    <div class="progress-label">Relativity</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 20%;">
                        <span>20%</span>
                    </div>
                    <div class="progress-label">Particle Physics</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 80%;">
                        <span>80%</span>
                    </div>
                    <div class="progress-label">Thermodynamics</div>
                </div>
            </div>
        </div>

        <div class="lessons-grid">
            <div class="lesson-card">
                <div class="lesson-image quantum">
                    <i class="fas fa-atom"></i>
                </div>
                <div class="lesson-content">
                    <h3>Quantum Mechanics</h3>
                    <p>Explore the fundamental principles of quantum physics, including wave-particle duality and uncertainty principle.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 45 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('quantum')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image relativity">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="lesson-content">
                    <h3>Special Relativity</h3>
                    <p>Learn about Einstein's theory of special relativity, time dilation, and mass-energy equivalence.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 40 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('relativity')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image particle">
                    <i class="fas fa-dot-circle"></i>
                </div>
                <div class="lesson-content">
                    <h3>Particle Physics</h3>
                    <p>Discover the subatomic world, fundamental particles, and the Standard Model.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 50 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('particle')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image thermo">
                    <i class="fas fa-thermometer-half"></i>
                </div>
                <div class="lesson-content">
                    <h3>Thermodynamics</h3>
                    <p>Understand the laws of thermodynamics, entropy, and heat transfer.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 35 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('thermo')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image wave">
                    <i class="fas fa-wave-square"></i>
                </div>
                <div class="lesson-content">
                    <h3>Wave Mechanics</h3>
                    <p>Explore wave phenomena including interference, diffraction, and resonance.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 30 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('wave')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image nuclear">
                    <i class="fas fa-radiation"></i>
                </div>
                <div class="lesson-content">
                    <h3>Nuclear Physics</h3>
                    <p>Learn about nuclear structure, radioactivity, and nuclear energy.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 40 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('nuclear')">Start Lesson</a>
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
