<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }
require '../includes/db.php';

$app_id = $_GET['id'] ?? null;
if (!$app_id) { header("Location: view_applicants.php"); exit(); }

// Fetch current application details
$stmt = $pdo->prepare("SELECT a.*, u.fullname, j.title FROM applications a 
                       JOIN users u ON a.user_id = u.id 
                       JOIN jobs j ON a.job_id = j.id 
                       WHERE a.id = ?");
$stmt->execute([$app_id]);
$app = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $loc  = $_POST['location'];

    $update = $pdo->prepare("UPDATE applications SET interview_date = ?, interview_time = ?, interview_location = ?, status = 'shortlisted' WHERE id = ?");
    if ($update->execute([$date, $time, $loc, $app_id])) {
        $msg = "<div class='alert alert-success'>Interview Scheduled & Candidate Shortlisted!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="bg-light p-5">
    <div class="container card shadow-sm p-4" style="max-width: 600px;">
        <h3 class="text-danger">Schedule Interview</h3>
        <p class="text-muted">Candidate: <strong><?= $app['fullname'] ?></strong> for <strong><?= $app['title'] ?></strong></p>
        
        <?= $msg ?? '' ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Interview Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Interview Time</label>
                <input type="time" name="time" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Location / Meeting Link</label>
                <textarea name="location" class="form-control" placeholder="Office Address or Zoom/Google Meet Link" required></textarea>
            </div>
            <button class="btn btn-danger w-100">Send Interview Invitation</button>
            <a href="view_applicants.php" class="btn btn-link w-100 mt-2 text-dark">Back to Applicants</a>
        </form>
    </div>
</body>
</html>