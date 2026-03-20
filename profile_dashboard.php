<?php
// ============================================
// profile_dashboard.php - Facebook-style User Dashboard
// ============================================
require_once 'config.php';
requireLogin();

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

$initials = strtoupper(substr($user['full_name'], 0, 1));
$joinDate  = date('F Y', strtotime($user['created_at']));
$lastLogin = $user['last_login'] ? date('d M Y, H:i', strtotime($user['last_login'])) : 'First visit!';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($user['full_name']) ?> — Profile</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --blue:      #1877f2;
      --blue-dark: #166fe5;
      --blue-light:#e7f3ff;
      --bg:        #f0f2f5;
      --card:      #ffffff;
      --border:    #dddfe2;
      --text:      #050505;
      --text2:     #65676b;
      --text3:     #8a8d91;
      --green:     #42b72a;
      --red:       #fa3e3e;
      --shadow:    0 1px 2px rgba(0,0,0,0.1);
      --radius:    8px;
      --nav-h:     56px;
    }

    body {
      font-family: 'Nunito', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }

    /* ===== TOPNAV ===== */
    .topnav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 200;
      height: var(--nav-h);
      background: var(--card);
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center;
      padding: 0 16px;
      box-shadow: var(--shadow);
      gap: 8px;
    }

    .nav-logo {
      font-size: 28px; font-weight: 800;
      color: var(--blue);
      letter-spacing: -1px;
      margin-right: 8px;
      flex-shrink: 0;
    }

    .nav-search {
      display: flex; align-items: center; gap: 8px;
      background: var(--bg);
      border-radius: 999px;
      padding: 7px 14px;
      flex: 0 0 240px;
    }
    .nav-search svg { width: 16px; height: 16px; color: var(--text2); flex-shrink: 0; }
    .nav-search input {
      background: none; border: none; outline: none;
      font-size: 14px; font-family: inherit;
      color: var(--text); width: 100%;
    }
    .nav-search input::placeholder { color: var(--text2); }

    .nav-center {
      flex: 1;
      display: flex; align-items: center; justify-content: center;
      gap: 4px;
    }

    .nav-tab {
      display: flex; align-items: center; justify-content: center;
      width: 112px; height: 48px;
      border-radius: var(--radius);
      cursor: pointer;
      color: var(--text2);
      transition: background .15s;
      border-bottom: 3px solid transparent;
      position: relative;
    }
    .nav-tab:hover { background: var(--bg); }
    .nav-tab.active { color: var(--blue); border-bottom-color: var(--blue); }
    .nav-tab svg { width: 24px; height: 24px; }

    .nav-actions {
      display: flex; align-items: center; gap: 8px;
      flex-shrink: 0;
    }

    .nav-icon-btn {
      width: 40px; height: 40px;
      background: var(--bg);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer; border: none;
      color: var(--text);
      transition: background .15s;
      position: relative;
    }
    .nav-icon-btn:hover { background: #dddfe2; }
    .nav-icon-btn svg { width: 20px; height: 20px; }

    .badge {
      position: absolute; top: -2px; right: -2px;
      background: var(--red); color: white;
      font-size: 10px; font-weight: 700;
      min-width: 18px; height: 18px;
      border-radius: 9px; border: 2px solid white;
      display: flex; align-items: center; justify-content: center;
      padding: 0 3px;
    }

    .nav-avatar {
      width: 40px; height: 40px; border-radius: 50%;
      background: var(--blue);
      color: white; font-weight: 700; font-size: 16px;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer; flex-shrink: 0;
    }

    /* ===== MAIN LAYOUT ===== */
    .main-wrap {
      margin-top: var(--nav-h);
      max-width: 1200px;
      margin-left: auto; margin-right: auto;
      padding: 16px;
    }

    /* ===== COVER + PROFILE ===== */
    .profile-top {
      background: var(--card);
      border-radius: 0 0 var(--radius) var(--radius);
      box-shadow: var(--shadow);
      margin-bottom: 16px;
      overflow: hidden;
    }

    .cover-photo {
      height: 312px;
      background: linear-gradient(135deg, #1877f2 0%, #42a5f5 40%, #26c6da 70%, #66bb6a 100%);
      position: relative;
      overflow: hidden;
    }

    .cover-pattern {
      position: absolute; inset: 0;
      background-image:
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255,255,255,0.06) 0%, transparent 40%),
        radial-gradient(circle at 60% 80%, rgba(0,0,0,0.08) 0%, transparent 40%);
    }

    .cover-edit-btn {
      position: absolute; bottom: 16px; right: 16px;
      background: white; color: var(--text);
      border: none; border-radius: 6px;
      padding: 7px 14px;
      font-size: 14px; font-weight: 600;
      font-family: inherit;
      display: flex; align-items: center; gap: 6px;
      cursor: pointer; box-shadow: var(--shadow);
    }
    .cover-edit-btn svg { width: 16px; height: 16px; }

    .profile-info-row {
      padding: 0 24px 16px;
      display: flex; align-items: flex-end;
      gap: 16px;
    }

    .profile-avatar-wrap {
      position: relative;
      margin-top: -56px;
      flex-shrink: 0;
    }

    .profile-avatar {
      width: 168px; height: 168px;
      border-radius: 50%;
      border: 4px solid white;
      background: var(--blue);
      color: white;
      font-size: 60px; font-weight: 800;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .avatar-cam {
      position: absolute; bottom: 8px; right: 8px;
      width: 36px; height: 36px;
      background: #dddfe2;
      border-radius: 50%; border: 2px solid white;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
    }
    .avatar-cam svg { width: 18px; height: 18px; color: var(--text); }

    .profile-meta {
      flex: 1;
      padding-bottom: 8px;
    }

    .profile-name {
      font-size: 28px; font-weight: 800;
      color: var(--text); letter-spacing: -0.5px;
      margin-bottom: 2px;
    }

    .profile-friends {
      font-size: 15px; color: var(--text2); font-weight: 500;
    }

    .profile-friends strong { color: var(--text); }

    .friend-avatars {
      display: flex; margin-top: 6px;
    }

    .friend-thumb {
      width: 32px; height: 32px;
      border-radius: 50%;
      border: 2px solid white;
      margin-right: -8px;
      font-size: 12px; font-weight: 700; color: white;
      display: flex; align-items: center; justify-content: center;
    }

    .profile-actions {
      display: flex; align-items: center; gap: 8px;
      padding-bottom: 8px;
      flex-shrink: 0;
    }

    .btn-blue {
      background: var(--blue); color: white;
      border: none; border-radius: 6px;
      padding: 8px 16px;
      font-size: 15px; font-weight: 700;
      font-family: inherit; cursor: pointer;
      display: flex; align-items: center; gap: 6px;
      transition: background .15s;
    }
    .btn-blue:hover { background: var(--blue-dark); }
    .btn-blue svg { width: 18px; height: 18px; }

    .btn-gray {
      background: #e4e6eb; color: var(--text);
      border: none; border-radius: 6px;
      padding: 8px 16px;
      font-size: 15px; font-weight: 700;
      font-family: inherit; cursor: pointer;
      display: flex; align-items: center; gap: 6px;
      transition: background .15s;
    }
    .btn-gray:hover { background: #ccd0d5; }
    .btn-gray svg { width: 18px; height: 18px; }

    .profile-nav {
      border-top: 1px solid var(--border);
      padding: 0 24px;
      display: flex; align-items: center; gap: 4px;
    }

    .profile-nav-tab {
      padding: 14px 16px;
      font-size: 15px; font-weight: 600;
      color: var(--text2);
      cursor: pointer;
      border-bottom: 3px solid transparent;
      transition: all .15s;
    }
    .profile-nav-tab:hover { background: var(--bg); border-radius: 8px 8px 0 0; color: var(--text); }
    .profile-nav-tab.active { color: var(--blue); border-bottom-color: var(--blue); }

    /* ===== CONTENT GRID ===== */
    .content-grid {
      display: grid;
      grid-template-columns: 360px 1fr;
      gap: 16px;
      align-items: start;
    }

    /* ===== CARDS ===== */
    .card {
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 16px;
      margin-bottom: 16px;
    }

    .card-title {
      font-size: 20px; font-weight: 800;
      color: var(--text); margin-bottom: 12px;
    }

    /* Intro card */
    .intro-row {
      display: flex; align-items: center; gap: 10px;
      padding: 8px 0;
      font-size: 15px; color: var(--text2);
      border-bottom: 1px solid var(--border);
    }
    .intro-row:last-child { border-bottom: none; }
    .intro-row svg { width: 22px; height: 22px; color: var(--text2); flex-shrink: 0; }
    .intro-row strong { color: var(--text); }

    .edit-details-btn {
      width: 100%; margin-top: 12px;
      background: var(--bg); color: var(--text);
      border: none; border-radius: 6px;
      padding: 8px; font-size: 15px; font-weight: 600;
      font-family: inherit; cursor: pointer;
      transition: background .15s;
    }
    .edit-details-btn:hover { background: #dddfe2; }

    /* Photos card */
    .photos-grid {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 4px;
      border-radius: 6px; overflow: hidden;
    }

    .photo-thumb {
      aspect-ratio: 1;
      border-radius: 4px;
      overflow: hidden;
    }

    .photo-thumb div {
      width: 100%; height: 100%;
    }

    /* Friends card */
    .friends-count { font-size: 17px; color: var(--text2); margin-bottom: 12px; }
    .friends-count strong { color: var(--blue); }

    .friends-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }

    .friend-card { text-align: center; cursor: pointer; }

    .friend-avatar {
      width: 100%; aspect-ratio: 1;
      border-radius: 8px;
      font-size: 24px; font-weight: 800; color: white;
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 6px;
    }

    .friend-name { font-size: 13px; font-weight: 600; color: var(--text); }

    /* ===== POSTS FEED ===== */
    /* Create post */
    .create-post {
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 12px 16px;
      margin-bottom: 16px;
    }

    .create-post-top {
      display: flex; align-items: center; gap: 10px;
      margin-bottom: 10px;
    }

    .create-post-input {
      flex: 1;
      background: var(--bg);
      border: none; border-radius: 999px;
      padding: 10px 16px;
      font-size: 16px; font-family: inherit;
      color: var(--text2); cursor: pointer;
      outline: none;
    }
    .create-post-input:focus { background: #e4e6eb; }

    .create-post-divider { border: none; border-top: 1px solid var(--border); margin: 8px 0; }

    .create-post-btns {
      display: flex; align-items: center;
    }

    .cp-btn {
      flex: 1; display: flex; align-items: center; justify-content: center;
      gap: 6px; padding: 8px;
      border-radius: 6px; border: none; background: none;
      font-size: 14px; font-weight: 700; font-family: inherit;
      color: var(--text2); cursor: pointer;
      transition: background .15s;
    }
    .cp-btn:hover { background: var(--bg); }
    .cp-btn svg { width: 22px; height: 22px; }
    .cp-btn.red svg { color: #f02849; }
    .cp-btn.orange svg { color: #f7b928; }
    .cp-btn.green svg { color: #45bd62; }

    /* Post card */
    .post-card {
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      margin-bottom: 16px;
      overflow: hidden;
    }

    .post-header {
      display: flex; align-items: center; gap: 10px;
      padding: 12px 16px;
    }

    .post-avatar {
      width: 40px; height: 40px; border-radius: 50%;
      font-size: 16px; font-weight: 800; color: white;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }

    .post-meta { flex: 1; }
    .post-author { font-size: 15px; font-weight: 700; color: var(--text); }
    .post-time   { font-size: 12px; color: var(--text2); display: flex; align-items: center; gap: 4px; }
    .post-time svg { width: 12px; height: 12px; }

    .post-more {
      width: 36px; height: 36px; border-radius: 50%;
      background: none; border: none; cursor: pointer;
      color: var(--text2); display: flex; align-items: center; justify-content: center;
    }
    .post-more:hover { background: var(--bg); }
    .post-more svg { width: 20px; height: 20px; }

    .post-text {
      padding: 0 16px 12px;
      font-size: 15px; line-height: 1.6; color: var(--text);
    }

    .post-image {
      width: 100%;
      height: 320px;
      display: flex; align-items: center; justify-content: center;
      font-size: 80px;
    }

    .post-stats {
      padding: 8px 16px;
      display: flex; align-items: center; justify-content: space-between;
      border-bottom: 1px solid var(--border);
      font-size: 14px; color: var(--text2);
    }

    .post-likes { display: flex; align-items: center; gap: 4px; }
    .like-emoji { font-size: 16px; }

    .post-actions {
      display: flex; align-items: center;
      padding: 4px 8px;
    }

    .post-action-btn {
      flex: 1; display: flex; align-items: center; justify-content: center;
      gap: 6px; padding: 8px;
      border-radius: 6px; border: none; background: none;
      font-size: 14px; font-weight: 700; font-family: inherit;
      color: var(--text2); cursor: pointer;
      transition: background .15s, color .15s;
    }
    .post-action-btn:hover { background: var(--bg); color: var(--text); }
    .post-action-btn svg { width: 20px; height: 20px; }
    .post-action-btn.liked { color: var(--blue); }

    /* Stories */
    .stories-row {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 10px;
      margin-bottom: 16px;
    }

    .story-card {
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
      cursor: pointer;
      transition: transform .15s;
      aspect-ratio: 9/14;
      position: relative;
    }
    .story-card:hover { transform: scale(1.02); }

    .story-bg {
      width: 100%; height: 100%;
      display: flex; align-items: flex-end;
      padding: 10px;
    }

    .story-avatar {
      position: absolute; top: 10px; left: 10px;
      width: 40px; height: 40px; border-radius: 50%;
      border: 3px solid var(--blue);
      font-size: 16px; font-weight: 800; color: white;
      display: flex; align-items: center; justify-content: center;
    }

    .story-name {
      font-size: 12px; font-weight: 700; color: white;
      text-shadow: 0 1px 3px rgba(0,0,0,0.5);
      position: absolute; bottom: 10px; left: 10px; right: 10px;
    }

    .story-add {
      background: var(--card);
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      gap: 8px; padding: 10px;
      aspect-ratio: 9/14;
    }

    .story-add-icon {
      width: 44px; height: 44px; border-radius: 50%;
      background: var(--blue);
      display: flex; align-items: center; justify-content: center;
    }
    .story-add-icon svg { width: 22px; height: 22px; color: white; }
    .story-add span { font-size: 12px; font-weight: 700; color: var(--text); text-align: center; }

    /* Right sidebar */
    .sidebar-right { display: none; }

    /* Status indicator */
    .online-dot {
      width: 10px; height: 10px; border-radius: 50%;
      background: var(--green); border: 2px solid white;
      position: absolute; bottom: 2px; right: 2px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 960px) {
      .content-grid { grid-template-columns: 1fr; }
      .stories-row { grid-template-columns: repeat(3, 1fr); }
      .nav-center { display: none; }
    }
    @media (max-width: 600px) {
      .profile-info-row { flex-direction: column; align-items: center; text-align: center; }
      .profile-avatar-wrap { margin-top: -40px; }
      .profile-avatar { width: 120px; height: 120px; font-size: 42px; }
      .profile-actions { justify-content: center; }
      .main-wrap { padding: 8px; }
      .stories-row { grid-template-columns: repeat(2, 1fr); }
    }

    /* Animations */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .card, .post-card, .create-post, .profile-top {
      animation: fadeUp .4s ease both;
    }
  </style>
</head>
<body>

<!-- ===== TOP NAV ===== -->
<nav class="topnav">
  <div class="nav-logo">f</div>

  <div class="nav-search">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
    <input type="text" placeholder="Search">
  </div>

  <div class="nav-center">
    <div class="nav-tab active">
      <svg fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
    </div>
    <div class="nav-tab">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
    </div>
    <div class="nav-tab">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.069A1 1 0 0121 8.876V15.12a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
    </div>
    <div class="nav-tab">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
    </div>
  </div>

  <div class="nav-actions">
    <button class="nav-icon-btn">
      <svg fill="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    </button>
    <button class="nav-icon-btn" style="position:relative">
      <svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
      <span class="badge">3</span>
    </button>
    <button class="nav-icon-btn" style="position:relative">
      <svg fill="currentColor" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
      <span class="badge">5</span>
    </button>
    <div class="nav-avatar" style="background:var(--blue)"><?= $initials ?></div>
  </div>
</nav>

<!-- ===== MAIN ===== -->
<div class="main-wrap" style="margin-top: calc(var(--nav-h) + 0px)">

  <!-- ===== PROFILE TOP ===== -->
  <div class="profile-top">
    <div class="cover-photo">
      <div class="cover-pattern"></div>
      <button class="cover-edit-btn">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Edit Cover Photo
      </button>
    </div>

    <div class="profile-info-row">
      <div class="profile-avatar-wrap">
        <div class="profile-avatar"><?= $initials ?></div>
        <div class="avatar-cam">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
      </div>

      <div class="profile-meta">
        <div class="profile-name"><?= htmlspecialchars($user['full_name']) ?></div>
        <div class="profile-friends"><strong>248</strong> friends</div>
        <div class="friend-avatars">
          <?php
          $colors = ['#e74c3c','#3498db','#2ecc71','#9b59b6','#f39c12','#1abc9c'];
          $names = ['A','B','C','D','E','F'];
          foreach($names as $i => $n):
          ?>
          <div class="friend-thumb" style="background:<?= $colors[$i] ?>"><?= $n ?></div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="profile-actions">
        <button class="btn-blue">
          <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
          Add to Story
        </button>
        <button class="btn-gray">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
          Edit Profile
        </button>
        <button class="btn-gray" style="padding:8px 10px">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/></svg>
        </button>
        <a href="logout.php" class="btn-gray" style="text-decoration:none">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          Logout
        </a>
      </div>
    </div>

    <div class="profile-nav">
      <div class="profile-nav-tab active">Posts</div>
      <div class="profile-nav-tab">About</div>
      <div class="profile-nav-tab">Friends</div>
      <div class="profile-nav-tab">Photos</div>
      <div class="profile-nav-tab">Videos</div>
      <div class="profile-nav-tab">More ▾</div>
    </div>
  </div>

  <!-- ===== STORIES ===== -->
  <div class="stories-row">
    <div class="card story-add" style="border-radius:var(--radius); box-shadow:var(--shadow); margin-bottom:0; padding:0; overflow:hidden;">
      <div style="height:60%; background:var(--bg); display:flex; align-items:center; justify-content:center;">
        <div class="profile-avatar" style="width:60px;height:60px;font-size:22px"><?= $initials ?></div>
      </div>
      <div style="padding:12px; text-align:center;">
        <div class="story-add-icon" style="margin:0 auto 6px">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        </div>
        <span style="font-size:13px;font-weight:700;color:var(--text)">Create Story</span>
      </div>
    </div>

    <?php
    $stories = [
      ['name'=>'Alex M.',   'emoji'=>'🌅', 'bg'=>'linear-gradient(135deg,#ff6b6b,#feca57)'],
      ['name'=>'Sarah K.',  'emoji'=>'🏖️', 'bg'=>'linear-gradient(135deg,#48dbfb,#ff9ff3)'],
      ['name'=>'Mike T.',   'emoji'=>'🎸', 'bg'=>'linear-gradient(135deg,#1dd1a1,#10ac84)'],
      ['name'=>'Lisa R.',   'emoji'=>'🌸', 'bg'=>'linear-gradient(135deg,#ff9ff3,#ffeaa7)'],
    ];
    foreach($stories as $s):
    ?>
    <div class="story-card">
      <div class="story-bg" style="background:<?= $s['bg'] ?>;">
        <div class="story-avatar" style="background:rgba(0,0,0,0.3)"><?= substr($s['name'],0,1) ?></div>
        <div style="font-size:48px;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%)"><?= $s['emoji'] ?></div>
        <div class="story-name"><?= $s['name'] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- ===== CONTENT GRID ===== -->
  <div class="content-grid">

    <!-- LEFT COLUMN -->
    <div class="left-col">

      <!-- Intro -->
      <div class="card">
        <div class="card-title">Intro</div>

        <div class="intro-row">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          <span><?= htmlspecialchars($user['full_name']) ?></span>
        </div>

        <div class="intro-row">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
          <span><?= htmlspecialchars($user['email']) ?></span>
        </div>

        <div class="intro-row">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
          <span>Role: <strong><?= ucfirst($user['role']) ?></strong></span>
        </div>

        <div class="intro-row">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
          <span>Joined <strong><?= $joinDate ?></strong></span>
        </div>

        <div class="intro-row">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span>Last login: <strong><?= $lastLogin ?></strong></span>
        </div>

        <div class="intro-row">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <span>Status: <strong style="color:var(--green)"><?= $user['is_active'] ? '✓ Active' : '✗ Inactive' ?></strong></span>
        </div>

        <button class="edit-details-btn">Edit Details</button>
      </div>

      <!-- Photos -->
      <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
          <div class="card-title" style="margin-bottom:0">Photos</div>
          <a href="#" style="color:var(--blue);font-size:15px;font-weight:600;text-decoration:none">See All Photos</a>
        </div>
        <div class="photos-grid">
          <?php
          $photoColors = [
            'linear-gradient(135deg,#667eea,#764ba2)',
            'linear-gradient(135deg,#f093fb,#f5576c)',
            'linear-gradient(135deg,#4facfe,#00f2fe)',
            'linear-gradient(135deg,#43e97b,#38f9d7)',
            'linear-gradient(135deg,#fa709a,#fee140)',
            'linear-gradient(135deg,#a18cd1,#fbc2eb)',
            'linear-gradient(135deg,#ffecd2,#fcb69f)',
            'linear-gradient(135deg,#a1c4fd,#c2e9fb)',
            'linear-gradient(135deg,#fd7043,#ff8a65)',
          ];
          $photoEmojis = ['🏔️','🌊','🌸','🦋','🌺','🎨','🌿','✨','🎭'];
          foreach($photoColors as $i => $pc):
          ?>
          <div class="photo-thumb">
            <div style="background:<?= $pc ?>;display:flex;align-items:center;justify-content:center;font-size:28px;height:100%;min-height:100px"><?= $photoEmojis[$i] ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Friends -->
      <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
          <div class="card-title" style="margin-bottom:0">Friends</div>
          <a href="#" style="color:var(--blue);font-size:15px;font-weight:600;text-decoration:none">See All</a>
        </div>
        <div class="friends-count"><strong>248</strong> friends</div>
        <div class="friends-grid">
          <?php
          $friends = [
            ['name'=>'Alex M.',  'color'=>'#e74c3c'],
            ['name'=>'Sarah K.', 'color'=>'#3498db'],
            ['name'=>'Mike T.',  'color'=>'#2ecc71'],
            ['name'=>'Lisa R.',  'color'=>'#9b59b6'],
            ['name'=>'Tom W.',   'color'=>'#f39c12'],
            ['name'=>'Anna P.',  'color'=>'#1abc9c'],
          ];
          foreach($friends as $f):
          ?>
          <div class="friend-card">
            <div class="friend-avatar" style="background:<?= $f['color'] ?>;border-radius:8px"><?= substr($f['name'],0,1) ?></div>
            <div class="friend-name"><?= $f['name'] ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN / FEED -->
    <div class="right-col">

      <!-- Create Post -->
      <div class="create-post">
        <div class="create-post-top">
          <div class="profile-avatar" style="width:40px;height:40px;font-size:16px;border-radius:50%"><?= $initials ?></div>
          <input class="create-post-input" type="text" placeholder="What's on your mind, <?= htmlspecialchars(explode(' ',$user['full_name'])[0]) ?>?">
        </div>
        <hr class="create-post-divider">
        <div class="create-post-btns">
          <button class="cp-btn red">
            <svg class="" fill="none" viewBox="0 0 24 24" stroke="#f02849" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.069A1 1 0 0121 8.876V15.12a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            Live Video
          </button>
          <button class="cp-btn green">
            <svg fill="none" viewBox="0 0 24 24" stroke="#45bd62" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Photo/Video
          </button>
          <button class="cp-btn orange">
            <svg fill="none" viewBox="0 0 24 24" stroke="#f7b928" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Feeling/Activity
          </button>
        </div>
      </div>

      <!-- Posts -->
      <?php
      $posts = [
        [
          'text'    => 'Just joined this awesome platform! Excited to connect with everyone here. 🎉 Looking forward to sharing updates and staying connected.',
          'time'    => 'Just now',
          'likes'   => 42,
          'comments'=> 8,
          'shares'  => 3,
          'bg'      => 'linear-gradient(135deg,#667eea,#764ba2)',
          'emoji'   => '🎉',
          'liked'   => true,
        ],
        [
          'text'    => 'Beautiful morning today! ☀️ Started the day with a 5km run and feeling great. Who else loves morning workouts?',
          'time'    => '2 hours ago',
          'likes'   => 128,
          'comments'=> 24,
          'shares'  => 12,
          'bg'      => 'linear-gradient(135deg,#f093fb,#f5576c)',
          'emoji'   => '🌅',
          'liked'   => false,
        ],
        [
          'text'    => 'Working on some exciting new projects lately. The journey of learning never stops! 💻 #coding #webdev',
          'time'    => 'Yesterday at 3:45 PM',
          'likes'   => 76,
          'comments'=> 15,
          'shares'  => 7,
          'bg'      => 'linear-gradient(135deg,#4facfe,#00f2fe)',
          'emoji'   => '💻',
          'liked'   => true,
        ],
      ];
      foreach($posts as $p):
      ?>
      <div class="post-card">
        <div class="post-header">
          <div class="post-avatar" style="background:var(--blue)"><?= $initials ?></div>
          <div class="post-meta">
            <div class="post-author"><?= htmlspecialchars($user['full_name']) ?></div>
            <div class="post-time">
              <?= $p['time'] ?>
              <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.523-1.943A5.977 5.977 0 0116 10c0 .34-.028.675-.083 1H15a2 2 0 00-2 2v2.197A5.973 5.973 0 0110 16v-2a2 2 0 00-2-2 2 2 0 01-2-2 2 2 0 00-1.668-1.973z" clip-rule="evenodd"/></svg>
            </div>
          </div>
          <button class="post-more">
            <svg fill="currentColor" viewBox="0 0 20 20"><path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z"/></svg>
          </button>
        </div>

        <div class="post-text"><?= htmlspecialchars($p['text']) ?></div>

        <div class="post-image" style="background:<?= $p['bg'] ?>"><?= $p['emoji'] ?></div>

        <div class="post-stats">
          <div class="post-likes">
            <span class="like-emoji">👍</span>
            <span class="like-emoji">❤️</span>
            <span class="like-emoji">😂</span>
            <?= $p['likes'] ?>
          </div>
          <div>
            <span><?= $p['comments'] ?> comments &nbsp;·&nbsp; <?= $p['shares'] ?> shares</span>
          </div>
        </div>

        <div class="post-actions">
          <button class="post-action-btn <?= $p['liked'] ? 'liked' : '' ?>">
            <svg fill="<?= $p['liked'] ? 'currentColor' : 'none' ?>" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
            Like
          </button>
          <button class="post-action-btn">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            Comment
          </button>
          <button class="post-action-btn">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            Share
          </button>
        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</div>

<script>
// Tab switching
document.querySelectorAll('.nav-tab').forEach(tab => {
  tab.addEventListener('click', function() {
    document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
    this.classList.add('active');
  });
});

document.querySelectorAll('.profile-nav-tab').forEach(tab => {
  tab.addEventListener('click', function() {
    document.querySelectorAll('.profile-nav-tab').forEach(t => t.classList.remove('active'));
    this.classList.add('active');
  });
});

// Like toggle
document.querySelectorAll('.post-action-btn').forEach(btn => {
  if (btn.textContent.trim() === 'Like') {
    btn.addEventListener('click', function() {
      this.classList.toggle('liked');
      const svg = this.querySelector('svg');
      if (this.classList.contains('liked')) {
        svg.setAttribute('fill', 'currentColor');
      } else {
        svg.setAttribute('fill', 'none');
      }
    });
  }
});
</script>

</body>
</html>
