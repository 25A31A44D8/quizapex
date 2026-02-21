<?php
// index.php
require_once 'config.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$username = $is_logged_in ? $_SESSION['username'] : 'Guest';
$full_name = $is_logged_in ? $_SESSION['full_name'] : 'Guest User';

// Get real stats from database
$total_quizzes = 0;
$users_online = 0;

if ($conn) {
    // Get total quizzes count
    $quiz_query = "SELECT COUNT(*) as total FROM quizzes";
    $quiz_result = mysqli_query($conn, $quiz_query);
    if ($quiz_result) {
        $total_quizzes = mysqli_fetch_assoc($quiz_result)['total'];
    }
    
    // Get total users count (simulated online users - you can implement actual online tracking)
    $users_query = "SELECT COUNT(*) as total FROM users";
    $users_result = mysqli_query($conn, $users_query);
    if ($users_result) {
        $total_users = mysqli_fetch_assoc($users_result)['total'];
        $users_online = round($total_users * 0.3); // Simulate 30% online
    }
}

// Get daily challenge question (you can make this dynamic from database)
$daily_challenge = [
    'question' => "Which element has the symbol 'Au'?",
    'options' => ['Silver', 'Gold', 'Argon', 'Copper'],
    'correct' => 1 // Index of correct answer (Gold)
];

