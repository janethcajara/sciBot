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

// Sample test questions
$questions = [
    [
        'question' => 'What is the chemical symbol for water?',
        'options' => ['H2O', 'CO2', 'NaCl', 'O2'],
        'correct' => 0
    ],
    [
        'question' => 'What is the atomic number of Carbon?',
        'options' => ['4', '6', '8', '12'],
        'correct' => 1
    ],
    [
        'question' => 'Which element has the chemical symbol "Fe"?',
        'options' => ['Gold', 'Silver', 'Iron', 'Copper'],
        'correct' => 2
    ],
    [
        'question' => 'What type of bond forms when electrons are shared between atoms?',
        'options' => ['Ionic bond', 'Covalent bond', 'Metallic bond', 'Hydrogen bond'],
        'correct' => 1
    ],
    [
        'question' => 'What is the pH of neutral water?',
        'options' => ['0', '7', '14', '1'],
        'correct' => 1
    ],
    [
        'question' => 'Which gas is released when an acid reacts with a metal?',
        'options' => ['Oxygen', 'Nitrogen', 'Hydrogen', 'Carbon Dioxide'],
        'correct' => 2
    ],
    [
        'question' => 'What is the chemical formula for table salt?',
        'options' => ['NaCl', 'KCl', 'CaCl2', 'MgCl2'],
        'correct' => 0
    ],
    [
        'question' => 'Which element is the most abundant in the Earth\'s atmosphere?',
        'options' => ['Oxygen', 'Carbon', 'Nitrogen', 'Hydrogen'],
        'correct' => 2
    ],
    [
        'question' => 'What is a catalyst?',
        'options' => ['A type of bond', 'A substance that speeds up a reaction', 'A type of element', 'A chemical formula'],
        'correct' => 1
    ],
    [
        'question' => 'What is the process called when a solid changes directly to a gas?',
        'options' => ['Melting', 'Evaporation', 'Sublimation', 'Condensation'],
        'correct' => 2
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
    <title>Chemistry Test - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .test-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .test-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            border-color: #f5576c;
            background: #fff5f5;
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
            accent-color: #f5576c;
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
        }

        .btn-retry {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            <h1><i class="fas fa-atom"></i> Chemistry Test</h1>
            <p>Test your knowledge of chemistry with this 10-question quiz!</p>
        </div>

        <?php if ($submitted): ?>
            <div class="result-card">
                <div class="result-score"><?php echo $percentage; ?>%</div>
                <div class="result-message">
                    <?php if ($percentage >= 80): ?>
                        Excellent! You passed with flying colors! ⚗️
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
