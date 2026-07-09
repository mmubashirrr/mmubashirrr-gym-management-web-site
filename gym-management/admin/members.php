<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_member_id'])) {
    $member_id = (int)$_POST['delete_member_id'];
    try {
        // Find user_id first to delete from users table (cascades to members)
        $stmt = $pdo->prepare("SELECT user_id FROM members WHERE id = ?");
        $stmt->execute([$member_id]);
        $user_id = $stmt->fetchColumn();

        if ($user_id) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = "Member deleted successfully.";
        }
    } catch (PDOException $e) {
        $error = "Error deleting member: " . $e->getMessage();
    }
}

// Fetch all members
$members = [];
try {
    $stmt = $pdo->query("
        SELECT m.id, u.name, u.email, m.phone, m.membership_type, m.status, m.membership_expiry 
        FROM members m 
        JOIN users u ON m.user_id = u.id 
        ORDER BY m.id DESC
    ");
    $members = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching members: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Members - GymPro</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .actions-flex { display: flex; gap: 0.5rem; }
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
                <h1>Manage Members</h1>
                <a href="add_member.php" class="btn btn-primary">+ Add New Member</a>
            </div>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Plan</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($members)): ?>
                                <tr><td colspan="6" class="text-muted">No members found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($members as $member): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($member['name']) ?></strong></td>
                                        <td><?= htmlspecialchars($member['email']) ?></td>
                                        <td><?= htmlspecialchars($member['phone']) ?></td>
                                        <td><?= htmlspecialchars($member['membership_type']) ?></td>
                                        <td>
                                            <span class="badge <?= $member['status'] === 'active' ? 'badge-active' : 'badge-inactive' ?>">
                                                <?= htmlspecialchars($member['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="actions-flex">
                                                <a href="edit_member.php?id=<?= $member['id'] ?>" class="btn" style="padding: 0.5rem 1rem; border: 1px solid var(--border-color);">Edit</a>
                                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this member? This cannot be undone.');" style="display: inline;">
                                                    <input type="hidden" name="delete_member_id" value="<?= $member['id'] ?>">
                                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">Delete</button>
                                                </form>
                                            </div>
                                        </td>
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