// Handle daily challenge submission
$challenge_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_challenge'])) {
    if (!$is_logged_in) {
        $challenge_message = '<div class="error-message">Please <a href="login.php">login</a> to submit answer</div>';
    } else {
        $selected_answer = $_POST['answer'] ?? '';
        if ($selected_answer == $daily_challenge['correct']) {
            $challenge_message = '<div class="success-message"><i class="fas fa-check-circle"></i> Correct! +50 XP earned!</div>';
            // Here you would update user's XP in database
        } else {
            $challenge_message = '<div class="error-message"><i class="fas fa-times-circle"></i> Incorrect. Try again tomorrow!</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizApex - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Merriweather', serif;
            background: #f4f7fc;
            color: #1a2639;
            line-height: 1.6;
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
            box-shadow: 0 8px 14px rgba(25,40,70,0.25);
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
            font-weight: 500;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            padding-bottom: 5px;
        }
        .nav-item i { font-size: 1.3rem; color: #4a67a1; }
        .nav-item:hover { color: #16263d; border-bottom-color: #4a80f0; }
        .nav-item.active { color: #0e1e38; border-bottom-color: #ff8747; }
        .nav-item.active i { color: #ff8747; }
        .profile-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #edf3fe;
            padding: 0.4rem 1.4rem;
            border-radius: 40px;
            border: 1px solid #ccdaf5;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .profile-chip:hover {
            background: #e0e9ff;
            transform: translateY(-2px);
        }
        .login-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.4rem 1.8rem;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        .hero-section {
            max-width: 1300px;
            margin: 2rem auto;
            width: 95%;
            background: linear-gradient(115deg, #ffffff 0%, #f6faff 100%);
            border-radius: 48px;
            padding: 2.5rem 3rem;
            box-shadow: 0 30px 40px -20px rgba(21,40,80,0.2);
        }
        .hero-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 2.5rem;
            align-items: center;
        }
        .hero-left { flex: 1.2; min-width: 300px; }
        .hero-left h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: #13213c;
        }
        .hero-stats {
            display: flex;
            gap: 2rem;
            margin: 2rem 0;
        }
        .stat-item {
            background: white;
            border-radius: 60px;
            padding: 0.6rem 1.8rem;
            box-shadow: 0 6px 0 #dfe7fd;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .pages-container {
            max-width: 1300px;
            margin: 2rem auto;
            width: 95%;
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(4px);
            border-radius: 48px;
            padding: 2.2rem 2.8rem;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #152b4a;
            margin-bottom: 2rem;
            border-left: 6px solid #2f6ef0;
            padding-left: 20px;
        }
        .difficulty-row {
            display: flex;
            gap: 16px;
            margin: 1.8rem 0;
        }
        .difficulty-badge {
            padding: 0.6rem 2rem;
            border-radius: 60px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 5px #cdd6ed;
            transition: transform 0.2s;
        }
        .difficulty-badge:hover {
            transform: scale(1.05);
        }
        .difficulty-badge.easy { border-left: 6px solid #2ab27b; background: #e0f5ea; }
        .difficulty-badge.medium { border-left: 6px solid #f4b740; background: #fff2d3; }
        .difficulty-badge.hard { border-left: 6px solid #dc5f5f; background: #ffe2e2; }
        .btn {
            background: #1b2b4e;
            color: white;
            border: none;
            padding: 0.9rem 2.8rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 6px 0 #0f1a2e;
            transition: all 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 0 #0f1a2e;
        }
        .footer-note { text-align: center; padding: 2rem; color: #31456b; }
        .attraction-banner {
            background: linear-gradient(135deg, #1f3168, #2d4a9e);
            border-radius: 40px;
            padding: 2rem;
            margin: 2rem 0;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .challenge-container {
            background: #ecf2fc;
            border-radius: 40px;
            padding: 2rem;
        }
        .option-btn {
            background: white;
            border-radius: 60px;
            padding: 0.8rem 2rem;
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.2s;
        }
        .option-btn:hover {
            border-color: #2f6ef0;
            transform: translateY(-2px);
        }
        .option-btn.selected {
            background: #2f6ef0;
            color: white;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
        }
        .option-input {
            display: none;
        }
        .option-label {
            display: inline-block;
            background: white;
            border-radius: 60px;
            padding: 0.8rem 2rem;
            margin: 0.5rem;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s;
        }
        .option-input:checked + .option-label {
            background: #2f6ef0;
            color: white;
            border-color: #1a4bb0;
        }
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

    <div class="hero-section">
        <div class="hero-grid">
            <div class="hero-left">
                <h1>Quiz smarter, <span style="color:#2860d0;">achieve more</span></h1>
                <p>Join <?php echo number_format($total_users ?? 10000); ?>+ quizzers & climb the leaderboard</p>
                <div class="hero-stats">
                    <span class="stat-item"><i class="fas fa-trophy"></i> <?php echo number_format($total_quizzes ?: 45000); ?>+ quizzes</span>
                    <span class="stat-item"><i class="fas fa-users"></i> <?php echo $users_online ?: 2400; ?> online</span>
                </div>
                <?php if (!$is_logged_in): ?>
                    <div style="margin-top: 20px;">
                        <a href="register.php" class="btn" style="text-decoration: none; display: inline-block;">Get Started</a>
                        <a href="login.php" style="margin-left: 15px; color: #2860d0;">Login</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="pages-container">
        <div class="section-title"><i class="fas fa-home"></i> Dashboard</div>
        <div class="attraction-banner">
            <h3><i class="fas fa-fire"></i> 5,000 XP BONUS WEEKEND</h3>
            <span style="background:#fec165; padding:0.8rem 2rem; border-radius:60px; color:#1d2e52;">2 days left</span>
        </div>
        
        <?php if ($challenge_message): ?>
            <?php echo $challenge_message; ?>
        <?php endif; ?>
        
        <div class="difficulty-row">
            <span class="difficulty-badge easy" onclick="filterByDifficulty('easy')"><i class="fas fa-seedling"></i> Easy</span>
            <span class="difficulty-badge medium" onclick="filterByDifficulty('medium')"><i class="fas fa-chart-line"></i> Medium</span>
            <span class="difficulty-badge hard" onclick="filterByDifficulty('hard')"><i class="fas fa-skull"></i> Hard</span>
        </div>
        
        <div class="challenge-container">
            <h3>🔥 daily challenge</h3>
            <p style="font-size:1.4rem; margin: 1rem 0;"><?php echo $daily_challenge['question']; ?></p>
            
            <form method="POST" action="">
                <div style="display: flex; gap: 1rem; margin:1rem 0; flex-wrap: wrap;">
                    <?php foreach ($daily_challenge['options'] as $index => $option): ?>
                        <input type="radio" name="answer" value="<?php echo $index; ?>" id="option<?php echo $index; ?>" class="option-input" <?php echo ($index == 0) ? 'checked' : ''; ?>>
                        <label for="option<?php echo $index; ?>" class="option-label"><?php echo $option; ?></label>
                    <?php endforeach; ?>
                </div>
                <button type="submit" name="submit_challenge" class="btn">submit</button>
            </form>
            
            <?php if (!$is_logged_in): ?>
                <p style="margin-top: 1rem;"><a href="login.php">Login</a> to earn XP for your answer!</p>
            <?php endif; ?>
        </div>
        
        <!-- Recent Quizzes Section -->
        <div style="margin-top: 2rem;">
            <h3>Recent Quizzes</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem; margin-top: 1rem;">
                <?php
                // Fetch recent quizzes from database
                $recent_query = "SELECT * FROM quizzes ORDER BY created_at DESC LIMIT 3";
                $recent_result = mysqli_query($conn, $recent_query);
                
                if ($recent_result && mysqli_num_rows($recent_result) > 0) {
                    while ($quiz = mysqli_fetch_assoc($recent_result)) {
                        echo '<div style="background: white; padding: 1.5rem; border-radius: 20px;">';
                        echo '<h4>' . htmlspecialchars($quiz['title']) . '</h4>';
                        echo '<p>' . htmlspecialchars(substr($quiz['description'], 0, 50)) . '...</p>';
                        echo '<a href="quiz.php?id=' . $quiz['id'] . '" style="color: #2860d0;">Start Quiz →</a>';
                        echo '</div>';
                    }
                } else {
                    // Sample data if no quizzes exist
                    echo '<div style="background: white; padding: 1.5rem; border-radius: 20px;">';
                    echo '<h4>General Knowledge</h4>';
                    echo '<p>Test your knowledge with 10 questions</p>';
                    echo '<a href="#" style="color: #2860d0;">Start Quiz →</a>';
                    echo '</div>';
                    
                    echo '<div style="background: white; padding: 1.5rem; border-radius: 20px;">';
                    echo '<h4>Science Quiz</h4>';
                    echo '<p>Challenge yourself with science</p>';
                    echo '<a href="#" style="color: #2860d0;">Start Quiz →</a>';
                    echo '</div>';
                    
                    echo '<div style="background: white; padding: 1.5rem; border-radius: 20px;">';
                    echo '<h4>Mathematics</h4>';
                    echo '<p>Solve interesting math problems</p>';
                    echo '<a href="#" style="color: #2860d0;">Start Quiz →</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
    
    <footer class="footer-note">
        © 2025 QuizApex. All rights reserved.
        <?php if ($is_logged_in): ?>
            | <a href="logout.php" style="color: #31456b;">Logout</a>
        <?php endif; ?>
    </footer>

    <script>
        function filterByDifficulty(level) {
            // Add your filtering logic here
            console.log('Filtering by: ' + level);
            alert('Filtering quizzes by ' + level + ' difficulty!');
        }
        
        // Add active class to current nav item based on URL
        document.addEventListener('DOMContentLoaded', function() {
            const currentLocation = window.location.pathname.split('/').pop();
            const navItems = document.querySelectorAll('.nav-item');
            
            navItems.forEach(item => {
                const href = item.getAttribute('href');
                if (href === currentLocation) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>