<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuizApex - Rewards</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: 'Merriweather', serif;
            background: #f4f7fc;
            color: #1a2639;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
            flex-wrap: wrap;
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
            transition: 0.2s;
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
        
        .nav-item.active {
            color: #0e1e38;
            border-bottom-color: #ff8747;
        }
        
        .nav-item.active i {
            color: #ff8747;
        }
        
        .profile-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #edf3fe;
            padding: 0.4rem 1.4rem;
            border-radius: 40px;
            border: 1px solid #ccdaf5;
            cursor: pointer;
            transition: 0.1s;
        }
        
        .profile-chip:hover {
            background: #e0e9ff;
        }
        
        .profile-chip i {
            font-size: 1.8rem;
            color: #2f4180;
        }
        
        .profile-chip span {
            font-weight: 600;
            color: #1b2a4e;
        }
        
        /* Hero Section */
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
        
        /* Pages Container */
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
        
        .section-title i {
            color: #2f6ef0;
        }
        
        /* Points Balance Card */
        .points-card {
            background: linear-gradient(135deg, #1f3168, #2d4a9e);
            border-radius: 40px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            color: white;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 0 #0f1e3a;
        }
        
        .points-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .points-card h2 i {
            font-size: 2.5rem;
            color: #ffda7a;
        }
        
        .points-balance {
            background: #fec165;
            color: #1d2e52;
            padding: 0.8rem 2.5rem;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1.8rem;
            box-shadow: 0 6px 0 #a7772c;
        }
        
        .points-history {
            font-size: 1rem;
            opacity: 0.9;
            margin-top: 0.5rem;
        }
        
        /* Rewards Grid */
        .rewards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.8rem;
            margin: 2rem 0;
        }
        
        .reward-card {
            background: white;
            border-radius: 30px;
            padding: 2rem 1.5rem;
            text-align: center;
            box-shadow: 0 8px 0 #d6e1fd;
            border: 1px solid #e0eaff;
            transition: all 0.2s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .reward-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 0 #bac9f0;
        }
        
        .reward-card.popular::before {
            content: "🔥 POPULAR";
            position: absolute;
            top: 20px;
            right: -30px;
            background: #ff8747;
            color: white;
            padding: 0.3rem 2rem;
            transform: rotate(45deg);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .reward-icon {
            font-size: 3rem;
            color: #294785;
            margin-bottom: 1rem;
        }
        
        .reward-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .reward-points {
            background: #f0e6cc;
            border-radius: 60px;
            padding: 0.4rem 1.2rem;
            display: inline-block;
            font-weight: 700;
            color: #8b6f3c;
            margin: 1rem 0;
        }
        
        .reward-points i {
            color: #ffb347;
            margin-right: 5px;
        }
        
        .reward-description {
            color: #4e6190;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        
        .redeem-btn {
            background: #1b2b4e;
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 0 #0f1a2e;
            transition: 0.1s;
            width: 100%;
            font-family: 'Merriweather', serif;
        }
        
        .redeem-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 0 #0f1a2e;
            background: #233968;
        }
        
        .redeem-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: 0 4px 0 #0f1a2e;
        }
        
        .redeem-btn i {
            margin-right: 5px;
        }
        
        /* How It Works Section */
        .how-it-works {
            background: #f8faff;
            border-radius: 40px;
            padding: 2rem;
            margin: 2.5rem 0;
        }
        
        .how-it-works h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #1f3562;
            margin-bottom: 1.5rem;
        }
        
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        
        .step-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: white;
            padding: 1.2rem;
            border-radius: 60px;
            box-shadow: 0 4px 0 #dfe7fd;
        }
        
        .step-number {
            background: #2f4180;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        .step-text {
            font-weight: 600;
            color: #1f3562;
        }
        
        /* Transaction History */
        .transaction-history {
            background: #f8faff;
            border-radius: 40px;
            padding: 2rem;
            margin: 2rem 0;
        }
        
        .transaction-history h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: #1f3562;
            margin-bottom: 1.5rem;
        }
        
        .transaction-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 60px;
            margin: 1rem 0;
            box-shadow: 0 4px 0 #dfe7fd;
        }
        
        .transaction-icon {
            width: 40px;
            height: 40px;
            background: #e0f5ea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2ab27b;
        }
        
        .transaction-details {
            flex: 1;
        }
        
        .transaction-title {
            font-weight: 600;
        }
        
        .transaction-date {
            font-size: 0.8rem;
            color: #6b7c9e;
        }
        
        .transaction-points {
            font-weight: 700;
        }
        
        .transaction-points.positive {
            color: #2ab27b;
        }
        
        .transaction-points.negative {
            color: #dc5f5f;
        }
        
        /* Footer */
        .footer-note {
            text-align: center;
            padding: 1.5rem;
            color: #31456b;
            font-family: 'Merriweather', serif;
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 0.7rem 1.5rem;
            }
            .nav-links {
                gap: 1rem;
            }
            .points-card {
                flex-direction: column;
                text-align: center;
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

    

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>Rewards & Perks</h1>
            <p>Redeem your points for exclusive rewards and benefits.</p>
        </div>
    </div>

    <!-- Rewards Page Content -->
    <div class="pages-container">
        <div class="section-title">
            <i class="fas fa-gift"></i> Rewards Shop
        </div>

        <!-- Points Balance Card -->
        <div class="points-card">
            <h2>
                <i class="fas fa-coins"></i>
                Your Points Balance
            </h2>
            <div>
                <div class="points-balance">1,240</div>
                <div class="points-history">+150 points this week</div>
            </div>
        </div>

        <!-- Rewards Grid -->
        <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1rem;">Featured Rewards</h3>
        <div class="rewards-grid">
            <!-- Reward 1 -->
            <div class="reward-card popular">
                <div class="reward-icon">
                    <i class="fas fa-coffee"></i>
                </div>
                <h3>Coffee Voucher</h3>
                <div class="reward-points">
                    <i class="fas fa-star"></i> 500 points
                </div>
                <p class="reward-description">Get a free coffee at participating cafes</p>
                <button class="redeem-btn" onclick="redeemReward('Coffee Voucher', 500)">
                    <i class="fas fa-gift"></i> Redeem
                </button>
            </div>

            <!-- Reward 2 -->
            <div class="reward-card">
                <div class="reward-icon">
                    <i class="fas fa-gamepad"></i>
                </div>
                <h3>Premium Quiz Pack</h3>
                <div class="reward-points">
                    <i class="fas fa-star"></i> 1,200 points
                </div>
                <p class="reward-description">Access 50+ premium quizzes</p>
                <button class="redeem-btn" onclick="redeemReward('Premium Quiz Pack', 1200)">
                    <i class="fas fa-gift"></i> Redeem
                </button>
            </div>

            <!-- Reward 3 -->
            <div class="reward-card">
                <div class="reward-icon">
                    <i class="fas fa-sticker"></i>
                </div>
                <h3>Avatar Sticker Pack</h3>
                <div class="reward-points">
                    <i class="fas fa-star"></i> 200 points
                </div>
                <p class="reward-description">Exclusive stickers for your profile</p>
                <button class="redeem-btn" onclick="redeemReward('Avatar Sticker Pack', 200)">
                    <i class="fas fa-gift"></i> Redeem
                </button>
            </div>

            <!-- Reward 4 -->
            <div class="reward-card">
                <div class="reward-icon">
                    <i class="fas fa-gem"></i>
                </div>
                <h3>Streak Shield</h3>
                <div class="reward-points">
                    <i class="fas fa-star"></i> 800 points
                </div>
                <p class="reward-description">Protect your streak for one day</p>
                <button class="redeem-btn" onclick="redeemReward('Streak Shield', 800)">
                    <i class="fas fa-gift"></i> Redeem
                </button>
            </div>

            <!-- Reward 5 -->
            <div class="reward-card">
                <div class="reward-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>Quiz Champion Badge</h3>
                <div class="reward-points">
                    <i class="fas fa-star"></i> 1,500 points
                </div>
                <p class="reward-description">Show off your achievement</p>
                <button class="redeem-btn" onclick="redeemReward('Quiz Champion Badge', 1500)">
                    <i class="fas fa-gift"></i> Redeem
                </button>
            </div>

            <!-- Reward 6 -->
            <div class="reward-card">
                <div class="reward-icon">
                    <i class="fas fa-headphones"></i>
                </div>
                <h3>1-on-1 Mentorship</h3>
                <div class="reward-points">
                    <i class="fas fa-star"></i> 2,000 points
                </div>
                <p class="reward-description">30-min session with a quiz master</p>
                <button class="redeem-btn" onclick="redeemReward('1-on-1 Mentorship', 2000)">
                    <i class="fas fa-gift"></i> Redeem
                </button>
            </div>
        </div>

        <!-- How It Works Section -->
        <div class="how-it-works">
            <h3><i class="fas fa-info-circle"></i> How It Works</h3>
            <div class="steps-grid">
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-text">Take quizzes to earn points</div>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-text">Complete challenges for bonuses</div>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-text">Redeem points for rewards</div>
                </div>
                <div class="step-item">
                    <div class="step-number">4</div>
                    <div class="step-text">Enjoy your perks instantly</div>
                </div>
            </div>
        </div>

        <!-- Transaction History -->
        <div class="transaction-history">
            <h3><i class="fas fa-history"></i> Recent Transactions</h3>
            
            <div class="transaction-item">
                <div class="transaction-icon">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="transaction-details">
                    <div class="transaction-title">Completed Science Quiz</div>
                    <div class="transaction-date">Today, 10:30 AM</div>
                </div>
                <div class="transaction-points positive">+50</div>
            </div>

            <div class="transaction-item">
                <div class="transaction-icon">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="transaction-details">
                    <div class="transaction-title">7-Day Streak Bonus</div>
                    <div class="transaction-date">Yesterday, 8:15 PM</div>
                </div>
                <div class="transaction-points positive">+100</div>
            </div>

            <div class="transaction-item">
                <div class="transaction-icon" style="background: #ffe2e2;">
                    <i class="fas fa-minus" style="color: #dc5f5f;"></i>
                </div>
                <div class="transaction-details">
                    <div class="transaction-title">Redeemed: Coffee Voucher</div>
                    <div class="transaction-date">3 days ago</div>
                </div>
                <div class="transaction-points negative">-500</div>
            </div>

            <div class="transaction-item">
                <div class="transaction-icon">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="transaction-details">
                    <div class="transaction-title">Leaderboard Rank #4</div>
                    <div class="transaction-date">1 week ago</div>
                </div>
                <div class="transaction-points positive">+200</div>
            </div>
        </div>

        <!-- Special Offers -->
        <div style="background: linear-gradient(135deg, #f0e6cc, #fcf0d5); border-radius: 40px; padding: 2rem; margin-top: 1rem;">
            <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                <i class="fas fa-bolt" style="font-size: 3rem; color: #ff8747;"></i>
                <div>
                    <h3 style="font-family: 'Playfair Display', serif; color: #1f3562;">Flash Sale!</h3>
                    <p>Get 20% bonus points on all quiz packs this weekend. Use code: QUIZ20</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-note">
        © 2025 QuizApex – Earn points, unlock rewards
    </footer>

    <script>
        // Current user points (demo)
        let userPoints = 1240;

        function redeemReward(rewardName, pointsCost) {
            if (userPoints >= pointsCost) {
                userPoints -= pointsCost;
                document.querySelector('.points-balance').textContent = userPoints.toLocaleString();
                alert(`✅ Success! You've redeemed: ${rewardName}\nRemaining points: ${userPoints}`);
                
                // Add to transaction history (demo)
                const transactionHistory = document.querySelector('.transaction-history');
                const newTransaction = document.createElement('div');
                newTransaction.className = 'transaction-item';
                newTransaction.innerHTML = `
                    <div class="transaction-icon" style="background: #ffe2e2;">
                        <i class="fas fa-minus" style="color: #dc5f5f;"></i>
                    </div>
                    <div class="transaction-details">
                        <div class="transaction-title">Redeemed: ${rewardName}</div>
                        <div class="transaction-date">Just now</div>
                    </div>
                    <div class="transaction-points negative">-${pointsCost}</div>
                `;
                transactionHistory.insertBefore(newTransaction, transactionHistory.children[1]);
            } else {
                alert(`❌ Insufficient points!\nYou need ${pointsCost - userPoints} more points to redeem ${rewardName}.`);
            }
        }

        // Profile chip navigation
        document.querySelector('.profile-chip').addEventListener('click', function() {
            window.location.href = 'profile.html';
        });
    </script>
</body>
</html>
         