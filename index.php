<?php
require_once 'includes/config.php';
require_once 'includes/session.php';

Session::start();

// Redirect if logged in
if (Session::isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SciBot - Science Learning Platform</title>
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
        .footer-section h3 i { color: #3498db; }
        .footer-section p { margin: 0; color: #bdc3c7; line-height: 1.6; }
        .footer-links { list-style: none; padding: 0; margin: 0; }
        .footer-links li { margin-bottom: 0.5rem; }
        .footer-links a { color: #bdc3c7; text-decoration: none; transition: color 0.3s; display: flex; align-items: center; gap: 0.5rem; }
        .footer-links a:hover { color: #3498db; }
        .social-links { display: flex; gap: 1rem; margin-top: 1rem; }
        .social-links a { width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s; }
        .social-links a:hover { background: #3498db; transform: translateY(-3px); }
        .footer-bottom { max-width: 1200px; margin: 2rem auto 0; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1); text-align: center; color: #7f8c8d; font-size: 0.9rem; }
        .footer-bottom a { color: #3498db; text-decoration: none; }
        .footer-bottom a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <div class="logo"><i class="fas fa-robot"></i><span>SciBot</span></div>
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#modules">Modules</a>
                <a href="login.php" class="btn btn-secondary">Login</a>
                <a href="register.php" class="btn">Register</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <section class="hero-section" style="text-align: center; padding: 100px 0; color: white;">
            <h1 style="font-size: 3.5rem; margin-bottom: 1rem;">Welcome to SciBot</h1>
            <p style="font-size: 1.5rem; margin-bottom: 2rem;">Your AI-powered science learning companion</p>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="register.php" class="btn" style="width: auto; padding: 1rem 2rem;">Get Started <i class="fas fa-arrow-right"></i></a>
            </div>
        </section>

        <section id="features" style="background: white; padding: 4rem; border-radius: 20px; margin: 2rem 0;">
            <h2 style="text-align: center; margin-bottom: 3rem; color: var(--primary-color);">Key Features</h2>
            <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
                <div class="feature-card" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-brain" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                    <h3>AI Chatbot</h3>
                    <p>Interactive science assistant available 24/7</p>
                </div>
                <div class="feature-card" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-book" style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 1rem;"></i>
                    <h3>Science Modules</h3>
                    <p>Comprehensive learning materials</p>
                </div>
                <div class="feature-card" style="text-align: center; padding: 2rem;">
                    <i class="fas fa-qrcode" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;"></i>
                    <h3>QR Access</h3>
                    <p>Quick access by scanning QR code</p>
                </div>
            </div>
        </section>

        <!-- Modules Section -->
        <section id="modules" style="background: white; padding: 4rem; border-radius: 20px; margin: 2rem 0;">
            <h2 style="text-align: center; margin-bottom: 3rem; color: var(--primary-color);"><i class="fas fa-flask"></i> Science Modules</h2>
            <div class="modules-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <div class="module-card" style="padding: 2rem; border-radius: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-align: center;">
                    <i class="fas fa-star" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3>Astronomy</h3>
                    <p>Explore the wonders of the universe, stars, planets, and galaxies</p>
                    <a href="modules/astronomy/index.php" class="btn" style="background: white; color: #667eea; margin-top: 1rem;">Learn More</a>
                </div>
                <div class="module-card" style="padding: 2rem; border-radius: 12px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; text-align: center;">
                    <i class="fas fa-dna" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3>Biology</h3>
                    <p>Discover the science of life, cells, organisms, and ecosystems</p>
                    <a href="modules/biology/index.php" class="btn" style="background: white; color: #11998e; margin-top: 1rem;">Learn More</a>
                </div>
                <div class="module-card" style="padding: 2rem; border-radius: 12px; background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); color: white; text-align: center;">
                    <i class="fas fa-atom" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3>Physics</h3>
                    <p>Understand the fundamental laws of nature and energy</p>
                    <a href="modules/physics/index.php" class="btn" style="background: white; color: #eb3349; margin-top: 1rem;">Learn More</a>
                </div>
                <div class="module-card" style="padding: 2rem; border-radius: 12px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; text-align: center;">
                    <i class="fas fa-flask" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3>Chemistry</h3>
                    <p>Learn about matter, elements, compounds, and chemical reactions</p>
                    <a href="modules/chemistry/index.php" class="btn" style="background: white; color: #f093fb; margin-top: 1rem;">Learn More</a>
                </div>
            </div>
        </section>

        <div class="qr-section">
            <h2><i class="fas fa-qrcode"></i> Scan to Access</h2>
            <p>Scan this QR code to access SciBot directly from your mobile device</p>
            <div class="qr-code">
                <img src="assets/qr/scibot-qr.png" alt="SciBot QR Code">
            </div>
            <p style="margin-top: 1rem; font-size: 0.9rem; color: #666;">Point your camera at the QR code</p>
        </div>

        <!-- Demo Section -->
        <section id="demo" style="background: white; padding: 4rem; border-radius: 20px; margin: 2rem 0;">
            <h2 style="text-align: center; margin-bottom: 1rem; color: var(--primary-color);"><i class="fas fa-robot"></i> Try SciBot Demo</h2>
            <p style="text-align: center; margin-bottom: 2rem; color: #666;">Experience our AI-powered science chatbot right here!</p>
            <div style="max-width: 800px; margin: 0 auto;">
                <div style="background: #f8f9fa; border-radius: 16px; padding: 1.5rem; margin-bottom: 1rem; min-height: 200px;">
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 40px; height: 40px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div style="background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            <p style="margin: 0; color: #333;">Hello! I'm SciBot, your AI science assistant. Ask me anything about astronomy, biology, chemistry, or physics!</p>
                        </div>
                    </div>
                    <div id="demoChatMessages" style="display: flex; flex-direction: column; gap: 1rem;"></div>
                </div>
                <div style="display: flex; gap: 0.75rem; align-items: stretch;">
                    <input type="text" id="demoChatInput" class="form-control" placeholder="Ask me about science..." style="flex: 1; font-size: 1.1rem; padding: 1rem;">
                    <button onclick="sendDemoMessage()" class="btn" style="padding: 0.75rem 1rem; width: auto; flex-shrink: 0;"><i class="fas fa-paper-plane"></i></button>
                </div>
                <div style="margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.5rem; justify-content: center;">
                    <span style="color: #666; margin-right: 0.5rem;">Try asking:</span>
                    <button onclick="setDemoQuestion('What is the solar system?')" style="padding: 0.4rem 0.8rem; border: 1px solid #ddd; border-radius: 20px; background: white; cursor: pointer; font-size: 0.85rem;">What is the solar system?</button>
                    <button onclick="setDemoQuestion('Explain photosynthesis')" style="padding: 0.4rem 0.8rem; border: 1px solid #ddd; border-radius: 20px; background: white; cursor: pointer; font-size: 0.85rem;">Explain photosynthesis</button>
                    <button onclick="setDemoQuestion('What is an atom?')" style="padding: 0.4rem 0.8rem; border: 1px solid #ddd; border-radius: 20px; background: white; cursor: pointer; font-size: 0.85rem;">What is an atom?</button>
                </div>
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
                    <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="login.php"><i class="fas fa-chevron-right"></i> Login</a></li>
                    <li><a href="register.php"><i class="fas fa-chevron-right"></i> Register</a></li>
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

    <script src="assets/js/main.js"></script>
    <script>
        function setDemoQuestion(question) {
            document.getElementById('demoChatInput').value = question;
            sendDemoMessage();
        }
        
        function sendDemoMessage() {
            const input = document.getElementById('demoChatInput');
            const message = input.value.trim();
            if (!message) return;
            
            const messagesDiv = document.getElementById('demoChatMessages');
            
            // Add user message
            const userDiv = document.createElement('div');
            userDiv.style.display = 'flex';
            userDiv.style.gap = '1rem';
            userDiv.style.justifyContent = 'flex-end';
            userDiv.innerHTML = '<div style="background: #3498db; color: white; padding: 1rem; border-radius: 12px; max-width: 70%;"><p style="margin: 0;">' + message + '</p></div>';
            messagesDiv.appendChild(userDiv);
            
            input.value = '';
            
            // Simulate bot response
            setTimeout(() => {
                const botDiv = document.createElement('div');
                botDiv.style.display = 'flex';
                botDiv.style.gap = '1rem';
                botDiv.innerHTML = '<div style="width: 40px; height: 40px; background: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;"><i class="fas fa-robot"></i></div><div style="background: white; padding: 1rem; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); max-width: 70%;"><p style="margin: 0; color: #333;">Thank you for your question about "' + message + '"! To experience the full AI capabilities of SciBot, please register for a free account. Our AI chatbot can answer complex science questions, explain concepts, and help you learn!</p></div>';
                messagesDiv.appendChild(botDiv);
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            }, 1000);
            
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }
        
        // Allow pressing Enter to send
        document.getElementById('demoChatInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') sendDemoMessage();
        });
    </script>
</body>
</html>
