<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizApex - Feedback</title>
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

        /* ----- HERO SECTION ----- */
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

        /* Feedback specific styles */
        .feedback-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .feedback-form-container {
            background: #f8faff;
            border-radius: 40px;
            padding: 2.5rem;
            box-shadow: 0 8px 0 #d6e1fd;
        }

        .feedback-form-container h2 {
            font-family: 'Playfair Display', serif;
            color: #1f3562;
            margin-bottom: 2rem;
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
        .form-group select,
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

        .rating-section {
            background: #f0f5ff;
            border-radius: 30px;
            padding: 1.5rem;
            margin: 1.5rem 0;
        }

        .stars {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            font-size: 2rem;
            color: #ffc107;
            cursor: pointer;
        }

        .stars i {
            transition: 0.1s;
        }

        .stars i:hover {
            transform: scale(1.2);
            color: #ffb300;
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

        .feedback-stats {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .stat-card {
            background: #f8faff;
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 8px 0 #d6e1fd;
            text-align: center;
        }

        .stat-card i {
            font-size: 2.5rem;
            color: #2f4180;
            margin-bottom: 1rem;
        }

        .stat-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #1f3562;
        }

        .testimonial-card {
            background: white;
            border-radius: 30px;
            padding: 1.5rem;
            margin: 1rem 0;
            box-shadow: 0 4px 0 #dfe7fd;
        }

        .testimonial-card p {
            font-style: italic;
            color: #2f405f;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .testimonial-author i {
            font-size: 2rem;
            color: #2f4180;
        }

        .footer-note {
            text-align: center;
            padding: 1.5rem;
            color: #31456b;
        }

        @media (max-width: 768px) {
            .feedback-grid {
                grid-template-columns: 1fr;
            }
            .navbar { padding: 0.7rem 1.5rem; }
            .nav-links { gap: 1rem; }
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

    
    <!-- Simple Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>We Value Your Feedback</h1>
            <p>Help us improve QuizApex with your suggestions and ideas.</p>
        </div>
    </div>

    <!-- Feedback Page Content -->
    <div class="pages-container">
        <div class="section-title">
            <i class="fas fa-comment-dots"></i> Share Your Thoughts
        </div>

        <div class="feedback-grid">
            <!-- Feedback Form -->
            <div class="feedback-form-container">
                <h2><i class="fas fa-pencil-alt"></i> Send Feedback</h2>
                
                <form id="feedbackForm">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" placeholder="Enter your name" value="Geetika" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" placeholder="Enter your email" value="geetika@example.com" required>
                    </div>

                    <div class="form-group">
                        <label for="feedbackType">Feedback Type *</label>
                        <select id="feedbackType" required>
                            <option value="">Select a category</option>
                            <option value="general">General Feedback</option>
                            <option value="bug">Bug Report</option>
                            <option value="feature">Feature Request</option>
                            <option value="content">Quiz Content</option>
                            <option value="difficulty">Difficulty Levels</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="rating-section">
                        <label>Rate Your Experience *</label>
                        <div class="stars" id="starRating">
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                        </div>
                        <input type="hidden" id="rating" value="0">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" placeholder="Brief summary of your feedback">
                    </div>

                    <div class="form-group">
                        <label for="message">Your Feedback *</label>
                        <textarea id="message" rows="5" placeholder="Please share your thoughts, suggestions, or report issues..." required></textarea>
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-paper-plane"></i> Submit Feedback
                    </button>
                </form>
            </div>

            <!-- Feedback Stats & Testimonials -->
            <div class="feedback-stats">
                <div class="stat-card">
                    <i class="fas fa-smile"></i>
                    <h3>4.8/5</h3>
                    <p>Average User Rating</p>
                    <div style="color: #ffc107; margin-top: 0.5rem;">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3>2,847</h3>
                    <p>Total Feedback Responses</p>
                </div>

                <div class="stat-card">
                    <i class="fas fa-clock"></i>
                    <h3>&lt; 24h</h3>
                    <p>Average Response Time</p>
                </div>

                <div style="background: #f8faff; border-radius: 30px; padding: 1.5rem;">
                    <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1rem;">What Users Say</h3>
                    
                    <div class="testimonial-card">
                        <p>"QuizApex helped me improve my knowledge significantly. The categories are well organized!"</p>
                        <div class="testimonial-author">
                            <i class="fas fa-user-circle"></i>
                            <div>
                                <strong>Alex R.</strong>
                                <div style="color: #ffc107;">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <p>"The hard mode challenges are perfect for experts. Would love more tech topics!"</p>
                        <div class="testimonial-author">
                            <i class="fas fa-user-circle"></i>
                            <div>
                                <strong>Samira C.</strong>
                                <div style="color: #ffc107;">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <p>"Great community and responsive support team. Keep up the good work!"</p>
                        <div class="testimonial-author">
                            <i class="fas fa-user-circle"></i>
                            <div>
                                <strong>Jordan L.</strong>
                                <div style="color: #ffc107;">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Feedback Categories -->
        <div style="margin-top: 2rem; display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center;">
            <span class="badge" style="background: #e0f5ea; padding: 0.8rem 1.5rem; border-radius: 60px; cursor: pointer;" onclick="document.getElementById('feedbackType').value='general'">
                <i class="fas fa-comment"></i> General
            </span>
            <span class="badge" style="background: #fff2d3; padding: 0.8rem 1.5rem; border-radius: 60px; cursor: pointer;" onclick="document.getElementById('feedbackType').value='bug'">
                <i class="fas fa-bug"></i> Bug Report
            </span>
            <span class="badge" style="background: #e0f5ea; padding: 0.8rem 1.5rem; border-radius: 60px; cursor: pointer;" onclick="document.getElementById('feedbackType').value='feature'">
                <i class="fas fa-lightbulb"></i> Feature
            </span>
            <span class="badge" style="background: #ffe2e2; padding: 0.8rem 1.5rem; border-radius: 60px; cursor: pointer;" onclick="document.getElementById('feedbackType').value='content'">
                <i class="fas fa-book"></i> Content
            </span>
            <span class="badge" style="background: #e0f5ea; padding: 0.8rem 1.5rem; border-radius: 60px; cursor: pointer;" onclick="document.getElementById('feedbackType').value='difficulty'">
                <i class="fas fa-chart-line"></i> Difficulty
            </span>
        </div>
    </div>

    <footer class="footer-note">
        © 2025 QuizApex – Your feedback shapes our future
    </footer>

    <script>
        // Star rating functionality
        const stars = document.querySelectorAll('.stars i');
        const ratingInput = document.getElementById('rating');

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.dataset.rating;
                ratingInput.value = rating;
                
                // Update star display
                stars.forEach(s => {
                    if (s.dataset.rating <= rating) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });

        // Form submission
        document.getElementById('feedbackForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const rating = ratingInput.value;
            if (rating === '0') {
                alert('Please rate your experience!');
                return;
            }
            
            alert('Thank you for your valuable feedback! We appreciate your help in improving QuizApex.');
            this.reset();
            
            // Reset stars
            stars.forEach(s => {
                s.classList.remove('fas');
                s.classList.add('far');
            });
            ratingInput.value = '0';
        });

        // Profile chip navigation
        document.querySelector('.profile-chip').addEventListener('click', function() {
            window.location.href = 'profile.html';
        });
    </script>
</body>
</html>    