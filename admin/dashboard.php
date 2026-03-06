<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../includes/db.php';

// 1. Fetch Key Statistics
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_jobs = $pdo->query("SELECT COUNT(*) FROM jobs")->fetchColumn();
$total_apps = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
// New: Count upcoming interviews
$upcoming_interviews = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'shortlisted' AND interview_date >= CURDATE()")->fetchColumn();

// 2. Fetch 5 Recent Applicants (With Interview Status)
$recent_sql = "SELECT a.id, u.fullname, j.title, a.status, a.interview_date 
               FROM applications a
               JOIN users u ON a.user_id = u.id
               JOIN jobs j ON a.job_id = j.id
               ORDER BY a.applied_at DESC LIMIT 5";
$recent_apps = $pdo->query($recent_sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Admin Command Center</title>
    <style>
        .card-stat { border: none; border-radius: 12px; transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .status-dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">JOB PORTAL ADMIN</a>
        <div class="text-white small">Welcome, Admin</div>
    </div>
</nav>

<div class="container">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-stat bg-white p-3 border-start border-primary border-4">
                <div class="text-muted small fw-bold text-uppercase">Total Users</div>
                <h2 class="fw-bold mb-0"><?= $total_users ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-white p-3 border-start border-success border-4">
                <div class="text-muted small fw-bold text-uppercase">Active Jobs</div>
                <h2 class="fw-bold mb-0"><?= $total_jobs ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-white p-3 border-start border-info border-4">
                <div class="text-muted small fw-bold text-uppercase">Applications</div>
                <h2 class="fw-bold mb-0"><?= $total_apps ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat bg-white p-3 border-start border-warning border-4">
                <div class="text-muted small fw-bold text-uppercase">Upcoming Interviews</div>
                <h2 class="fw-bold mb-0 text-warning"><?= $upcoming_interviews ?></h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Latest Applicants</h5>
                    <a href="view_applicants.php" class="btn btn-sm btn-outline-danger">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Candidate</th>
                                <th>Job</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_apps as $app): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($app['fullname']) ?></strong></td>
                                <td><small class="text-muted"><?= htmlspecialchars($app['title']) ?></small></td>
                                <td>
                                    <?php if($app['status'] == 'shortlisted'): ?>
                                        <span class="badge bg-warning text-dark">Shortlisted</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="schedule_interview.php?id=<?= $app['id'] ?>" class="btn btn-sm btn-light border">
                                        <?= ($app['status'] == 'shortlisted') ? 'Edit Date' : 'Schedule' ?>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-dark text-white mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Quick Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="add_job.php" class="btn btn-danger text-start px-3">
                            <i class="bi bi-plus-circle"></i> + Post a New Job
                        </a>
                        <a href="manage_jobs.php" class="btn btn-outline-light text-start px-3">
                            📂 Manage Job Listings
                        </a>
                        <a href="view_applicants.php" class="btn btn-outline-light text-start px-3">
                            👥 Review Applications
                        </a>
                        <hr class="my-2">
                        <a href="../logout.php" class="btn btn-link text-white-50 text-start text-decoration-none p-0 ps-3">Logout System</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>