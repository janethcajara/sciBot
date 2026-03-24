<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/session.php';

Session::start();
Session::requireLogin();

$user_role = Session::getUserRole();
$username = Session::get('username');
$full_name = Session::get('full_name');

$module_name = 'Biology';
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
    <title>Interactive Lessons - Biology - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .lessons-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .lesson-header {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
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

        .lesson-image.cell { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .lesson-image.genetics { background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%); }
        .lesson-image.evolution { background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%); }
        .lesson-image.ecology { background: linear-gradient(135deg, #2b5876 0%, #4e4376 100%); }
        .lesson-image.anatomy { background: linear-gradient(135deg, #f857a6 0%, #ff5858 100%); }
        .lesson-image.botanic { background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%); }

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
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-start:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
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
            background: conic-gradient(#11998e var(--progress), #ecf0f1 0);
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
            <h1><i class="fas fa-dna"></i> Interactive Biology Lessons</h1>
            <p>Explore the living world through our interactive lessons and simulations.</p>
        </div>

        <div class="progress-section">
            <h2><i class="fas fa-chart-line"></i> Your Progress</h2>
            <div class="progress-bar-container">
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 60%;">
                        <span>60%</span>
                    </div>
                    <div class="progress-label">Cell Biology</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 40%;">
                        <span>40%</span>
                    </div>
                    <div class="progress-label">Genetics</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 80%;">
                        <span>80%</span>
                    </div>
                    <div class="progress-label">Evolution</div>
                </div>
                <div class="progress-item">
                    <div class="progress-circle" style="--progress: 20%;">
                        <span>20%</span>
                    </div>
                    <div class="progress-label">Human Anatomy</div>
                </div>
            </div>
        </div>

        <div class="lessons-grid">
            <div class="lesson-card">
                <div class="lesson-image cell">
                    <i class="fas fa-cell"></i>
                </div>
                <div class="lesson-content">
                    <h3>Cell Biology</h3>
                    <p>Explore the structure and function of cells, organelles, and cellular processes.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 35 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('cell')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image genetics">
                    <i class="fas fa-dna"></i>
                </div>
                <div class="lesson-content">
                    <h3>Genetics</h3>
                    <p>Learn about DNA, genes, heredity, and genetic disorders.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 45 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('genetics')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image evolution">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="lesson-content">
                    <h3>Evolution</h3>
                    <p>Discover the theory of evolution, natural selection, and biodiversity.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 40 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('evolution')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image ecology">
                    <i class="fas fa-tree"></i>
                </div>
                <div class="lesson-content">
                    <h3>Ecology</h3>
                    <p>Understand ecosystems, food chains, and environmental interactions.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 30 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('ecology')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image anatomy">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="lesson-content">
                    <h3>Human Anatomy</h3>
                    <p>Explore the structure and systems of the human body.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 50 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('anatomy')">Start Lesson</a>
                    </div>
                </div>
            </div>

            <div class="lesson-card">
                <div class="lesson-image botanic">
                    <i class="fas fa-seedling"></i>
                </div>
                <div class="lesson-content">
                    <h3>Plant Biology</h3>
                    <p>Learn about plant structure, photosynthesis, and reproduction.</p>
                    <div class="lesson-meta">
                        <span class="lesson-duration"><i class="fas fa-clock"></i> 35 mins</span>
                        <a href="#" class="btn-start" onclick="startLesson('plants')">Start Lesson</a>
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
