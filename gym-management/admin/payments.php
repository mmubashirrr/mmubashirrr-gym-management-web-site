<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle Add Payment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_id = (int)$_POST['member_id'];
    $amount = (float)$_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];
    $remarks = trim($_POST['remarks']);

    if (empty($member_id) || empty($amount)) {
        $error = "Member and amount are required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO payments (member_id, amount, payment_date, payment_method, remarks) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$member_id, $amount, $payment_date, $payment_method, $remarks]);
            $success = "Payment recorded successfully.";
        } catch (PDOException $e) {
            $error = "Error recording payment: " . $e->getMessage();
        }
    }
}

// Fetch all members for the dropdown
$members = [];
try {
    $stmt = $pdo->query("SELECT m.id, u.name FROM members m JOIN users u ON m.user_id = u.id ORDER BY u.name");
    $members = $stmt->fetchAll();
} catch (PDOException $e) {}

// Fetch payment history
$payments = [];
try {
    $stmt = $pdo->query("
        SELECT p.*, u.name as member_name 
        FROM payments p 
        JOIN members m ON p.member_id = m.id 
        JOIN users u ON m.user_id = u.id 
        ORDER BY p.payment_date DESC
    ");
    $payments = $stmt->fetchAll();
} catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments - GymPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .full-width { grid-column: 1 / -1; }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">GymPro</div>
            <ul class="nav-links">
                <li><a href="dashboard.php" class="nav-item">Dashboard</a></li>
                <li><a href="members.php" class="nav-item">Members</a></li>
                <li><a href="payments.php" class="nav-item active">Payments</a></li>
                <li style="margin-top: auto;"><a href="../logout.php" class="nav-item text-danger">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <h1>Payments</h1>
            </div>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card" style="margin-bottom: 2rem;">
                <h2>Record New Payment</h2>
                <form method="POST" action="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Select Member *</label>
                            <select name="member_id" required>
                                <option value="">-- Select Member --</option>
                                <?php foreach ($members as $m): ?>
                                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount ($) *</label>
                            <input type="number" step="0.01" name="amount" required>
                        </div>
                        <div class="form-group">
                            <label>Payment Date *</label>
                            <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Payment Method</label>
                            <select name="payment_method">
                                <option value="Cash">Cash</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Remarks</label>
                            <input type="text" name="remarks">
                        </div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <button type="submit" class="btn btn-primary">Record Payment</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <h2>Payment History</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Member Name</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($payments)): ?>
                                <tr><td colspan="5" class="text-muted">No payments recorded yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($payments as $payment): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($payment['payment_date']) ?></td>
                                        <td><strong><?= htmlspecialchars($payment['member_name']) ?></strong></td>
                                        <td style="color: var(--success); font-weight: bold;">$<?= number_format($payment['amount'], 2) ?></td>
                                        <td><span class="badge badge-active"><?= htmlspecialchars($payment['payment_method']) ?></span></td>
                                        <td><?= htmlspecialchars($payment['remarks']) ?></td>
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
