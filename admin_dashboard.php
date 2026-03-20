<?php
// ============================================
// admin_dashboard.php - Admin Dashboard
// ============================================
require_once 'config.php';
requireLogin();
requireAdmin();

$conn = getDBConnection();

// Handle toggle active/deactivate
if (isset($_POST['toggle_user']) && isset($_POST['user_id'])) {
    $uid = (int)$_POST['user_id'];
    if ($uid !== $_SESSION['user_id']) { // Can't deactivate self
        $toggle = $conn->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
        $toggle->bind_param("i", $uid);
        $toggle->execute();
        $toggle->close();
    }
    header('Location: admin_dashboard.php');
    exit();
}

// Handle delete user
if (isset($_POST['delete_user']) && isset($_POST['user_id'])) {
    $uid = (int)$_POST['user_id'];
    if ($uid !== $_SESSION['user_id']) {
        $del = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $del->bind_param("i", $uid);
        $del->execute();
        $del->close();
    }
    header('Location: admin_dashboard.php');
    exit();
}

// Stats
$totalUsers  = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$activeUsers = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user' AND is_active=1")->fetch_assoc()['c'];
$totalAdmins = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='admin'")->fetch_assoc()['c'];
$newToday    = $conn->query("SELECT COUNT(*) as c FROM users WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['c'];

// All users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — SecurePortal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="app-page">
    <nav class="topnav admin-nav">
        <div class="nav-brand">
            <div class="brand-icon small">
                <svg viewBox="0 0 40 40" fill="none"><rect width="40" height="40" rx="10" fill="white" fill-opacity="0.15"/><path d="M20 8L28 14V22C28 26.4 24.4 30.4 20 32C15.6 30.4 12 26.4 12 22V14L20 8Z" fill="white" fill-opacity="0.9"/><path d="M17 20.5L19 22.5L23 18.5" stroke="#1a1a2e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <span>SecurePortal</span>
            <span class="nav-subtitle">Admin Panel</span>
        </div>
        <div class="nav-user">
            <div class="avatar admin-avatar"><?= strtoupper(substr($_SESSION['full_name'], 0, 1)) ?></div>
            <span><?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <span class="role-badge admin">Admin</span>
            <a href="logout.php" class="nav-logout">
                <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/></svg>
                Logout
            </a>
        </div>
    </nav>

    <main class="app-main">
        <div class="page-header">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Manage users and monitor system activity.</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-grid four-col">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg viewBox="0 0 20 20" fill="currentColor"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Total Users</span>
                    <span class="stat-value"><?= $totalUsers ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Active Users</span>
                    <span class="stat-value"><?= $activeUsers ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Admins</span>
                    <span class="stat-value"><?= $totalAdmins ?></span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/></svg>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Joined Today</span>
                    <span class="stat-value"><?= $newToday ?></span>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="table-card">
            <div class="table-header">
                <h3>All Users</h3>
                <input type="text" id="searchInput" placeholder="Search users..." class="table-search" onkeyup="filterTable()">
            </div>
            <div class="table-wrapper">
                <table id="usersTable">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar small <?= $u['role'] === 'admin' ? 'admin-avatar' : '' ?>"><?= strtoupper(substr($u['full_name'], 0, 1)) ?></div>
                                    <div>
                                        <div class="user-name"><?= htmlspecialchars($u['full_name']) ?></div>
                                        <div class="user-handle">@<?= htmlspecialchars($u['username']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="role-badge <?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                            <td><span class="status-badge <?= $u['is_active'] ? 'active' : 'inactive' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                            <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td><?= $u['last_login'] ? date('d M, H:i', strtotime($u['last_login'])) : '—' ?></td>
                            <td>
                                <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                <div class="action-btns">
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <button type="submit" name="toggle_user" class="btn-sm <?= $u['is_active'] ? 'btn-warn' : 'btn-success' ?>">
                                            <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
                                        </button>
                                    </form>
                                    <?php if ($u['role'] !== 'admin'): ?>
                                    <form method="POST" style="display:inline" onsubmit="return confirm('Delete this user?')">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <button type="submit" name="delete_user" class="btn-sm btn-danger">Delete</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                                <?php else: ?>
                                    <span class="text-muted">You</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
    function filterTable() {
        const q = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#usersTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    }
    </script>
</body>
</html>
