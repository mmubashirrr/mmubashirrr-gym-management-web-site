<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch dashboard statistics
$stats = [
    'total_members' => 0,
    'active_members' => 0,
    'total_revenue' => 0,
    'recent_payments' => []
];

try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM members");
    $stats['total_members'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'active'");
    $stats['active_members'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT SUM(amount) FROM payments");
    $stats['total_revenue'] = $stmt->fetchColumn() ?: 0;

    $stmt = $pdo->query("
        SELECT p.*, u.name as member_name 
        FROM payments p 
        JOIN members m ON p.member_id = m.id 
        JOIN users u ON m.user_id = u.id 
        ORDER BY p.payment_date DESC LIMIT 5
    ");
    $stats['recent_payments'] = $stmt->fetchAll();

} catch (PDOException $e) {
    $error = "Error fetching statistics: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GymPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V5Z"></path><path d="M16 21v-2a4 4 0 0 0-4-4h-0.5"></path><path d="M8 21v-2a4 4 0 0 1 4-4h0.5"></path><circle cx="12" cy="7" r="3"></circle></svg>
                GymPro
            </div>
            <ul class="nav-links">
                <li><a href="dashboard.php" class="nav-item active">Dashboard</a></li>
                <li><a href="members.php" class="nav-item">Members</a></li>
                <li><a href="payments.php" class="nav-item">Payments</a></li>
                <li style="margin-top: auto;"><a href="../logout.php" class="nav-item text-danger">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <h1>Dashboard</h1>
                <div class="user-profile">
                    Welcome, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card-grid">
                <div class="card">
                    <h3 class="text-muted">Total Members</h3>
                    <div class="stat-value"><?= number_format($stats['total_members']) ?></div>
                </div>
                <div class="card">
                    <h3 class="text-muted">Active Members</h3>
                    <div class="stat-value" style="color: var(--success);"><?= number_format($stats['active_members']) ?></div>
                </div>
                <div class="card">
                    <h3 class="text-muted">Total Revenue</h3>
                    <div class="stat-value" style="color: var(--warning);">$<?= number_format($stats['total_revenue'], 2) ?></div>
                </div>
            </div>

            <div class="card">
                <h2>Recent Payments</h2>
                <?php if (empty($stats['recent_payments'])): ?>
                    <p class="text-muted">No recent payments found.</p>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Member Name</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats['recent_payments'] as $payment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($payment['payment_date']) ?></td>
                                        <td><?= htmlspecialchars($payment['member_name']) ?></td>
                                        <td>$<?= number_format($payment['amount'], 2) ?></td>
                                        <td><span class="badge badge-active"><?= htmlspecialchars($payment['payment_method']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
