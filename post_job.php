<?php
require 'includes/auth_check.php';
require 'includes/db.php';
checkAuth('company');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO jobs (company_id, title, description, location, salary) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['title'], $_POST['desc'], $_POST['loc'], $_POST['sal']]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body>
<div class="container mt-5">
    <h2>Post a New Opening</h2>
    <form method="POST" class="card p-4">
        <input type="text" name="title" class="form-control mb-2" placeholder="Job Title" required>
        <textarea name="desc" class="form-control mb-2" placeholder="Job Description"></textarea>
        <input type="text" name="loc" class="form-control mb-2" placeholder="Location (e.g. Remote, NY)">
        <input type="text" name="sal" class="form-control mb-3" placeholder="Salary Range">
        <button class="btn btn-success">Publish Job</button>
    </form>
</div>
</body>
</html>