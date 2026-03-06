<?php
require '../includes/auth_check.php';
require '../includes/db.php';
checkAuth('admin');

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: dashboard.php");