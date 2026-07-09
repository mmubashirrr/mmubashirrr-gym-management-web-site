<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $joining_date = $_POST['joining_date'];
    $membership_type = $_POST['membership_type'];
    $membership_expiry = $_POST['membership_expiry'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Name, email, and password are required.";
    } else {
        try {
            $pdo->beginTransaction();

            // Insert user
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'member')");
            $stmt->execute([$name, $email, $hashed_password]);
            $user_id = $pdo->lastInsertId();

            // Insert member profile
            $stmt = $pdo->prepare("INSERT INTO members (user_id, phone, address, joining_date, membership_type, membership_expiry, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
            $stmt->execute([$user_id, $phone, $address, $joining_date, $membership_type, $membership_expiry]);

            $pdo->commit();
            header("Location: members.php");
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            if ($e->getCode() == 23000) { // Integrity constraint violation (e.g., duplicate email)
                $error = "Email address already exists.";
            } else {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Member - GymPro</title>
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
                <h1>Add New Member</h1>
                <a href="members.php" class="btn" style="border: 1px solid var(--border-color);">Back to Members</a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card">
                <form method="POST" action="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label>Password *</label>
                            <input type="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone">
                        </div>
                        <div class="form-group full-width">
                            <label>Address</label>
                            <textarea name="address" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Joining Date</label>
                            <input type="date" name="joining_date" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="form-group">
                            <label>Membership Type</label>
                            <select name="membership_type">
                                <option value="Basic">Basic Plan</option>
                                <option value="Pro">Pro Plan</option>
                                <option value="Elite">Elite Plan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Expiry Date</label>
                            <input type="date" name="membership_expiry" value="<?= date('Y-m-d', strtotime('+1 month')) ?>">
                        </div>
                    </div>
                    <div style="margin-top: 1rem;">
                        <button type="submit" class="btn btn-primary">Save Member</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
