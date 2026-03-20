<?php
// ============================================
// dashboard.php - User Dashboard
// ============================================
require_once 'config.php';
requireLogin();
header('Location: profile_dashboard.php');
exit();
// Redirect admins to admin dashboard
if (isAdmin()) {
    header('Location: admin_dashboard.php');
    exit();
}

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SecurePortal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="app-page">
    <nav class="topnav">
        <div class="nav-brand">
            <div class="brand-icon small">
                <svg viewBox="0 0 40 40" fill="none"><rect width="40" height="40" rx="10" fill="white" fill-opacity="0.15"/><path d="M20 8L28 14V22C28 26.4 24.4 30.4 20 32C15.6 30.4 12 26.4 12 22V14L20 8Z" fill="white" fill-opacity="0.9"/><path d="M17 20.5L19 22.5L23 18.5" stroke="#1a1a2e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <span>SecurePortal</span>
        </div>
        <div class="nav-user">
            <div class="avatar"><?= strtoupper(substr($user['full_name'], 0, 1)) ?></div>
            <span><?= htmlspecialchars($user['full_name']) ?></span>
            <span class="role-badge user">User</span>
            <a href="logout.php" class="nav-logout">
                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/></svg>
                Logout
            </a>
        </div>
    </nav>

    <main class="app-main">
        <div class="page-header">
            <div>
                <h1>Hello, <?= htmlspecialchars(explode(' ', $user['full_name'])[0]) ?>! 👋</h1>
                <p>Welcome to your personal dashboard.</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Account Status</span>
                    <span class="stat-value"><?= $user['is_active'] ? 'Active' : 'Inactive' ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Member Since</span>
                    <span class="stat-value"><?= date('M Y', strtotime($user['created_at'])) ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Last Login</span>
                    <span class="stat-value"><?= $user['last_login'] ? date('d M, H:i', strtotime($user['last_login'])) : 'First time!' ?></span>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h3>Account Information</h3>
            <div class="info-grid">
                <div class="info-row">
                    <span class="info-label">Full Name</span>
                    <span class="info-value"><?= htmlspecialchars($user['full_name']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Username</span>
                    <span class="info-value">@<?= htmlspecialchars($user['username']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value"><?= htmlspecialchars($user['email']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Role</span>
                    <span class="info-value"><span class="role-badge user">User</span></span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
