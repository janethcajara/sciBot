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

// Get lesson name from URL parameter
$lesson = isset($_GET['lesson']) ? $_GET['lesson'] : '';

// Log activity
if (!empty($lesson) && isset($_SESSION['user_id'])) {
    Functions::logActivity($_SESSION['user_id'], $module['id'], 'Started lesson: ' . $lesson);
}

// Lesson content data
$lessons = [
    'solar' => [
        'title' => 'The Solar System',
        'icon' => 'fa-sun',
        'duration' => '30 mins',
        'content' => '
            <h2><i class="fas fa-sun"></i> The Solar System</h2>
            <p>Our solar system consists of the Sun and everything that orbits, or travels around, the Sun. This includes the eight planets and their moons, dwarf planets, and countless asteroids, comets, and other small icy objects.</p>
            
            <h3>The Sun</h3>
            <p>The Sun is a star at the center of our solar system. It is a nearly perfect sphere of hot plasma, heated to incandescence by nuclear fusion reactions in its core. The Sun radiates this energy mainly as light and infrared radiation.</p>
            
            <h3>The Inner Planets</h3>
            <div class="info-box">
                <h4>Mercury</h4>
                <p>The smallest planet and closest to the Sun. A year on Mercury is just 88 Earth days!</p>
            </div>
            <div class="info-box">
                <h4>Venus</h4>
                <p>The hottest planet due to greenhouse gases. It spins backwards compared to other planets!</p>
            </div>
            <div class="info-box">
                <h4>Earth</h4>
                <p>Our home! The only known planet with liquid water on its surface and life.</p>
            </div>
            <div class="info-box">
                <h4>Mars</h4>
                <p>The Red Planet. Has the largest volcano in the solar system - Olympus Mons.</p>
            </div>
            
            <h3>The Outer Planets</h3>
            <div class="info-box">
                <h4>Jupiter</h4>
                <p>The largest planet. The Great Red Spot is a storm that has lasted for hundreds of years!</p>
            </div>
            <div class="info-box">
                <h4>Saturn</h4>
                <p>Famous for its beautiful ring system made of ice and rock.</p>
            </div>
            <div class="info-box">
                <h4>Uranus</h4>
                <p>An ice giant that rotates on its side!</p>
            </div>
            <div class="info-box">
                <h4>Neptune</h4>
                <p>The windiest planet with storms reaching 1,200 mph!</p>
            </div>
            
            <h3>Dwarf Planets</h3>
            <p>Beyond Neptune are dwarf planets like Pluto, Eris, and Ceres. In 2006, Pluto was reclassified from planet to dwarf planet.</p>
            
            <div class="activity-section">
                <h3><i class="fas fa-rocket"></i> Interactive Activity</h3>
                <p>Try to memorize the order of the planets using this mnemonic: <strong>"My Very Educated Mother Just Served Us Nine Pizzas"</strong></p>
                <p>Mercury, Venus, Earth, Mars, Jupiter, Saturn, Uranus, Neptune, Pluto (dwarf)</p>
            </div>
        ',
        'quiz' => [
            ['question' => 'Which planet is closest to the Sun?', 'options' => ['Venus', 'Mercury', 'Mars', 'Earth'], 'correct' => 1],
            ['question' => 'Which is the largest planet?', 'options' => ['Saturn', 'Neptune', 'Jupiter', 'Uranus'], 'correct' => 2],
            ['question' => 'Which planet has rings?', 'options' => ['Jupiter', 'Mars', 'Venus', 'Saturn'], 'correct' => 3]
        ]
    ],
    'stars' => [
        'title' => 'Stars and Stellar Evolution',
        'icon' => 'fa-star',
        'duration' => '45 mins',
        'content' => '
            <h2><i class="fas fa-star"></i> Stars and Stellar Evolution</h2>
            <p>Stars are massive, luminous spheres of plasma held together by gravity. They are the fundamental building blocks of galaxies and play a crucial role in the universe.</p>
            
            <h3>What is a Star?</h3>
            <p>A star is a celestial body that has sufficient mass for self-sustained nuclear fusion in its core. The Sun is our closest star, located about 150 million kilometers from Earth.</p>
            
            <h3>Stellar Evolution</h3>
            <p>Stars go through a life cycle that spans billions of years:</p>
            
            <div class="timeline">
                <div class="timeline-item">
                    <h4>1. Stellar Nebula</h4>
                    <p>A cloud of gas and dust in space. Gravity pulls the cloud together.</p>
                </div>
                <div class="timeline-item">
                    <h4>2. Protostar</h4>
                    <p>As the cloud collapses, it heats up and becomes a protostar.</p>
                </div>
                <div class="timeline-item">
                    <h4>3. Main Sequence Star</h4>
                    <p>Hydrogen fusion begins. Our Sun is in this stage! It will last about 10 billion years.</p>
                </div>
                <div class="timeline-item">
                    <h4>4. Red Giant</h4>
                    <p>When hydrogen runs out, the star expands and cools, becoming a red giant.</p>
                </div>
                <div class="timeline-item">
                    <h4>5. Planetary Nebula</h4>
                    <p>The outer layers blow away, leaving a hot, dense core.</p>
                </div>
                <div class="timeline-item">
                    <h4>6. White Dwarf</h4>
                    <p>A small, dense remnant that slowly cools over billions of years.</p>
                </div>
            </div>
            
            <h3>Massive Stars: Supernovae and Black Holes</h3>
            <p>Massive stars (>8 solar masses) end their lives in spectacular explosions called supernovae. What remains can become:</p>
            <ul>
                <li><strong>Neutron Star:</strong> Extremely dense, about 20 km diameter</li>
                <li><strong>Black Hole:</strong> So dense that nothing, not even light, can escape</li>
            </ul>
            
            <h3>Star Colors and Temperatures</h3>
            <p>Star colors indicate temperature:</p>
            <ul>
                <li><strong>Blue:</strong> Hottest (over 25,000°C)</li>
                <li><strong>White:</strong> Very hot (10,000°C)</li>
                <li><strong>Yellow:</strong> Medium (6,000°C) - Our Sun!</li>
                <li><strong>Orange:</strong> Cool (4,500°C)</li>
                <li><strong>Red:</strong> Coolest (3,000°C)</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'What is the Sun?', 'options' => ['A planet', 'A star', 'A moon', 'A nebula'], 'correct' => 1],
            ['question' => 'What happens when a massive star dies?', 'options' => ['Becomes a white dwarf', 'Creates a supernova', 'Stays the same', 'Disappears'], 'correct' => 1],
            ['question' => 'What color is the hottest star?', 'options' => ['Red', 'Yellow', 'Blue', 'White'], 'correct' => 2]
        ]
    ],
    'galaxies' => [
        'title' => 'Galaxies and the Universe',
        'icon' => 'fa-galaxy',
        'duration' => '40 mins',
        'content' => '
            <h2><i class="fas fa-galaxy"></i> Galaxies and the Universe</h2>
            <p>A galaxy is a massive system of stars, stellar remnants, interstellar gas, dust, and dark matter, all bound together by gravity.</p>
            
            <h3>Types of Galaxies</h3>
            
            <div class="info-box">
                <h4>Spiral Galaxies</h4>
                <p>Have spiral arms extending from a central bulge. Our Milky Way is a spiral galaxy! They contain young stars, dust, and gas.</p>
            </div>
            
            <div class="info-box">
                <h4>Elliptical Galaxies</h4>
                <p>Shaped like ellipses (elongated circles). They contain mostly old stars and little gas or dust.</p>
            </div>
            
            <div class="info-box">
                <h4>Irregular Galaxies</h4>
                <p>Do not have a distinct regular shape. Often result from gravitational interactions between galaxies.</p>
            </div>
            
            <h3>The Milky Way</h3>
            <p>The Milky Way is our home galaxy. It contains:</p>
            <ul>
                <li>100-400 billion stars</li>
                <li>Our Solar System</li>
                <li>Four spiral arms</li>
                <li>A supermassive black hole at the center (Sagittarius A*)</li>
            </ul>
            
            <h3>Galactic Neighborhood</h3>
            <p>The Milky Way is part of a group of galaxies called the Local Group, which includes:</p>
            <ul>
                <li>Andromeda Galaxy (largest, 2.5 million light-years away)</li>
                <li>Triangulum Galaxy</li>
                <li>Many smaller dwarf galaxies</li>
            </ul>
            
            <h3>The Observable Universe</h3>
            <p>The universe is incredibly vast:</p>
            <ul>
                <li>Estimated 100-400 billion galaxies</li>
                <li>Observable universe is about 93 billion light-years in diameter</li>
                <li>Age: about 13.8 billion years</li>
            </ul>
            
            <h3>Large-Scale Structure</h3>
            <p>Galaxies are not randomly distributed. They form:</p>
            <ul>
                <li><strong>Groups:</strong> Small collections of galaxies</li>
                <li><strong>Clusters:</strong> Hundreds to thousands of galaxies</li>
                <li><strong>Superclusters:</strong> Vast networks of galaxy clusters</li>
                <li><strong>Filaments:</strong> Thread-like structures between superclusters</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'What type of galaxy is the Milky Way?', 'options' => ['Elliptical', 'Spiral', 'Irregular', 'Lenticular'], 'correct' => 1],
            ['question' => 'What is at the center of our galaxy?', 'options' => ['A white dwarf', 'A black hole', 'A nebula', 'A supernova'], 'correct' => 1],
            ['question' => 'How old is the universe?', 'options' => ['4.5 billion years', '10 billion years', '13.8 billion years', '20 billion years'], 'correct' => 2]
        ]
    ],
    'exploration' => [
        'title' => 'Space Exploration',
        'icon' => 'fa-rocket',
        'duration' => '35 mins',
        'content' => '
            <h2><i class="fas fa-rocket"></i> Space Exploration</h2>
            <p>Space exploration is the use of astronomy and space technology to explore outer space. It has expanded our understanding of the universe and our place in it.</p>
            
            <h3>History of Space Exploration</h3>
            
            <div class="timeline">
                <div class="timeline-item">
                    <h4>1957: Sputnik 1</h4>
                    <p>First artificial satellite launched by the Soviet Union.</p>
                </div>
                <div class="timeline-item">
                    <h4>1961: Yuri Gagarin</h4>
                    <p>First human in space (Soviet Union).</p>
                </div>
                <div class="timeline-item">
                    <h4>1969: Apollo 11</h4>
                    <p>First humans walk on the Moon (Neil Armstrong, Buzz Aldrin).</p>
                </div>
                <div class="timeline-item">
                    <h4>1977: Voyager Probes</h4>
                    <p>Launched to explore the outer planets.</p>
                </div>
                <div class="timeline-item">
                    <h4>1990: Hubble Space Telescope</h4>
                    <p>Launched to observe distant galaxies and stars.</p>
                </div>
                <div class="timeline-item">
                    <h4>2012: Voyager 1</h4>
                    <p>First human-made object to enter interstellar space.</p>
                </div>
                <div class="timeline-item">
                    <h4>2020: SpaceX Crew Dragon</h4>
                    <p>First commercial spacecraft to carry astronauts.</p>
                </div>
            </div>
            
            <h3>Human Spaceflight</h3>
            <p>Humans have traveled to:</p>
            <ul>
                <li><strong>Low Earth Orbit:</strong> International Space Station (ISS)</li>
                <li><strong>The Moon:</strong> Apollo program (1969-1972)</li>
            </ul>
            
            <h3>Robotic Exploration</h3>
            <p>Unmanned spacecraft have visited:</p>
            <ul>
                <li>All eight planets</li>
                <li>Pluto and dwarf planets</li>
                <li>Asteroids and comets</li>
                <li>The Sun</li>
            </ul>
            
            <h3>Current Missions</h3>
            <div class="info-box">
                <h4>Mars Rovers</h4>
                <p>Perseverance and Curiosity are exploring Mars, looking for signs of past life.</p>
            </div>
            <div class="info-box">
                <h4>James Webb Space Telescope</h4>
                <p>Launched in 2021, studying the early universe and distant galaxies.</p>
            </div>
            
            <h3>Future of Space Exploration</h3>
            <p>Plans include:</p>
            <ul>
                <li>Returning humans to the Moon (Artemis program)</li>
                <li>Sending humans to Mars</li>
                <li>Mining asteroids for resources</li>
                <li>Space tourism</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'Who was the first human in space?', 'options' => ['Neil Armstrong', 'Yuri Gagarin', 'Buzz Aldrin', 'John Glenn'], 'correct' => 1],
            ['question' => 'What was the first artificial satellite?', 'options' => ['Apollo 1', 'Sputnik 1', 'Hubble', 'Voyager 1'], 'correct' => 1],
            ['question' => 'Which spacecraft first reached interstellar space?', 'options' => ['Apollo 11', 'Voyager 1', 'New Horizons', 'Cassini'], 'correct' => 1]
        ]
    ],
    'cosmology' => [
        'title' => 'Cosmology',
        'icon' => 'fa-globe-americas',
        'duration' => '50 mins',
        'content' => '
            <h2><i class="fas fa-globe-americas"></i> Cosmology</h2>
            <p>Cosmology is the scientific study of the origin, evolution, and large-scale structure of the universe.</p>
            
            <h3>The Big Bang Theory</h3>
            <p>The prevailing cosmological model explains the development of the universe from its earliest known periods:</p>
            
            <div class="timeline">
                <div class="timeline-item">
                    <h4>0 seconds: The Beginning</h4>
                    <p>The universe begins as an infinitely hot, dense point.</p>
                </div>
                <div class="timeline-item">
                    <h4>10⁻⁴³ seconds: Planck Epoch</h4>
                    <p>The earliest known time. Gravity is as strong as other forces.</p>
                </div>
                <div class="timeline-item">
                    <h4>380,000 years: Recombination</h4>
                    <p>The universe becomes transparent. Light can finally travel freely!</p>
                </div>
                <div class="timeline-item">
                    <h4>200 million years: First Stars</h4>
                    <p>The first stars and galaxies form.</p>
                </div>
                <div class="timeline-item">
                    <h4>9 billion years: Solar System Forms</h4>
                    <p>Our Sun and solar system form from a nebula.</p>
                </div>
                <div class="timeline-item">
                    <h4>13.8 billion years: Today</h4>
                    <p>The universe continues to expand and evolve.</p>
                </div>
            </div>
            
            <h3>Evidence for the Big Bang</h3>
            <ul>
                <li><strong>Cosmic Microwave Background (CMB):</strong> Radiation leftover from the early universe</li>
                <li><strong>Hubble\'s Law:</strong> Distant galaxies are moving away from us</li>
                <li><strong>Abundance of Light Elements:</strong> Hydrogen, helium, and lithium in the right proportions</li>
            </ul>
            
            <h3>The Fate of the Universe</h3>
            <p>Scientists propose several possible fates:</p>
            <ul>
                <li><strong>Big Freeze:</strong> The universe continues expanding until stars burn out</li>
                <li><strong>Big Crunch:</strong> Gravity pulls everything back together</li>
                <li><strong>Big Rip:</strong> Dark energy tears everything apart</li>
                <li><strong>Heat Death:</strong> Total entropy - no usable energy remains</li>
            </ul>
            
            <h3>Dark Matter and Dark Energy</h3>
            <p>Most of the universe is invisible!</p>
            <ul>
                <li><strong>Dark Matter (27%):</strong> Invisible mass that holds galaxies together</li>
                <li><strong>Dark Energy (68%):</strong> Unknown energy causing accelerated expansion</li>
                <li><strong>Normal Matter (5%):</strong> Everything we can see and measure</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'How old is the universe?', 'options' => ['4.5 billion years', '13.8 billion years', '20 billion years', '100 billion years'], 'correct' => 1],
            ['question' => 'What is most of the universe made of?', 'options' => ['Normal matter', 'Dark matter', 'Dark energy', 'Stars'], 'correct' => 2],
            ['question' => 'What is the evidence for the Big Bang?', 'options' => ['Dark matter', 'Cosmic Microwave Background', 'Black holes', 'Nebulae'], 'correct' => 1]
        ]
    ],
    'telescopes' => [
        'title' => 'Telescopes and Observatories',
        'icon' => 'fa-binoculars',
        'duration' => '25 mins',
        'content' => '
            <h2><i class="fas fa-binoculars"></i> Telescopes and Observatories</h2>
            <p>Telescopes are instruments that collect and analyze electromagnetic radiation from distant objects, allowing us to see objects far beyond what our eyes can perceive.</p>
            
            <h3>Types of Telescopes</h3>
            
            <div class="info-box">
                <h4>Optical Telescopes</h4>
                <p>Collect visible light. Two main types:</p>
                <ul>
                    <li><strong>Refracting:</strong> Uses lenses (like binoculars)</li>
                    <li><strong>Reflecting:</strong> Uses mirrors (most modern telescopes)</li>
                </ul>
            </div>
            
            <div class="info-box">
                <h4>Radio Telescopes</h4>
                <p>Collect radio waves from space. Can work day and night, through clouds!</p>
            </div>
            
            <div class="info-box">
                <h4>Space Telescopes</h4>
                <p>Telescopes in space that avoid atmospheric distortion. The Hubble and James Webb are famous examples.</p>
            </div>
            
            <h3>Famous Telescopes</h3>
            
            <div class="info-box">
                <h4>Hubble Space Telescope (1990)</h4>
                <p>Orbits Earth, has provided stunning images and key cosmological discoveries.</p>
            </div>
            
            <div class="info-box">
                <h4>James Webb Space Telescope (2021)</h4>
                <p>Most powerful space telescope ever built. Studies early galaxies and exoplanets.</p>
            </div>
            
            <div class="info-box">
                <h4>Event Horizon Telescope (2019)</h4>
                <p>First image of a black hole!</p>
            </div>
            
            <h3>Ground-Based Observatories</h3>
            <p>Major observatories include:</p>
            <ul>
                <li><strong>Mauna Kea Observatories:</strong> Hawaii, one of the best observation sites</li>
                <li><strong>Very Large Array:</strong> New Mexico, radio telescope</li>
                <li><strong>European Southern Observatory:</strong> Chile, multiple powerful telescopes</li>
            </ul>
            
            <h3>How Telescopes Work</h3>
            <p>Telescopes gather more light than our eyes can:</p>
            <ul>
                <li>Larger aperture = more light = fainter objects visible</li>
                <li>Magnification is less important than light-gathering power</li>
                <li>Modern telescopes use adaptive optics to remove atmospheric blur</li>
            </ul>
            
            <h3>What Can We See?</h3>
            <p>Modern telescopes can observe:</p>
            <ul>
                <li>Galaxies billions of light-years away</li>
                <li>Exoplanets (planets around other stars)</li>
                <li>Cosmic microwave background</li>
                <li>Gravitational waves</li>
            </ul>
        ',
        'quiz' => [
            ['question' => 'Where is the Hubble Space Telescope?', 'options' => ['On the Moon', 'In space', 'On a mountain', 'In Chile'], 'correct' => 1],
            ['question' => 'What type of telescope uses mirrors?', 'options' => ['Refracting', 'Reflecting', 'Radio', 'Infrared'], 'correct' => 1],
            ['question' => 'What was the first telescope to image a black hole?', 'options' => ['Hubble', 'James Webb', 'Event Horizon', 'Very Large Array'], 'correct' => 2]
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
    <title><?php echo $current_lesson['title']; ?> - Astronomy - SciBot</title>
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
        
        .lesson-nav a:hover {
            text-decoration: underline;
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
            font-size: 2rem;
        }
        
        .lesson-content h3 {
            color: #34495e;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
        
        .lesson-content p {
            color: #555;
            margin-bottom: 1rem;
        }
        
        .lesson-content ul, .lesson-content ol {
            margin-bottom: 1rem;
            padding-left: 2rem;
        }
        
        .lesson-content li {
            color: #555;
            margin-bottom: 0.5rem;
        }
        
        .info-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            color: white;
        }
        
        .info-box h4 {
            margin: 0 0 0.5rem;
            color: white;
        }
        
        .info-box p {
            margin: 0;
            color: rgba(255,255,255,0.9);
        }
        
        .timeline {
            position: relative;
            margin: 2rem 0;
            padding-left: 2rem;
            border-left: 3px solid #667eea;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
            padding-left: 1rem;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -2.6rem;
            top: 0.3rem;
            width: 1rem;
            height: 1rem;
            background: #667eea;
            border-radius: 50%;
        }
        
        .timeline-item h4 {
            color: #2c3e50;
            margin: 0 0 0.25rem;
        }
        
        .timeline-item p {
            margin: 0;
            color: #666;
        }
        
        .activity-section {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border-radius: 12px;
            padding: 2rem;
            margin-top: 2rem;
            color: white;
        }
        
        .activity-section h3 {
            color: white;
            margin-top: 0;
        }
        
        .quiz-section {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            margin-top: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .quiz-section h2 {
            color: #2c3e50;
            margin-bottom: 2rem;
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
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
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
        
        .result-message {
            font-size: 1.5rem;
            margin: 1rem 0;
        }
        
        .btn-retry {
            background: white;
            color: #667eea;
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
            background: rgba(255,255,255,0.2);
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
        
        .lesson-duration {
            color: #95a5a6;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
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
                    <div class="result-message">
                        <?php if ($percentage >= 80): ?>
                            Excellent! You've mastered this lesson! 🌟
                        <?php elseif ($percentage >= 60): ?>
                            Good job! Keep learning! 👍
                        <?php else: ?>
                            Keep studying! You'll get there! 📚
                        <?php endif; ?>
                    </div>
                    <p>You answered <?php echo $score; ?> out of <?php echo $total; ?> questions correctly.</p>
                    <a href="lesson_viewer.php?lesson=<?php echo $lesson; ?>" class="btn-retry"><i class="fas fa-redo"></i> Try Again</a>
                    <a href="lessons.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Lessons</a>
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
