<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header("Location: " . site_url('login'));
    exit;
}
$user = $user ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🐾 user Panel 🐾</title>
<style>
/* GENERAL STYLES */
body {
    font-family: 'Comic Sans MS', cursive, sans-serif;
    background: linear-gradient(to bottom right, #fff0f5, #ffe4e1);
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    text-align: center;
}

/* FLOATING CATS & HEARTS */
.floating {
    position: absolute;
    font-size: 35px;
    opacity: 0.8;
    animation: floatUp 12s linear infinite, swing 4s ease-in-out infinite;
    pointer-events: none;
}
.floating.heart { color: #ff69b4; font-size: 25px; }
@keyframes floatUp {
    from { transform: translateY(100vh) rotate(0deg); opacity: 0.7; }
    to { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
}
@keyframes swing {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(10px); }
}

/* HEADER BAR */
.header-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(90deg, #ffb6c1, #ff69b4);
    padding: 14px 20px;
    border-radius: 0 0 25px 25px;
    color: white;
    font-weight: bold;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}
.header-bar .welcome { font-size: 16px; }
.header-bar a {
    color: white;
    text-decoration: none;
    background: #ff69b4;
    padding: 6px 14px;
    border-radius: 25px;
    transition: 0.3s;
}
.header-bar a:hover { background: #ff1493; transform: scale(1.1); }

/* PANEL CONTAINER */
.panel-container {
    width: 90%;
    max-width: 1000px;
    margin: 20px auto;
    display: flex;
    flex-direction: column;
    gap: 25px;
}

/* TABS */
.tabs {
    display: flex;
    justify-content: center;
    gap: 12px;
}
.tabs button {
    background: #ffb6c1;
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.4s;
    box-shadow: 0 6px 10px rgba(0,0,0,0.15);
}
.tabs button.active { background: #ff69b4; transform: scale(1.1); }

/* TAB CONTENT */
.tab-content {
    display: none;
    background: #fff0f5;
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.18);
    animation: fadeIn 0.5s ease-in-out;
}
.tab-content.active { display: block; }

@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

/* PROFILE CARD */
.profile-card {
    display: flex;
    align-items: center;
    gap: 30px;
    flex-wrap: wrap;
    background: linear-gradient(135deg, #ffe4e1, #fff0f5);
    padding: 20px;
    border-radius: 25px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    transition: transform 0.3s;
}
.profile-card:hover { transform: scale(1.02); }

.profile-card img {
    border-radius: 50%;
    border: 5px solid #ffb6c1;
    width: 140px;
    height: 140px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: transform 0.3s;
}
.profile-card img:hover { transform: scale(1.15) rotate(10deg); }

.profile-info { flex: 1; text-align: left; }
.profile-info p { font-size: 16px; margin: 6px 0; }
.edit-btn { margin-top: 12px; }

/* STATS BOX */
.stats-box {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 20px;
}
.stat {
    flex: 1;
    min-width: 180px;
    background: linear-gradient(135deg, #ffb6c1, #ff69b4);
    color: white;
    padding: 20px;
    border-radius: 25px;
    text-align: center;
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
}
.stat:hover { transform: scale(1.05); box-shadow: 0 8px 18px rgba(0,0,0,0.25); }
.stat h3 { margin: 0 0 10px; }

/* PROGRESS BAR */
.progress-container {
    background: #ffe4e1;
    border-radius: 20px;
    overflow: hidden;
    height: 20px;
    margin-top: 10px;
}
.progress-bar {
    height: 100%;
    width: 80%;
    background: #ff69b4;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding-right: 6px;
    animation: fillBar 2s ease-out forwards;
}
@keyframes fillBar {
    from { width: 0; }
    to { width: 80%; }
}

/* ACTIVITY TIMELINE */
.activity-timeline {
    border-left: 3px solid #ffb6c1;
    padding-left: 20px;
    position: relative;
}
.activity-timeline li {
    position: relative;
    list-style: none;
    padding: 10px 0 10px 20px;
    font-size: 15px;
}
.activity-timeline li::before {
    content: "🐾";
    position: absolute;
    left: -28px;
    font-size: 18px;
    animation: bounce 2s infinite;
}
@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

/* SETTINGS */
.change-password input {
    width: 90%;
    padding: 12px;
    margin: 6px 0;
    border-radius: 20px;
    border: 2px solid #ffb6c1;
}
.change-password input:focus { border-color: #ff69b4; }
.save-btn {
    background-color: #ff69b4;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 14px;
    margin-top: 10px;
    transition: 0.3s;
}

.edit-btn {
    background: linear-gradient(135deg, #ffb6c1, #ff69b4);
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 6px 12px rgba(255,105,180,0.4);
    position: relative;
    overflow: hidden;
}

.edit-btn::after {
    content: "🐾";
    position: absolute;
    right: -25px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    opacity: 0;
    transition: all 0.3s ease;
}

.edit-btn:hover {
    transform: scale(1.1) rotate(-2deg);
    box-shadow: 0 8px 20px rgba(255,105,180,0.6);
}

.edit-btn:hover::after {
    right: 10px;
    opacity: 1;
    animation: pawBounce 0.6s ease infinite;
}

@keyframes pawBounce {
    0%, 100% { transform: translateY(-50%) scale(1); }
    50% { transform: translateY(-60%) scale(1.2); }
}

.save-btn:hover { background-color: #ff1493; transform: scale(1.05); }

</style>
</head>
<body>

<!-- Floating cats & hearts -->

<div class="header-bar">
    <div class="welcome">🐾 Hello, <?= htmlspecialchars($user['first_name'] ?? 'User'); ?>!</div>
    <div><a href="<?= site_url('logout'); ?>">🚪 Logout</a></div>
</div>


<div class="panel-container">

    <!-- STATS -->
    <div class="stats-box">
        <div class="stat">
            <h3>📊 Profile Completion</h3>
            <div class="progress-container">
                <div class="progress-bar">80%</div>
            </div>
        </div>
        <div class="stat">
            <h3>📝 Updates Made</h3>
            <p>5 🐾</p>
        </div>
        <div class="stat">
            <h3>📅 Last Login</h3>
            <p>2025-10-12</p>
        </div>
    </div>

    <!-- TABS -->
    <div class="tabs">
        <button class="tab-btn active" onclick="showTab('profile')">Profile</button>
        <button class="tab-btn" onclick="showTab('activity')">Activity</button>
        <button class="tab-btn" onclick="showTab('settings')">Settings</button>
    </div>

    <!-- PROFILE TAB -->
    <div id="profile" class="tab-content active">
        <div class="profile-card">
            <?php if (!empty($user['profile_pic'])): ?>
                <img src="/upload/students/<?= $user['profile_pic'] ?>" alt="Profile">
            <?php else: ?>
                <img src="/upload/default.png" alt="No Profile">
            <?php endif; ?>
            <div class="profile-info">
                <p><strong>ID:</strong> <?= htmlspecialchars($user['id'] ?? 'N/A'); ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($user['first_name'] . " " . $user['last_name'] ?? 'N/A'); ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['emails'] ?? 'N/A'); ?></p>
                <a href="<?= site_url('user_update/' . ($user['id'] ?? 0)); ?>">
                    <button class="edit-btn">✏️ Edit Profile</button>
                </a>
            </div>
        </div>
    </div>

    <!-- ACTIVITY TAB -->
    <div id="activity" class="tab-content">
        <h2>🐾 Recent Activity 🐾</h2>
        <ul class="activity-timeline">
            <li>Logged in on 2025-10-12 10:30 🐱</li>
            <li>Updated profile picture 🖼️</li>
            <li>Changed email address 📧</li>
        </ul>
    </div>

    <!-- SETTINGS TAB -->
    <div id="settings" class="tab-content">
        <h2>⚙️ Settings ⚙️</h2>
        <div class="change-password">
            <form action="<?= site_url('user_update/' . ($user['id'] ?? 0)); ?>" method="POST">
                <input type="password" name="current_password" placeholder="Current Password" required><br>
                <input type="password" name="new_password" placeholder="New Password" required><br>
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required><br>
                <button type="submit" class="save-btn">💾 Save Password</button>
            </form>
        </div>
    </div>
</div>

<script>
function showTab(tabId){
    const tabs = document.querySelectorAll('.tab-content');
    const btns = document.querySelectorAll('.tab-btn');
    tabs.forEach(t => t.classList.remove('active'));
    btns.forEach(b => b.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    event.currentTarget.classList.add('active');
}
</script>

</body>
</html>
