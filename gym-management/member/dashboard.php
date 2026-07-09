<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$member_data = [];
$recent_payments = [];

try {
    // Fetch member details
    $stmt = $pdo->prepare("
        SELECT m.*, u.name, u.email 
        FROM members m 
        JOIN users u ON m.user_id = u.id 
        WHERE u.id = ?
    ");
    $stmt->execute([$user_id]);
    $member_data = $stmt->fetch();

    if ($member_data) {
        // Fetch personal recent payments
        $stmt = $pdo->prepare("
            SELECT * FROM payments 
            WHERE member_id = ? 
            ORDER BY payment_date DESC LIMIT 5
        ");
        $stmt->execute([$member_data['id']]);
        $recent_payments = $stmt->fetchAll();
    } else {
        $error = "Member profile not found. Please contact admin.";
    }

} catch (\PDOException $e) {
    $error = "Error fetching dashboard data.";
}

// Calculate days remaining
$days_remaining = 0;
$expiry_status = 'active';
if ($member_data && !empty($member_data['membership_expiry'])) {
    $expiry_date = new DateTime($member_data['membership_expiry']);
    $today = new DateTime();
    
    if ($expiry_date < $today) {
        $days_remaining = 0;
        $expiry_status = 'expired';
    } else {
        $interval = $today->diff($expiry_date);
        $days_remaining = $interval->days;
        if ($days_remaining <= 7) {
            $expiry_status = 'expiring_soon';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - GymPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">GymPro</div>
            <ul class="nav-links">
                <li><a href="dashboard.php" class="nav-item active">Dashboard</a></li>
                <li><a href="profile.php" class="nav-item">My Profile</a></li>
                <li><a href="payments.php" class="nav-item">My Payments</a></li>
                <li style="margin-top: auto;"><a href="../logout.php" class="nav-item text-danger">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <h1>My Dashboard</h1>
                <div class="user-profile">
                    Welcome, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php elseif ($member_data): ?>
                
                <?php if ($expiry_status === 'expired'): ?>
                    <div class="alert alert-error">Your membership has expired! Please renew immediately to continue using gym facilities.</div>
                <?php elseif ($expiry_status === 'expiring_soon'): ?>
                    <div class="alert" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning); border: 1px solid rgba(245, 158, 11, 0.2);">
                        Warning: Your membership expires in <?= $days_remaining ?> days.
                    </div>
                <?php endif; ?>

                <div class="card-grid">
                    <div class="card">
                        <h3 class="text-muted">Membership Status</h3>
                        <div class="stat-value">
                            <span class="badge <?= $member_data['status'] === 'active' ? 'badge-active' : 'badge-inactive' ?>" style="font-size: 1rem; padding: 0.5rem 1rem;">
                                <?= htmlspecialchars(strtoupper($member_data['status'])) ?>
                            </span>
                        </div>
                    </div>
                    <div class="card">
                        <h3 class="text-muted">Days Remaining</h3>
                        <div class="stat-value" style="color: <?= $expiry_status === 'active' ? 'var(--success)' : 'var(--danger)' ?>;">
                            <?= $days_remaining ?> <span style="font-size: 1rem; font-weight: normal;">days</span>
                        </div>
                    </div>
                    <div class="card">
                        <h3 class="text-muted">Current Plan</h3>
                        <div class="stat-value" style="color: var(--primary-color);">
                            <?= htmlspecialchars($member_data['membership_type']) ?>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>Recent Payments</h2>
                    <?php if (empty($recent_payments)): ?>
                        <p class="text-muted">No recent payments found.</p>
                    <?php else: ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_payments as $payment): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($payment['payment_date']) ?></td>
                                            <td>$<?= number_format($payment['amount'], 2) ?></td>
                                            <td><span class="badge badge-active"><?= htmlspecialchars($payment['payment_method']) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

            <?php endif; ?>
        </main>
    </div>
</body>
</html>
