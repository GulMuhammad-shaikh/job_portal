<?php
session_start();

// 1. Security Check: Redirect to login if not an admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../includes/db.php';

// 2. Handle Action: Delete Job
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
    if ($stmt->execute([$id])) {
        header("Location: manage_jobs.php?msg=deleted");
        exit();
    }
}

// 3. Handle Action: Toggle Status (Active/Closed)
if (isset($_GET['toggle_id']) && isset($_GET['current_status'])) {
    $id = $_GET['toggle_id'];
    $new_status = ($_GET['current_status'] == 'active') ? 'closed' : 'active';
    
    $stmt = $pdo->prepare("UPDATE jobs SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $id]);
    header("Location: manage_jobs.php?msg=updated");
    exit();
}

// 4. Fetch all jobs with Company Names
$query = "SELECT jobs.*, users.fullname as company_name 
          FROM jobs 
          JOIN users ON jobs.company_id = users.id 
          ORDER BY jobs.created_at DESC";
$stmt = $pdo->query($query);
$jobs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Jobs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .badge-active { background-color: #28a745; }
        .badge-closed { background-color: #dc3545; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger px-4 mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
        <div class="d-flex">
            <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
            <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Job Postings</h5>
            <?php if(isset($_GET['msg'])): ?>
                <span class="badge bg-success">Action Successful</span>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Posted Date</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($jobs) > 0): ?>
                            <?php foreach($jobs as $job): ?>
                            <tr>
                                <td>#<?= $job['id'] ?></td>
                                <td><strong><?= htmlspecialchars($job['title']) ?></strong></td>
                                <td><?= htmlspecialchars($job['company_name']) ?></td>
                                <td><?= htmlspecialchars($job['location']) ?></td>
                                <td><?= date('M d, Y', strtotime($job['created_at'])) ?></td>
                                <td>
                                    <span class="badge <?= ($job['status'] == 'active') ? 'badge-active' : 'badge-closed' ?>">
                                        <?= ucfirst($job['status']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="?toggle_id=<?= $job['id'] ?>&current_status=<?= $job['status'] ?>" 
                                       class="btn btn-sm btn-outline-secondary me-1">
                                        <?= ($job['status'] == 'active') ? 'Deactivate' : 'Activate' ?>
                                    </a>
                                    
                                    <a href="?delete_id=<?= $job['id'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this job posting permanently?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No jobs found in the database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>