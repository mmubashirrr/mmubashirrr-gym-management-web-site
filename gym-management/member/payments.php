<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$payments = [];

try {
    // First get the member_id for this user
    $stmt = $pdo->prepare("SELECT id FROM members WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $member_id = $stmt->fetchColumn();

    if ($member_id) {
        // Fetch all payments for this member
        $stmt = $pdo->prepare("
            SELECT * FROM payments 
            WHERE member_id = ? 
            ORDER BY payment_date DESC
        ");
        $stmt->execute([$member_id]);
        $payments = $stmt->fetchAll();
    }
} catch (\PDOException $e) {
    $error = "Error fetching payments.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Payments - GymPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">GymPro</div>
            <ul class="nav-links">
                <li><a href="dashboard.php" class="nav-item">Dashboard</a></li>
                <li><a href="profile.php" class="nav-item">My Profile</a></li>
                <li><a href="payments.php" class="nav-item active">My Payments</a></li>
                <li style="margin-top: auto;"><a href="../logout.php" class="nav-item text-danger">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <h1>My Payments</h1>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card">
                <h2>Payment History</h2>
                <p class="text-muted" style="margin-bottom: 1.5rem;">View all your past transactions and payment records.</p>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Payment Date</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($payments)): ?>
                                <tr>
                                    <td colspan="4" class="text-muted text-center" style="text-align: center; padding: 2rem;">
                                        No payments recorded yet.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($payment['payment_date']) ?></strong></td>
                                        <td style="color: var(--success); font-weight: bold;">
                                            $<?= number_format($payment['amount'], 2) ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-active"><?= htmlspecialchars($payment['payment_method']) ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($payment['remarks'] ?: '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
