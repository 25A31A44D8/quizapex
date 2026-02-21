<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizApex - Leaderboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Merriweather', serif;
            background: #f4f7fc;
            color: #1a2639;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(12px);
            padding: 0.7rem 3rem;
            box-shadow: 0 6px 22px rgba(0,20,40,0.06);
            border-bottom: 1px solid #eef2f9;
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
            border: 1px solid #e9d594;
        }
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 2.1rem;
            background: linear-gradient(140deg, #1f3168, #2b4a8f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-links {
            display: flex;
            gap: 2.2rem;
            align-items: center;
        }
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #2f405f;
            font-size: 0.85rem;
            text-decoration: none;
        }
        .nav-item i { font-size: 1.3rem; color: #4a67a1; }
        .nav-item.active { color: #0e1e38; border-bottom: 2px solid #ff8747; }
        .profile-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #edf3fe;
            padding: 0.4rem 1.4rem;
            border-radius: 40px;
            cursor: pointer;
        }
        .pages-container {
            max-width: 1300px;
            margin: 2rem auto;
            width: 95%;
            background: rgba(255,255,255,0.75);
            border-radius: 48px;
            padding: 2.2rem 2.8rem;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #152b4a;
            border-left: 6px solid #2f6ef0;
            padding-left: 20px;
        }
        .leaderboard-table {
            background: #f8faff;
            border-radius: 36px;
            padding: 0.8rem 0;
            margin: 2rem 0;
        }
        .l-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 2.2rem;
            border-bottom: 1px solid #dae2fd;
        }
        .rank-nr {
            background: #1d2d4e;
            color: white;
            border-radius: 60px;
            padding: 0.2rem 1.4rem;
        }
        .footer-note { text-align: center; padding: 2rem; }
    </style>
</head>
<body>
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


    <div class="pages-container">
        <div class="section-title"><i class="fas fa-trophy"></i> Global Ranking</div>
        <div class="leaderboard-table">
            <div class="l-row"><span class="rank-nr">🥇1</span><span>Alex Rivera</span><span>9840</span></div>
            <div class="l-row"><span class="rank-nr">🥈2</span><span>Samira Chen</span><span>9720</span></div>
            <div class="l-row"><span class="rank-nr">🥉3</span><span>Jordan Lee</span><span>9605</span></div>
            <div class="l-row"><span class="rank-nr">4</span><span>Geetika</span><span>9210</span></div>
            <div class="l-row"><span class="rank-nr">5</span><span>Taylor Smith</span><span>9000</span></div>
        </div>
    </div>
    <footer class="footer-note">© 2025 QuizApex</footer>
</body>
</html>