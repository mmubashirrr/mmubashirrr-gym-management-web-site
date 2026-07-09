<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: members.php");
    exit;
}

$member_id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $membership_type = $_POST['membership_type'];
    $membership_expiry = $_POST['membership_expiry'];
    $status = $_POST['status'];

    if (empty($name) || empty($email)) {
        $error = "Name and email are required.";
    } else {
        try {
            $pdo->beginTransaction();

            // Update user
            $stmt = $pdo->prepare("SELECT user_id FROM members WHERE id = ?");
            $stmt->execute([$member_id]);
            $user_id = $stmt->fetchColumn();

            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $user_id]);

            // Update member
            $stmt = $pdo->prepare("UPDATE members SET phone = ?, address = ?, membership_type = ?, membership_expiry = ?, status = ? WHERE id = ?");
            $stmt->execute([$phone, $address, $membership_type, $membership_expiry, $status, $member_id]);

            $pdo->commit();
            $success = "Member details updated successfully.";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// Fetch member data
try {
    $stmt = $pdo->prepare("
        SELECT m.*, u.name, u.email 
        FROM members m 
        JOIN users u ON m.user_id = u.id 
        WHERE m.id = ?
    ");
    $stmt->execute([$member_id]);
    $member = $stmt->fetch();
    
    if (!$member) {
        header("Location: members.php");
        exit;
    }
} catch (PDOException $e) {
    die("Error fetching member.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member - GymPro</title>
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
                <li><a href="members.php" class="nav-item active">Members</a></li>
                <li><a href="payments.php" class="nav-item">Payments</a></li>
                <li style="margin-top: auto;"><a href="../logout.php" class="nav-item text-danger">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <h1>Edit Member</h1>
                <a href="members.php" class="btn" style="border: 1px solid var(--border-color);">Back to Members</a>
            </div>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card">
                <form method="POST" action="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($member['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($member['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="active" <?= $member['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $member['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Address</label>
                            <textarea name="address" rows="3"><?= htmlspecialchars($member['address'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Membership Type</label>
                            <select name="membership_type">
                                <option value="Basic" <?= $member['membership_type'] === 'Basic' ? 'selected' : '' ?>>Basic Plan</option>
                                <option value="Pro" <?= $member['membership_type'] === 'Pro' ? 'selected' : '' ?>>Pro Plan</option>
                                <option value="Elite" <?= $member['membership_type'] === 'Elite' ? 'selected' : '' ?>>Elite Plan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Expiry Date</label>
                            <input type="date" name="membership_expiry" value="<?= htmlspecialchars($member['membership_expiry']) ?>">
                        </div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <button type="submit" class="btn btn-primary">Update Member</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
