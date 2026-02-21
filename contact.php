<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizApex - Contact Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Merriweather', 'Times New Roman', serif;
            background: #f4f7fc;
            color: #1a2639;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ----- PROFESSIONAL NAVIGATION ----- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 0.7rem 3rem;
            box-shadow: 0 6px 22px rgba(0,20,40,0.06);
            border-bottom: 1px solid #eef2f9;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo-icon {
            background: #2c3e6d;
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f5e9c4;
            font-size: 2.2rem;
            box-shadow: 0 8px 14px rgba(25,40,70,0.25);
            border: 1px solid #e9d594;
        }
        .logo-text {
            font-family: 'Playfair Display', 'Times New Roman', serif;
            font-weight: 700;
            font-size: 2.1rem;
            background: linear-gradient(140deg, #1f3168, #2b4a8f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.02em;
        }

        .nav-links {
            display: flex;
            gap: 2.2rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #2f405f;
            font-size: 0.85rem;
            font-weight: 500;
            transition: 0.2s;
            cursor: pointer;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            padding-bottom: 5px;
            font-family: 'Merriweather', serif;
        }

        .nav-item i {
            font-size: 1.3rem;
            margin-bottom: 3px;
            color: #4a67a1;
        }

        .nav-item:hover {
            color: #16263d;
            border-bottom-color: #4a80f0;
        }
        .nav-item:hover i { color: #294487; }

        .nav-item.active {
            color: #0e1e38;
            border-bottom-color: #ff8747;
        }
        .nav-item.active i { color: #ff8747; }

        .profile-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #edf3fe;
            padding: 0.4rem 1.4rem;
            border-radius: 40px;
            border: 1px solid #ccdaf5;
            transition: 0.1s;
            cursor: pointer;
            font-family: 'Merriweather', serif;
        }
        .profile-chip i { font-size: 1.8rem; color: #2f4180; }
        .profile-chip span { font-weight: 600; color: #1b2a4e; }

        /* ----- HERO SECTION (minimal for contact) ----- */
        .hero-section {
            max-width: 1300px;
            margin: 2rem auto 0.5rem;
            width: 95%;
            background: linear-gradient(115deg, #ffffff 0%, #f6faff 100%);
            border-radius: 48px;
            padding: 2rem 3rem;
            box-shadow: 0 30px 40px -20px rgba(21,40,80,0.2);
            border: 1px solid rgba(255,255,255,0.8);
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #13213c;
            margin-bottom: 0.5rem;
        }
        .hero-content p {
            font-size: 1.1rem;
            color: #2f3e64;
        }

        /* pages container */
        .pages-container {
            max-width: 1300px;
            margin: 2rem auto;
            width: 95%;
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(4px);
            border-radius: 48px;
            padding: 2.2rem 2.8rem;
            box-shadow: 0 25px 40px -18px #1428444d;
            border: 1px solid rgba(255,255,255,0.9);
            flex: 1;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #152b4a;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 6px solid #2f6ef0;
            padding-left: 20px;
        }
        .section-title i { color: #2f6ef0; }

        /* Contact specific styles */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
            margin: 2rem 0;
        }

        .contact-info {
            background: #f8faff;
            border-radius: 40px;
            padding: 2.5rem;
            box-shadow: 0 8px 0 #d6e1fd;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            margin-bottom: 2rem;
            padding: 1rem;
            background: white;
            border-radius: 60px;
            box-shadow: 0 4px 0 #dfe7fd;
        }

        .contact-item i {
            font-size: 1.8rem;
            color: #2f4180;
            width: 40px;
            text-align: center;
        }

        .contact-item h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            margin-bottom: 0.2rem;
        }

        .contact-item p {
            color: #4e6190;
        }

        .contact-form {
            background: #f8faff;
            border-radius: 40px;
            padding: 2.5rem;
            box-shadow: 0 8px 0 #d6e1fd;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1f3562;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem 1.5rem;
            border-radius: 60px;
            border: 2px solid #d7e2fd;
            font-size: 1rem;
            font-family: 'Merriweather', serif;
            background: white;
        }

        .form-group textarea {
            border-radius: 30px;
            resize: vertical;
        }

        .btn {
            background: #1b2b4e;
            color: white;
            border: none;
            padding: 0.9rem 2.8rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 6px 0 #0f1a2e;
            transition: 0.1s;
            font-family: 'Merriweather', serif;
            width: 100%;
        }

        .btn:active {
            transform: translateY(4px);
            box-shadow: 0 2px 0 #0f1a2e;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: #1b2b4e;
            color: white;
            border-radius: 50%;
            font-size: 1.5rem;
            transition: 0.2s;
            text-decoration: none;
        }

        .social-links a:hover {
            transform: translateY(-3px);
            background: #2f4180;
        }

        .footer-note {
            text-align: center;
            padding: 1.5rem;
            color: #31456b;
            font-family: 'Merriweather', serif;
        }

        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .navbar {
                padding: 0.7rem 1.5rem;
            }
            .nav-links {
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR with all navigation items -->
   <nav class="navbar">
        <div class="logo">
            <div class="logo-icon"><i class="fas fa-scroll"></i></div>
            <span class="logo-text">QuizApex</span>
        </div>
        <div class="nav-links">
            <a href="index.php" class="nav-item active"><i class="fas fa-home"></i><span>Home</span></a>
            <a href="categories.php" class="nav-item"><i class="fas fa-compass"></i><span>Categories</span></a>
            <a href="leaderboard.php" class="nav-item"><i class="fas fa-trophy"></i><span>Leaderboard</span></a>
            <a href="events.php" class="nav-item"><i class="fas fa-calendar-star"></i><span>Events</span></a>
            <a href="rewards.php" class="nav-item"><i class="fas fa-gift"></i><span>Rewards</span></a>
            <a href="contact.php" class="nav-item"><i class="fas fa-envelope"></i><span>Contact</span></a>
            <a href="profile.php" class="nav-item"><i class="fas fa-circle-user"></i><span>Profile</span></a>
            <a href="feedback.php" class="nav-item"><i class="fas fa-comment-dots"></i><span>Feedback</span></a>
        </div>
        <div class="profile-chip" onclick="window.location.href='<?php echo $is_logged_in ? 'profile.php' : 'login.php'; ?>'">
            <i class="fas fa-user-astronaut"></i>
            <span><?php echo htmlspecialchars($is_logged_in ? $full_name : 'Login'); ?></span>
        </div>
    </nav>


    <!-- Simple Hero Section for Contact -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>Get in touch with us</h1>
            <p>We're here to help and answer any questions you might have.</p>
        </div>
    </div>

    <!-- Contact Page Content -->
    <div class="pages-container">
        <div class="section-title">
            <i class="fas fa-envelope"></i> Contact Us
        </div>

        <div class="contact-grid">
            <!-- Contact Information -->
            <div class="contact-info">
                <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 2rem;">Let's Connect</h2>
                
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h3>Visit Us</h3>
                        <p>123 Quiz Street, Knowledge City<br>KC 12345, United States</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <h3>Call Us</h3>
                        <p>+1 (800) 123-4567</p>
                        <p>Mon-Fri, 9am - 6pm EST</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h3>Email Us</h3>
                        <p>support@quizapex.com</p>
                        <p>hello@quizapex.com</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h3>Response Time</h3>
                        <p>Within 24 hours</p>
                        <p>24/7 Support Available</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h2 style="font-family: 'Playfair Display', serif; margin-bottom: 2rem;">Send a Message</h2>
                
                <form id="contactForm">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" placeholder="What is this about?">
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" rows="5" placeholder="Type your message here..." required></textarea>
                    </div>

                    <button type="submit" class="btn" onclick="event.preventDefault(); alert('Thank you for your message! We\'ll respond within 24 hours.');">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>

                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-discord"></i></a>
                </div>
            </div>
        </div>

        <!-- Map Section (Optional) -->
        <div style="margin-top: 3rem; text-align: center;">
            <div style="background: #e9f0fe; border-radius: 40px; padding: 2rem;">
                <i class="fas fa-map-marked-alt" style="font-size: 2rem; color: #2f4180; margin-bottom: 1rem;"></i>
                <h3 style="font-family: 'Playfair Display', serif;">Find Us Here</h3>
                <p style="margin: 1rem 0;">123 Quiz Street, Knowledge City, KC 12345</p>
                <div style="background: #d0dfff; height: 200px; border-radius: 30px; display: flex; align-items: center; justify-content: center; color: #1f3562;">
                    <i class="fas fa-map" style="font-size: 3rem; margin-right: 1rem;"></i>
                    <span>Interactive Map Would Be Here</span>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-note">
        © 2025 QuizApex – We'd love to hear from you!
    </footer>

    <!-- Simple JavaScript for form handling -->
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We\'ll get back to you within 24 hours.');
            this.reset();
        });

        // Profile chip navigation
        document.querySelector('.profile-chip').addEventListener('click', function() {
            window.location.href = 'profile.html';
        });
    </script>
</body>
</html>