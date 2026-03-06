<?php
session_start();
require 'includes/db.php';
$stmt = $pdo->query("SELECT jobs.*, users.fullname as company_name FROM jobs JOIN users ON jobs.company_id = users.id WHERE status = 'active' ORDER BY created_at DESC");
$jobs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">JobPortal</a>
        <div class="navbar-nav ms-auto">
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] == 'company'): ?>
                    <a class="nav-link" href="post_job.php">Post a Job</a>
                    <a class="nav-link" href="view_applicants.php">View Applicants</a>
                <?php else: ?>
                    <a class="nav-link" href="dashboard.php">My Applications</a>
                <?php endif; ?>
                <a class="nav-link btn btn-danger btn-sm text-white ms-2" href="logout.php">Logout (<?= $_SESSION['name'] ?>)</a>
            <?php else: ?>
                <a class="nav-link" href="login.php">Login</a>
                <a class="nav-link" href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Available Jobs</h2>
    <div class="row">
        <?php foreach($jobs as $job): ?>
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?= $job['title'] ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?= $job['company_name'] ?> | <?= $job['location'] ?></h6>
                    <p><?= $job['salary'] ?></p>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'candidate'): ?>
                        <a href="apply.php?id=<?= $job['id'] ?>" class="btn btn-primary btn-sm">Apply Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>