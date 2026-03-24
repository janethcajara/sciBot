<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

Session::start();
Session::requireLogin();

$user_role = Session::getUserRole();
$username = Session::get('username');
$full_name = Session::get('full_name');

$modules = Functions::getModules($user_role);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SciBot</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 3rem 2rem 1.5rem;
            margin-top: 4rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            margin: 0 0 1rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-section h3 i {
            color: #3498db;
        }

        .footer-section p {
            margin: 0;
            color: #bdc3c7;
            line-height: 1.6;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a:hover {
            color: #3498db;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: #3498db;
            transform: translateY(-3px);
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 2rem auto 0;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .footer-bottom a {
            color: #3498db;
            text-decoration: none;
        }

        .footer-bottom a:hover {
            text-decoration: underline;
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
                <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="search.php"><i class="fas fa-search"></i> Search</a>
                <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                <?php if ($user_role == 'admin'): ?>
                    <a href="admin/index.php"><i class="fas fa-cog"></i> Admin</a>
                <?php endif; ?>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <main class="dashboard-container container">
        <section class="welcome-section">
            <h1>Welcome, <?php echo htmlspecialchars($full_name); ?>!</h1>
            <div class="role-badge">
                <?php echo ucfirst($user_role); ?>
            </div>
        </section>

        <section class="search-section">
            <h2><i class="fas fa-search"></i> Search Science Topics</h2>
            <div class="search-box">
                <input type="text" id="searchInput" class="form-control" placeholder="Search for topics (e.g., biology, chemistry, physics...)">
                <button onclick="searchTopics()" class="btn">Search</button>
            </div>
            <div id="searchResults" style="margin-top: 1rem;"></div>
        </section>

        <section class="modules-section">
            <h2><i class="fas fa-book"></i> Science Modules</h2>
            <div class="modules-grid">
                <?php foreach ($modules as $module): ?>
                    <div class="module-card" onclick="navigateToModule('<?php echo $module['name']; ?>')">
                        <div class="module-icon"><?php echo $module['icon']; ?></div>
                        <h3><?php echo $module['name']; ?></h3>
                        <p><?php echo $module['description']; ?></p>
                        <?php if ($module['access_level'] != 'all'): ?>
                            <span style="font-size: 0.8rem; color: var(--accent-color);">
                                <i class="fas fa-lock"></i> <?php echo ucfirst($module['access_level']); ?> only
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-robot"></i> SciBot</h3>
                <p>Your interactive science learning companion. Explore astronomy, biology, chemistry, and physics through engaging modules and AI-powered assistance.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-link"></i> Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="dashboard.php"><i class="fas fa-chevron-right"></i> Dashboard</a></li>
                    <li><a href="search.php"><i class="fas fa-chevron-right"></i> Search Topics</a></li>
                    <li><a href="profile.php"><i class="fas fa-chevron-right"></i> My Profile</a></li>
                    <li><a href="modules/astronomy/index.php"><i class="fas fa-chevron-right"></i> Astronomy</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-book"></i> Science Modules</h3>
                <ul class="footer-links">
                    <li><a href="modules/astronomy/index.php"><i class="fas fa-star"></i> Astronomy</a></li>
                    <li><a href="modules/biology/index.php"><i class="fas fa-dna"></i> Biology</a></li>
                    <li><a href="modules/chemistry/index.php"><i class="fas fa-flask"></i> Chemistry</a></li>
                    <li><a href="modules/physics/index.php"><i class="fas fa-atom"></i> Physics</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-envelope"></i> Contact Us</h3>
                <ul class="footer-links">
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> Brgy. Guinobatan, City College of Calapan, Philippines</a></li>
                    <li><a href="mailto:support@scibot.com"><i class="fas fa-envelope"></i> support@scibot.com</a></li>
                    <li><a href="#"><i class="fas fa-phone"></i> +63 123 456 7890</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> SciBot. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </footer>

    <!-- Chatbot -->
    <div class="chatbot-container">
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <h3><i class="fas fa-robot"></i> SciBot Assistant</h3>
                <button onclick="closeChatbot()" style="background: none; border: none; color: white; cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="chat-messages" id="chatMessages">
                <!-- Messages will appear here -->
            </div>
            <div class="chat-input">
                <input type="text" id="chatInput" class="form-control" placeholder="Ask me about science...">
                <button id="sendMessage" class="btn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
        <button class="chatbot-toggle" onclick="toggleChatbot()">
            <i class="fas fa-robot"></i>
        </button>
    </div>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/chatbot.js"></script>
</body>
</html>
