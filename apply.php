<?php
session_start();
require 'includes/db.php';

// 1. Enable Error Reporting (To see why it goes empty)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Check Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidate') {
    die("Error: You must be logged in as a Candidate to apply.");
}

$job_id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['job_id']) ? $_POST['job_id'] : null);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['resume'])) {
    try {
        $user_id = $_SESSION['user_id'];
        $job_id = $_POST['job_id'];

        // 3. FOLDER CHECK: Create 'uploads' folder if it doesn't exist
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        // 4. FILE LOGIC
        $file_name = time() . "_" . basename($_FILES["resume"]["name"]);
        $target_file = $target_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validate File Type
        if($file_type != "pdf") {
            die("Error: Only PDF files are allowed.");
        }

        // 5. ATTEMPT UPLOAD
        if (move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file)) {
            
            // 6. DATABASE INSERT
            $stmt = $pdo->prepare("INSERT INTO applications (job_id, user_id, resume_path, status) VALUES (?, ?, ?, 'pending')");
            
            if ($stmt->execute([$job_id, $user_id, $target_file])) {
                echo "<script>alert('Application Submitted Successfully!'); window.location='dashboard.php';</script>";
                exit();
            } else {
                echo "Database Error: Could not save the application.";
            }
        } else {
            echo "Upload Error: Could not move the file to the uploads folder. Check folder permissions.";
        }

    } catch (Exception $e) {
        // This will catch and print the exact error instead of showing a white screen
        echo "System Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Submit CV</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card p-4 mx-auto shadow" style="max-width: 500px;">
            <h4 class="mb-3">Apply for Job #<?php echo htmlspecialchars($job_id); ?></h4>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="job_id" value="<?php echo htmlspecialchars($job_id); ?>">
                
                <div class="mb-3">
                    <label class="form-label">Upload CV (PDF format only)</label>
                    <input type="file" name="resume" class="form-control" required>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>