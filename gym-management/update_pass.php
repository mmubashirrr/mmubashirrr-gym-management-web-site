<?php
require 'config/database.php';
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$pdo->exec("UPDATE users SET password = '$hash' WHERE email = 'admin@gym.com'");
echo "Database updated!";
