<?php
require 'includes/auth_check.php';
require 'includes/db.php';
checkAuth('company');

$stmt = $pdo->prepare("SELECT a.id, u.fullname, j.title, a.resume_path, a.status 
                       FROM applications a 
                       JOIN jobs j ON a.job_id = j.id 
                       JOIN users u ON a.user_id = u.id 
                       WHERE j.company_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$apps = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="container mt-5">
    <h3>Incoming Applications</h3>
    <table class="table">
        <thead><tr><th>Candidate</th><th>Job</th><th>Resume</th><th>Status</th><th>Action</th></tr></thead>
        <?php foreach($apps as $a): ?>
        <tr>
            <td><?= $a['fullname'] ?></td>
            <td><?= $a['title'] ?></td>
            <td><a href="<?= $a['resume_path'] ?>" target="_blank">View CV</a></td>
            <td><span class="badge bg-secondary"><?= $a['status'] ?></span></td>
            <td>
                <a href="update_status.php?id=<?= $a['id'] ?>&st=shortlisted" class="btn btn-sm btn-success">Hire</a>
                <a href="update_status.php?id=<?= $a['id'] ?>&st=rejected" class="btn btn-sm btn-danger">Reject</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>