<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizApex - Profile</title>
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

        /* Profile specific styles */
        .profile-header {
            background: #f8faff;
            border-radius: 40px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 2.5rem;
            align-items: center;
            box-shadow: 0 8px 0 #d6e1fd;
        }

        .profile-avatar {
            font-size: 6rem;
            color: #2f4180;
            background: white;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 0 #d0dfff;
        }

        .profile-info {
            flex: 1;
        }

        .profile-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #1f3562;
            margin-bottom: 0.5rem;
        }

        .profile-badges {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin: 1.5rem 0;
        }

        .badge {
            background: white;
            border-radius: 60px;
            padding: 0.5rem 1.8rem;
            font-weight: 600;
            box-shadow: 0 4px 0 #dfe7fd;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .badge i { color: #ff8747; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: #f8faff;
            border-radius: 30px;
            padding: 1.8rem;
            text-align: center;
            box-shadow: 0 6px 0 #d6e1fd;
        }

        .stat-card i {
            font-size: 2.5rem;
            color: #2f4180;
            margin-bottom: 1rem;
        }

        .stat-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #1f3562;
        }

        .stat-card p {
            color: #4e6190;
            font-weight: 500;
        }

        .progress-section {
            background: #f8faff;
            border-radius: 40px;
            padding: 2rem;
            margin: 2rem 0;
        }

        .progress-item {
            margin: 1.5rem 0;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .progress-bar {
            height: 12px;
            background: #d6e1fd;
            border-radius: 60px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #2f4180, #4f6ef0);
            border-radius: 60px;
        }

        .recent-activity {
            background: #f8faff;
            border-radius: 40px;
            padding: 2rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 60px;
            margin: 1rem 0;
            box-shadow: 0 4px 0 #dfe7fd;
        }

        .activity-item i {
            font-size: 1.5rem;
            color: #2f4180;
            width: 40px;
            text-align: center;
        }

        .btn {
            background: #1b2b4e;
            color: white;
            border: none;
            padding: 0.9rem 2.8rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 6px 0 #0f1a2e;
            transition: 0.1s;
            font-family: 'Merriweather', serif;
        }

        .btn-small {
            padding: 0.5rem 1.5rem;
            font-size: 0.9rem;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .footer-note {
            text-align: center;
            padding: 1.5rem;
            color: #31456b;
        }

        @media (max-width: 768px) {
            .navbar { padding: 0.7rem 1.5rem; }
            .nav-links { gap: 1rem; }
            .profile-header { flex-direction: column; text-align: center; }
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
            <a href="index.html" class="nav-item"><i class="fas fa-home"></i><span>Home</span></a>
            <a href="categories.html" class="nav-item"><i class="fas fa-compass"></i><span>Categories</span></a>
            <a href="leaderboard.html" class="nav-item"><i class="fas fa-trophy"></i><span>Leaderboard</span></a>
            <a href="events.html" class="nav-item"><i class="fas fa-calendar-star"></i><span>Events</span></a>
            <a href="rewards.html" class="nav-item"><i class="fas fa-gift"></i><span>Rewards</span></a>
            <a href="contact.html" class="nav-item"><i class="fas fa-envelope"></i><span>Contact</span></a>
            <a href="profile.html" class="nav-item active"><i class="fas fa-circle-user"></i><span>Profile</span></a>
            <a href="feedback.html" class="nav-item"><i class="fas fa-comment-dots"></i><span>Feedback</span></a>
        </div>
        <div class="profile-chip" onclick="window.location.href='profile.html'">
            <i class="fas fa-user-astronaut"></i>
            <span>Geetika</span>
        </div>
    </nav>

    <!-- Simple Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>Your Profile Dashboard</h1>
            <p>Track your progress, achievements, and quiz history.</p>
        </div>
    </div>

    <!-- Profile Page Content -->
    <div class="pages-container">
        <div class="section-title">
            <i class="fas fa-circle-user"></i> My Profile
        </div>

        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user-astronaut"></i>
            </div>
            <div class="profile-info">
                <h2>Geetika</h2>
                <p><i class="fas fa-medal" style="color: #ff8747;"></i> Member since January 2024</p>
                <div class="profile-badges">
                    <span class="badge"><i class="fas fa-trophy"></i> Rank #4</span>
                    <span class="badge"><i class="fas fa-star"></i> Level 12</span>
                    <span class="badge"><i class="fas fa-fire"></i> 7 Day Streak</span>
                    <span class="badge"><i class="fas fa-check-circle"></i> Verified</span>
                </div>
                <button class="btn btn-small" onclick="alert('Edit profile feature coming soon!')">
                    <i class="fas fa-edit"></i> Edit Profile
                </button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-question-circle"></i>
                <h3>128</h3>
                <p>Quizzes Taken</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <h3>94</h3>
                <p>Correct Answers</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <h3>73%</h3>
                <p>Success Rate</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <h3>42h</h3>
                <p>Total Time</p>
            </div>
        </div>

        <!-- Progress by Difficulty -->
        <div class="progress-section">
            <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1.5rem;">
                <i class="fas fa-chart-pie"></i> Performance by Difficulty
            </h3>
            <div class="progress-item">
                <div class="progress-label">
                    <span>Easy</span>
                    <span>85%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 85%;"></div>
                </div>
            </div>
            <div class="progress-item">
                <div class="progress-label">
                    <span>Medium</span>
                    <span>72%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 72%;"></div>
                </div>
            </div>
            <div class="progress-item">
                <div class="progress-label">
                    <span>Hard</span>
                    <span>63%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 63%;"></div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="recent-activity">
            <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1.5rem;">
                <i class="fas fa-history"></i> Recent Activity
            </h3>
            <div class="activity-item">
                <i class="fas fa-flask"></i>
                <div>
                    <h4>Science Quiz</h4>
                    <p>Score: 8/10 · 2 hours ago</p>
                </div>
                <span style="margin-left: auto; background: #e0f5ea; padding: 0.3rem 1rem; border-radius: 60px;">Medium</span>
            </div>
            <div class="activity-item">
                <i class="fas fa-globe"></i>
                <div>
                    <h4>Geography Challenge</h4>
                    <p>Score: 9/10 · Yesterday</p>
                </div>
                <span style="margin-left: auto; background: #e0f5ea; padding: 0.3rem 1rem; border-radius: 60px;">Easy</span>
            </div>
            <div class="activity-item">
                <i class="fas fa-history"></i>
                <div>
                    <h4>History Master</h4>
                    <p>Score: 6/10 · 2 days ago</p>
                </div>
                <span style="margin-left: auto; background: #ffe2e2; padding: 0.3rem 1rem; border-radius: 60px;">Hard</span>
            </div>
        </div>

        <!-- Achievement Badges -->
        <div style="margin-top: 2rem;">
            <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1rem;">
                <i class="fas fa-medal"></i> Achievements (12)
            </h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <span class="badge"><i class="fas fa-bolt"></i> Speed Demon</span>
                <span class="badge"><i class="fas fa-book"></i> Scholar</span>
                <span class="badge"><i class="fas fa-crown"></i> Top 10</span>
                <span class="badge"><i class="fas fa-fire"></i> 7-Day Streak</span>
                <span class="badge"><i class="fas fa-star"></i> Perfect Score</span>
            </div>
        </div>
    </div>

    <footer class="footer-note">
        © 2025 QuizApex – Your quiz journey at a glance
    </footer>

    <script>
        // Profile chip navigation
        document.querySelector('.profile-chip').addEventListener('click', function() {
            window.location.href = 'profile.html';
        });
    </script>
</body>
</html>