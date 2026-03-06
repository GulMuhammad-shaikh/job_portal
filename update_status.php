<?php
require 'includes/auth_check.php';
require 'includes/db.php';
checkAuth('company');

if (isset($_GET['id']) && isset($_GET['st'])) {
    $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
    $stmt->execute([$_GET['st'], $_GET['id']]);
}
header("Location: view_applicants.php");