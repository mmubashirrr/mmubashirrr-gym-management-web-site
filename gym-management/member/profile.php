<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$member_data = null;

try {
    $stmt = $pdo->prepare("
        SELECT m.*, u.name, u.email 
        FROM members m 
        JOIN users u ON m.user_id = u.id 
        WHERE u.id = ?
    ");
    $stmt->execute([$user_id]);
    $member_data = $stmt->fetch();
} catch (\PDOException $e) {
    $error = "Error fetching profile data.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - GymPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }
        .profile-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 2rem;
        }
        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            margin: 0 auto 1rem auto;
        }
        .info-row {
            display: flex;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .info-label {
            width: 150px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .info-value {
            flex: 1;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">GymPro</div>
            <ul class="nav-links">
                <li><a href="dashboard.php" class="nav-item">Dashboard</a></li>
                <li><a href="profile.php" class="nav-item active">My Profile</a></li>
                <li><a href="payments.php" class="nav-item">My Payments</a></li>
                <li style="margin-top: auto;"><a href="../logout.php" class="nav-item text-danger">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <h1>My Profile</h1>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php elseif ($member_data): ?>
                
                <div class="profile-grid">
                    <!-- Left Column: Avatar & Quick Info -->
                    <div class="profile-card">
                        <div class="profile-header">
                            <div class="profile-avatar">
                                <?= strtoupper(substr($member_data['name'], 0, 1)) ?>
                            </div>
                            <h2><?= htmlspecialchars($member_data['name']) ?></h2>
                            <span class="badge <?= $member_data['status'] === 'active' ? 'badge-active' : 'badge-inactive' ?>">
                                <?= htmlspecialchars(strtoupper($member_data['status'])) ?> MEMBER
                            </span>
                        </div>
                        <div class="info-row" style="flex-direction: column; align-items: center; text-align: center;">
                            <span class="text-muted">Membership Plan</span>
                            <strong style="font-size: 1.2rem; color: var(--primary-color); margin-top: 0.5rem;">
                                <?= htmlspecialchars($member_data['membership_type']) ?>
                            </strong>
                        </div>
                        <div class="info-row" style="flex-direction: column; align-items: center; text-align: center; margin-top: 1rem;">
                            <span class="text-muted">Expires On</span>
                            <strong style="margin-top: 0.5rem;">
                                <?= htmlspecialchars($member_data['membership_expiry']) ?>
                            </strong>
                        </div>
                    </div>

                    <!-- Right Column: Detailed Info -->
                    <div class="profile-card">
                        <h3 style="margin-bottom: 1.5rem; color: var(--primary-color);">Personal Information</h3>
                        
                        <div class="info-row">
                            <div class="info-label">Full Name</div>
                            <div class="info-value"><?= htmlspecialchars($member_data['name']) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Email Address</div>
                            <div class="info-value"><?= htmlspecialchars($member_data['email']) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Phone Number</div>
                            <div class="info-value"><?= htmlspecialchars($member_data['phone'] ?: 'Not provided') ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Address</div>
                            <div class="info-value"><?= nl2br(htmlspecialchars($member_data['address'] ?: 'Not provided')) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Joining Date</div>
                            <div class="info-value"><?= htmlspecialchars($member_data['joining_date']) ?></div>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <div class="alert alert-error">Profile data not found.</div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
