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
        'name' => 'Advanced Physics'
    ];
}

// Get lesson name from URL parameter
$lesson = isset($_GET['lesson']) ? $_GET['lesson'] : '';

// Log activity
if (!empty($lesson) && isset($_SESSION['user_id'])) {
    Functions::logActivity($_SESSION['user_id'], $module['id'], 'Started lesson: ' . $lesson);
}

// Lesson content data
$lessons = [
    'quantum' => [
        'title' => 'Quantum Mechanics',
        'icon' => 'fa-atom',
        'duration' => '45 mins',
        'content' => '
            <h2><i class="fas fa-atom"></i> Quantum Mechanics</h2>
            <p>Quantum mechanics is a fundamental theory in physics that describes nature at the smallest scales of energy levels of atoms and subatomic particles.</p>
            
            <h3>Key Principles</h3>
            
            <div class="info-box">
                <h4>Wave-Particle Duality</h4>
                <p>Light and matter can exhibit both wave-like and particle-like behavior depending on how they are observed.</p>
            </div>
            
            <div class="info-box">
                <h4>The Uncertainty Principle</h4>
                <p>Heisenberg\'s uncertainty principle states that certain pairs of physical properties, like position and momentum, cannot both be known to arbitrary precision.</p>
            </div>
            
            <div class="info-box">
                <h4>Quantum Superposition</h4>
                <p>A quantum system can exist in multiple states simultaneously until it is measured.</p>
            </div>
            
            <h3>Key Concepts</h3>
            <ul>
                <li><strong>Wave Function:</strong> Mathematical description of quantum state</li>
                <li><strong>Quantization:</strong> Energy comes in discrete packets called quanta</li>
                <li><strong>Entanglement:</strong> Particles can be connected across vast distances</li>
                <li><strong>Tunneling:</strong> Particles can pass through barriers they classically could not</li>
            </ul>
            
            <h3>Applications</h3>
            <p>Quantum mechanics is the foundation of:</p>
            <ul>
                <li>Semiconductors and computers</li>
                <li>Lasers</li>
                <li>MRI machines</li>
                <li>Quantum computing</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'Who developed the uncertainty principle?', 'options' => ['Einstein', 'Newton', 'Heisenberg', 'Bohr'], 'correct' => 2],
            ['question' => 'What is wave-particle duality?', 'options' => ['Particles behaving like waves', 'Waves behaving like particles', 'Both A and B', 'Neither'], 'correct' => 2],
            ['question' => 'What is quantum superposition?', 'options' => ['One state at a time', 'Multiple states at once', 'No state', 'Random state'], 'correct' => 1]
        ]
    ],
    'relativity' => [
        'title' => 'Special Relativity',
        'icon' => 'fa-clock',
        'duration' => '40 mins',
        'content' => '
            <h2><i class="fas fa-clock"></i> Special Relativity</h2>
            <p>Einstein\'s theory of special relativity revolutionized our understanding of space, time, and energy.</p>
            
            <h3>Two Postulates</h3>
            
            <div class="info-box">
                <h4>Principle of Relativity</h4>
                <p>The laws of physics are the same for all observers moving at constant velocity.</p>
            </div>
            
            <div class="info-box">
                <h4>Speed of Light</h4>
                <p>The speed of light in vacuum is constant for all observers, regardless of their motion.</p>
            </div>
            
            <h3>Key Effects</h3>
            
            <div class="info-box">
                <h4>Time Dilation</h4>
                <p>Time passes slower for objects moving at high speeds relative to a stationary observer.</p>
            </div>
            
            <div class="info-box">
                <h4>Length Contraction</h4>
                <p>Objects appear shorter in the direction of motion when moving at relativistic speeds.</p>
            </div>
            
            <div class="info-box">
                <h4>Mass-Energy Equivalence</h4>
                <p>Einstein\'s famous equation: E = mc², showing mass and energy are equivalent.</p>
            </div>
            
            <h3>Consequences</h3>
            <ul>
                <li>No object can travel at or beyond the speed of light</li>
                <li>Mass increases with velocity</li>
                <li>Time is relative to the observer</li>
                <li>Simultaneity is relative</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'What is E = mc²?', 'options' => ['Mass-Energy equivalence', 'Energy formula', 'Velocity formula', 'Time formula'], 'correct' => 0],
            ['question' => 'What happens to time at high speeds?', 'options' => ['Speeds up', 'Slows down', 'Stops', 'Reverses'], 'correct' => 1],
            ['question' => 'What is the speed of light?', 'options' => ['300,000 km/s', '150,000 km/s', '500,000 km/s', '100,000 km/s'], 'correct' => 0]
        ]
    ],
    'particle' => [
        'title' => 'Particle Physics',
        'icon' => 'fa-dot-circle',
        'duration' => '50 mins',
        'content' => '
            <h2><i class="fas fa-dot-circle"></i> Particle Physics</h2>
            <p>Particle physics studies the fundamental particles that make up all matter in the universe.</p>
            
            <h3>The Standard Model</h3>
            <p>The Standard Model classifies all known elementary particles into two groups:</p>
            
            <div class="info-box">
                <h4>Fermions</h4>
                <p>Particles that make up matter (quarks and leptons)</p>
            </div>
            
            <div class="info-box">
                <h4>Bosons</h4>
                <p>Particles that mediate forces (photon, gluon, W/Z, Higgs)</p>
            </div>
            
            <h3>Fundamental Forces</h3>
            <ul>
                <li><strong>Electromagnetic:</strong> Mediated by photons</li>
                <li><strong>Strong Nuclear:</strong> Mediated by gluons (holds nuclei together)</li>
                <li><strong>Weak Nuclear:</strong> Mediated by W and Z bosons (radioactive decay)</li>
                <li><strong>Gravity:</strong> Mediated by graviton (not yet discovered)</li>
            </ul>
            
            <h3>Quarks</h3>
            <p>Six types: up, down, charm, strange, top, bottom. Protons and neutrons are made of quarks.</p>
            
            <h3>Leptons</h3>
            <p>Six types: electron, muon, tau, and their neutrinos.</p>
        ',
        'quiz' => [
            ['question' => 'What particle mediates electromagnetic force?', 'options' => ['Electron', 'Photon', 'Gluon', 'Higgs'], 'correct' => 1],
            ['question' => 'What are protons made of?', 'options' => ['Electrons', 'Quarks', 'Neutrons', 'Photons'], 'correct' => 1],
            ['question' => 'What gives particles mass?', 'options' => ['Electron', 'Higgs boson', 'Photon', 'Gluon'], 'correct' => 1]
        ]
    ],
    'thermo' => [
        'title' => 'Thermodynamics',
        'icon' => 'fa-thermometer-half',
        'duration' => '35 mins',
        'content' => '
            <h2><i class="fas fa-thermometer-half"></i> Thermodynamics</h2>
            <p>Thermodynamics is the study of heat, work, and temperature, and their relationship to energy.</p>
            
            <h3>The Four Laws</h3>
            
            <div class="info-box">
                <h4>Zeroth Law</h4>
                <p>If two systems are each in thermal equilibrium with a third, they are in thermal equilibrium with each other.</p>
            </div>
            
            <div class="info-box">
                <h4>First Law</h4>
                <p>Energy cannot be created or destroyed, only transformed (ΔU = Q - W).</p>
            </div>
            
            <div class="info-box">
                <h4>Second Law</h4>
                <p>Entropy (disorder) always increases in an isolated system.</p>
            </div>
            
            <div class="info-box">
                <h4>Third Law</h4>
                <p>As temperature approaches absolute zero, entropy approaches a constant minimum.</p>
            </div>
            
            <h3>Key Concepts</h3>
            <ul>
                <li><strong>Heat:</strong> Transfer of thermal energy</li>
                <li><strong>Work:</strong> Energy transferred by force</li>
                <li><strong>Entropy:</strong> Measure of disorder</li>
                <li><strong>Temperature:</strong> Measure of average kinetic energy</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'What does the First Law of Thermodynamics state?', 'options' => ['Energy is created', 'Energy is destroyed', 'Energy is conserved', 'Entropy increases'], 'correct' => 2],
            ['question' => 'What is entropy?', 'options' => ['Energy', 'Temperature', 'Disorder', 'Work'], 'correct' => 2],
            ['question' => 'What is absolute zero?', 'options' => ['0°C', '0K', '100K', '273K'], 'correct' => 1]
        ]
    ],
    'wave' => [
        'title' => 'Wave Mechanics',
        'icon' => 'fa-wave-square',
        'duration' => '30 mins',
        'content' => '
            <h2><i class="fas fa-wave-square"></i> Wave Mechanics</h2>
            <p>Wave mechanics describes the behavior of waves, including light, sound, and matter waves.</p>
            
            <h3>Wave Properties</h3>
            
            <div class="info-box">
                <h4>Wavelength (λ)</h4>
                <p>Distance between successive peaks of a wave.</p>
            </div>
            
            <div class="info-box">
                <h4>Frequency (f)</h4>
                <p>Number of waves per second. Measured in Hertz (Hz).</p>
            </div>
            
            <div class="info-box">
                <h4>Amplitude</h4>
                <p>Height of the wave, related to energy.</p>
            </div>
            
            <h3>Wave Phenomena</h3>
            <ul>
                <li><strong>Interference:</strong> When waves overlap, they can amplify or cancel</li>
                <li><strong>Diffraction:</strong> Waves bend around obstacles</li>
                <li><strong>Resonance:</strong> When frequency matches natural frequency</li>
                <li><strong>Doppler Effect:</strong> Change in frequency due to motion</li>
            </ul>
            
            <h3>Electromagnetic Spectrum</h3>
            <p>Radio → Microwave → Infrared → Visible → UV → X-ray → Gamma Ray</p>
        ',
        'quiz' => [
            ['question' => 'What is wavelength?', 'options' => ['Wave height', 'Distance between peaks', 'Wave speed', 'Wave energy'], 'correct' => 1],
            ['question' => 'What is interference?', 'options' => ['Waves bending', 'Waves overlapping', 'Waves reflecting', 'Waves absorbing'], 'correct' => 1],
            ['question' => 'What is the Doppler Effect?', 'options' => ['Wave reflection', 'Frequency change due to motion', 'Wave diffraction', 'Wave interference'], 'correct' => 1]
        ]
    ],
    'nuclear' => [
        'title' => 'Nuclear Physics',
        'icon' => 'fa-radiation',
        'duration' => '40 mins',
        'content' => '
            <h2><i class="fas fa-radiation"></i> Nuclear Physics</h2>
            <p>Nuclear physics studies the structure, behavior, and interactions of atomic nuclei.</p>
            
            <h3>Atomic Nucleus</h3>
            <p>Composed of protons (positive charge) and neutrons (no charge). Together they are called nucleons.</p>
            
            <div class="info-box">
                <h4>Strong Nuclear Force</h4>
                <p>The strongest fundamental force, holding nucleons together in the nucleus.</p>
            </div>
            
            <h3>Radioactivity</h3>
            
            <div class="info-box">
                <h4>Alpha Decay</h4>
                <p>Emission of alpha particles (2 protons + 2 neutrons).</p>
            </div>
            
            <div class="info-box">
                <h4>Beta Decay</h4>
                <p>Conversion of neutron to proton or vice versa, emitting electrons or positrons.</p>
            </div>
            
            <div class="info-box">
                <h4>Gamma Decay</h4>
                <p>Emission of high-energy photons from excited nuclei.</p>
            </div>
            
            <h3>Nuclear Energy</h3>
            <ul>
                <li><strong>Fission:</strong> Splitting heavy nuclei (nuclear power plants)</li>
                <li><strong>Fusion:</strong> Combining light nuclei (Sun, hydrogen bombs)</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'What holds the nucleus together?', 'options' => ['Electromagnetic force', 'Gravity', 'Strong nuclear force', 'Weak nuclear force'], 'correct' => 2],
            ['question' => 'What is nuclear fission?', 'options' => ['Combining nuclei', 'Splitting nuclei', 'Emitting radiation', 'Absorbing particles'], 'correct' => 1],
            ['question' => 'What are alpha particles?', 'options' => ['Electrons', 'Photons', 'Helium nuclei', 'Neutrons'], 'correct' => 2]
        ]
    ]
];

