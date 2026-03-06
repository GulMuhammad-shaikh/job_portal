<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require '../includes/db.php';

// Enhanced Query to fetch interview details along with candidate and job info
$sql = "SELECT 
            a.id AS app_id, 
            u.fullname, 
            u.profile_photo, 
            j.title AS job_title, 
            a.resume_path, 
            a.status,
            a.interview_date,
            a.interview_time,
            a.interview_location,
            a.applied_at 
        FROM applications a
        INNER JOIN users u ON a.user_id = u.id
        INNER JOIN jobs j ON a.job_id = j.id
        ORDER BY a.applied_at DESC";

$stmt = $pdo->query($sql);
$applicants = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Admin - Manage Applicants</title>
    <style>
        .interview-box {
            font-size: 0.8rem;
            line-height: 1.2;
            border-left: 3px solid #ffc107;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">Admin Panel</a>
        <a href="dashboard.php" class="btn btn-sm btn-outline-light">Back to Stats</a>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h4 class="mb-0 text-dark">Candidate Applications & Interviews</h4>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Candidate</th>
                        <th>Job Title</th>
                        <th>Status & Interview Info</th>
                        <th>CV</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($applicants) > 0): ?>
                        <?php foreach($applicants as $row): ?>
                        <tr>
                            <td style="min-width: 200px;">
                                <div class="d-flex align-items-center">
                                    <img src="../uploads/photos/<?= htmlspecialchars($row['profile_photo'] ?? 'default_user.png') ?>" 
                                         style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; margin-right: 12px; border: 1px solid #ddd;">
                                    <div>
                                        <div class="fw-bold"><?= htmlspecialchars($row['fullname']) ?></div>
                                        <small class="text-muted">Applied: <?= date('M d', strtotime($row['applied_at'])) ?></small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border"><?= htmlspecialchars($row['job_title']) ?></span>
                            </td>

                            <td>
                                <?php if($row['status'] == 'shortlisted' && $row['interview_date']): ?>
                                    <div class="interview-box bg-light p-2 rounded">
                                        <span class="badge bg-warning text-dark mb-1">Interview Set</span><br>
                                        <small><strong>Date:</strong> <?= date('M d, Y', strtotime($row['interview_date'])) ?></small><br>
                                        <small><strong>Time:</strong> <?= date('h:i A', strtotime($row['interview_time'])) ?></small>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= ucfirst($row['status']) ?></span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="../<?= htmlspecialchars($row['resume_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    View PDF
                                </a>
                            </td>

                            <td>
                                <div class="btn-group">
                                    <a href="schedule_interview.php?id=<?= $row['app_id'] ?>" class="btn btn-sm btn-warning">
                                        📅 Schedule
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger" onclick="alert('Feature coming soon')">Reject</button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5">No applications found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>