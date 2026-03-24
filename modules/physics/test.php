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

// Sample test questions
$questions = [
    [
        'question' => 'What is the SI unit of force?',
        'options' => ['Joule', 'Watt', 'Newton', 'Pascal'],
        'correct' => 2
    ],
    [
        'question' => 'What is the speed of light in vacuum?',
        'options' => ['300,000 km/s', '150,000 km/s', '450,000 km/s', '600,000 km/s'],
        'correct' => 0
    ],
    [
        'question' => 'What is Newton\'s first law of motion also known as?',
        'options' => ['Law of Acceleration', 'Law of Inertia', 'Law of Action-Reaction', 'Law of Gravity'],
        'correct' => 1
    ],
    [
        'question' => 'What is the formula for kinetic energy?',
        'options' => ['KE = mv', 'KE = 1/2mv²', 'KE = mgh', 'KE = Fd'],
        'correct' => 1
    ],
    [
        'question' => 'What type of lens is used to correct myopia?',
        'options' => ['Convex lens', 'Concave lens', 'Cylindrical lens', 'Bifocal lens'],
        'correct' => 1
    ],
    [
        'question' => 'What is the unit of electrical resistance?',
        'options' => ['Volt', 'Ampere', 'Ohm', 'Watt'],
        'correct' => 2
    ],
    [
        'question' => 'What is the acceleration due to gravity on Earth?',
        'options' => ['8.8 m/s²', '9.8 m/s²', '10.8 m/s²', '7.8 m/s²'],
        'correct' => 1
    ],
    [
        'question' => 'What type of wave is sound?',
        'options' => ['Electromagnetic wave', 'Longitudinal wave', 'Transverse wave', 'Standing wave'],
        'correct' => 1
    ],
    [
        'question' => 'What is the formula for Ohm\'s Law?',
        'options' => ['V = IR', 'P = IV', 'F = ma', 'E = mc²'],
        'correct' => 0
    ],
    [
        'question' => 'What is the absolute zero temperature in Celsius?',
        'options' => ['-273°C', '-100°C', '0°C', '-373°C'],
        'correct' => 0
    ]
];

$score = 0;
$total = count($questions);
$submitted = false;
$user_answers = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answers'])) {
    $user_answers = $_POST['answers'];
    $submitted = true;
    
    foreach ($questions as $index => $question) {
        if (isset($user_answers[$index]) && $user_answers[$index] == $question['correct']) {
            $score++;
        }
    }
    
    $percentage = round(($score / $total) * 100);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Physics Test - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .test-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .test-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
            text-align: center;
        }

        .test-header h1 {
            margin: 0;
            font-size: 2rem;
        }

        .test-header p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
        }

        .question-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .question-number {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            font-weight: bold;
            margin-right: 1rem;
        }

        .question-text {
            font-size: 1.1rem;
            color: #2c3e50;
            margin: 1rem 0;
            font-weight: 600;
        }

        .options-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .option-item {
            margin-bottom: 0.75rem;
        }

        .option-label {
            display: flex;
            align-items: center;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .option-label:hover {
            border-color: #764ba2;
            background: #f5f3ff;
        }

        .option-label.correct {
            border-color: #28a745;
            background: #d4edda;
        }

        .option-label.incorrect {
            border-color: #dc3545;
            background: #f8d7da;
        }

        .option-label input[type="radio"] {
            margin-right: 1rem;
            width: 20px;
            height: 20px;
            accent-color: #764ba2;
        }

        .result-card {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .result-score {
            font-size: 4rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .result-message {
            font-size: 1.5rem;
            color: #2c3e50;
            margin: 1rem 0;
        }

        .result-details {
            color: #7f8c8d;
            margin-bottom: 2rem;
        }

        .btn-test {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-test:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
        }

        .btn-retry {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin: 0.5rem;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin: 0.5rem;
            text-decoration: none;
            display: inline-block;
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

    <main class="test-container">
        <div class="test-header">
            <h1><i class="fas fa-atom"></i> Physics Test</h1>
            <p>Test your knowledge of physics with this 10-question quiz!</p>
        </div>

        <?php if ($submitted): ?>
            <div class="result-card">
                <div class="result-score"><?php echo $percentage; ?>%</div>
                <div class="result-message">
                    <?php if ($percentage >= 80): ?>
                        Excellent! You passed with flying colors! ⚛️
                    <?php elseif ($percentage >= 60): ?>
                        Good job! You passed! 👍
                    <?php else: ?>
                        Keep studying! You'll get there! 📚
                    <?php endif; ?>
                </div>
                <div class="result-details">
                    You answered <?php echo $score; ?> out of <?php echo $total; ?> questions correctly.
                </div>
                <a href="test.php" class="btn-retry"><i class="fas fa-redo"></i> Try Again</a>
                <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Module</a>
            </div>
            
            <!-- Show answers review -->
            <?php foreach ($questions as $index => $question): ?>
                <div class="question-card">
                    <span class="question-number"><?php echo $index + 1; ?></span>
                    <p class="question-text"><?php echo $question['question']; ?></p>
                    <ul class="options-list">
                        <?php foreach ($question['options'] as $optIndex => $option): ?>
                            <li class="option-item">
                                <label class="option-label <?php 
                                    if ($submitted) {
                                        if ($optIndex == $question['correct']) echo ' correct';
                                        elseif (isset($user_answers[$index]) && $user_answers[$index] == $optIndex) echo ' incorrect';
                                    }
                                ?>">
                                    <input type="radio" disabled <?php 
                                        if (isset($user_answers[$index]) && $user_answers[$index] == $optIndex) echo 'checked';
                                        if ($optIndex == $question['correct']) echo ' checked';
                                    ?>>
                                    <?php echo $option; ?>
                                    <?php if ($submitted && $optIndex == $question['correct']): ?>
                                        <i class="fas fa-check" style="margin-left: auto; color: #28a745;"></i>
                                    <?php elseif ($submitted && isset($user_answers[$index]) && $user_answers[$index] == $optIndex && $optIndex != $question['correct']): ?>
                                        <i class="fas fa-times" style="margin-left: auto; color: #dc3545;"></i>
                                    <?php endif; ?>
                                </label>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <form method="POST" action="">
                <?php foreach ($questions as $index => $question): ?>
                    <div class="question-card">
                        <span class="question-number"><?php echo $index + 1; ?></span>
                        <p class="question-text"><?php echo $question['question']; ?></p>
                        <ul class="options-list">
                            <?php foreach ($question['options'] as $optIndex => $option): ?>
                                <li class="option-item">
                                    <label class="option-label">
                                        <input type="radio" name="answers[<?php echo $index; ?>]" value="<?php echo $optIndex; ?>" required>
                                        <?php echo $option; ?>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn-test">
                        <i class="fas fa-check"></i> Submit Answers
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>
