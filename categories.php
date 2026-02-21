<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizApex - Categories</title>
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
        .category-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .subject-card {
            background: white;
            border-radius: 28px;
            padding: 1.8rem 1rem;
            text-align: center;
            box-shadow: 0 5px 0 #d6e1fd;
            cursor: pointer;
        }
        .subject-card i { font-size: 2.5rem; color: #294785; }
        .subject-card h4 { font-family: 'Playfair Display', serif; }
        .difficulty-badge {
            display: inline-block;
            padding: 0.6rem 2rem;
            border-radius: 60px;
            margin: 0 0.5rem;
            cursor: pointer;
        }
        .easy { border-left: 6px solid #2ab27b; background: #e0f5ea; }
        .medium { border-left: 6px solid #f4b740; background: #fff2d3; }
        .hard { border-left: 6px solid #dc5f5f; background: #ffe2e2; }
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
        <div class="section-title"><i class="fas fa-compass"></i> Categories</div>
        <div style="margin: 2rem 0;">
            <span class="difficulty-badge easy">Easy</span>
            <span class="difficulty-badge medium">Medium</span>
            <span class="difficulty-badge hard">Hard</span>
        </div>
        <div class="category-container">
            <div class="subject-card"><i class="fas fa-flask"></i><h4>Science</h4><p>physics, chem, bio</p></div>
            <div class="subject-card"><i class="fas fa-globe"></i><h4>Geography</h4><p>countries, capitals</p></div>
            <div class="subject-card"><i class="fas fa-history"></i><h4>History</h4><p>events & people</p></div>
            <div class="subject-card"><i class="fas fa-laptop-code"></i><h4>Technology</h4><p>coding, AI</p></div>
            <div class="subject-card"><i class="fas fa-palette"></i><h4>Arts</h4><p>painters, music</p></div>
            <div class="subject-card"><i class="fas fa-dumbbell"></i><h4>Sports</h4><p>records, athletes</p></div>
            <div class="subject-card"><i class="fas fa-book"></i><h4>Literature</h4><p>classics, authors</p></div>
            <div class="subject-card"><i class="fas fa-film"></i><h4>Movies & TV</h4><p>trivia, quotes</p></div>
            <div class="subject-card"><i class="fas fa-music"></i><h4>Music</h4><p>artists, albums</p></div>
            <div class="subject-card"><i class="fas fa-paw"></i><h4>Animals</h4><p>wildlife, pets</p></div>
        </div>
    </div>
    <footer class="footer-note">© 2025 QuizApex</footer>
</body>
</html>