// Get current lesson data
$current_lesson = isset($lessons[$lesson]) ? $lessons[$lesson] : null;

if (!$current_lesson) {
    header('Location: lessons.php');
    exit();
}

$score = 0;
$total = count($current_lesson['quiz']);
$submitted = false;
$user_answers = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answers'])) {
    $user_answers = $_POST['answers'];
    $submitted = true;
    
    foreach ($current_lesson['quiz'] as $index => $question) {
        if (isset($user_answers[$index]) && $user_answers[$index] == $question['correct']) {
            $score++;
        }
    }
    
    $percentage = round(($score / $total) * 100);
    
    // Log completion
    if (isset($_SESSION['user_id'])) {
        Functions::logActivity($_SESSION['user_id'], $module['id'], 'Completed lesson: ' . $lesson . ' with score: ' . $percentage . '%');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $current_lesson['title']; ?> - Advanced Physics - SciBot</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .lesson-viewer {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        .lesson-nav {
            background: white;
            border-radius: 16px;
            padding: 1rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .lesson-nav a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .lesson-content {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            line-height: 1.8;
        }
        
        .lesson-content h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
        }
        
        .lesson-content h3 {
            color: #34495e;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
        
        .lesson-content p, .lesson-content li {
            color: #555;
        }
        
        .info-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            color: white;
        }
        
        .info-box h4 {
            color: white;
            margin: 0 0 0.5rem;
        }
        
        .info-box p {
            color: rgba(255,255,255,0.9);
            margin: 0;
        }
        
        .quiz-section {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            margin-top: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .question-card {
            margin-bottom: 2rem;
        }
        
        .question-text {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .options-list {
            list-style: none;
            padding: 0;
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
            border-color: #667eea;
            background: #f8f9ff;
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
            accent-color: #667eea;
        }
        
        .btn-quiz {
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
        
        .btn-quiz:hover {
            transform: scale(1.05);
        }
        
        .result-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 3rem;
            text-align: center;
            color: white;
            margin-bottom: 2rem;
        }
        
        .result-score {
            font-size: 4rem;
            font-weight: bold;
        }
        
        .btn-retry, .btn-back {
            padding: 1rem 2rem;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            margin: 0.5rem;
            font-weight: 600;
        }
        
        .btn-retry {
            background: white;
            color: #667eea;
        }
        
        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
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

    <main class="lesson-viewer">
        <div class="lesson-nav">
            <a href="lessons.php"><i class="fas fa-arrow-left"></i> Back to Lessons</a>
            <span><i class="fas fa-clock"></i> <?php echo $current_lesson['duration']; ?></span>
        </div>
        
        <div class="lesson-content">
            <?php echo $current_lesson['content']; ?>
        </div>
        
        <div class="quiz-section">
            <h2><i class="fas fa-question-circle"></i> Lesson Quiz</h2>
            
            <?php if ($submitted): ?>
                <div class="result-card">
                    <div class="result-score"><?php echo $percentage; ?>%</div>
                    <p>You answered <?php echo $score; ?> out of <?php echo $total; ?> correctly.</p>
                    <a href="lesson_viewer.php?lesson=<?php echo $lesson; ?>" class="btn-retry">Try Again</a>
                    <a href="lessons.php" class="btn-back">Back to Lessons</a>
                </div>
                
                <?php foreach ($current_lesson['quiz'] as $index => $question): ?>
                    <div class="question-card">
                        <p class="question-text"><?php echo ($index + 1) . '. ' . $question['question']; ?></p>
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
                                        <?php endif; ?>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <form method="POST" action="">
                    <?php foreach ($current_lesson['quiz'] as $index => $question): ?>
                        <div class="question-card">
                            <p class="question-text"><?php echo ($index + 1) . '. ' . $question['question']; ?></p>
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
                        <button type="submit" class="btn-quiz">
                            <i class="fas fa-check"></i> Submit Answers
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>
