<?php
require '../includes/admin_auth.php';
require '../includes/db.php';

// --- DEBUG SECTION: Delete these 3 lines after it works ---
$testQuery = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'company'")->fetchColumn();
echo "";
// ---------------------------------------------------------

// 1. Fetch Companies with error handling
try {
    $stmt = $pdo->query("SELECT id, fullname FROM users WHERE role = 'company' ORDER BY fullname ASC");
    $companies = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

$message = "";

// 2. Process Form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $c_id  = $_POST['company_id'];
    $title = trim($_POST['title']);
    $desc  = trim($_POST['desc']);
    $loc   = trim($_POST['loc']);
    $sal   = trim($_POST['sal']);

    if (empty($c_id)) {
        $message = "<div class='alert alert-warning'>Error: You must select a company from the list.</div>";
    } else {
        $insert = $pdo->prepare("INSERT INTO jobs (company_id, title, description, location, salary, status) VALUES (?, ?, ?, ?, ?, 'active')");
        if ($insert->execute([$c_id, $title, $desc, $loc, $sal])) {
            $message = "<div class='alert alert-success'>Success! Job posted for Company ID: $c_id</div>";
        } else {
            $message = "<div class='alert alert-danger'>Failed to save to database.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Admin - Assign Job</title>
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow border-0 p-4">
        <h3 class="text-danger mb-4">Post Job for Company</h3>
        
        <?php echo $message; ?>

        <form method="POST" action="add_job.php">
            <div class="mb-4 p-3 bg-white border rounded">
                <label class="form-label fw-bold">1. Select the Employer</label>
                <select name="company_id" class="form-select form-select-lg" required>
                    <option value="">-- Click to select a company --</option>
                    
                    <?php if ($companies): ?>
                        <?php foreach($companies as $row): ?>
                            <option value="<?php echo $row['id']; ?>">
                                <?php echo htmlspecialchars($row['fullname']); ?> (User ID: <?php echo $row['id']; ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="" disabled>❌ No 'company' users found in database</option>
                    <?php endif; ?>
                </select>
                <div class="form-text mt-2 text-primary">
                    Don't see a company? Make sure the user role is set to 'company' in the users table.
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">2. Job Details</label>
                <input type="text" name="title" class="form-control mb-2" placeholder="Job Title" required>
                <input type="text" name="loc" class="form-control mb-2" placeholder="Location">
                <input type="text" name="sal" class="form-control mb-2" placeholder="Salary Range">
                <textarea name="desc" class="form-control" placeholder="Job Description" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-danger w-100 py-2 fw-bold">POST THIS JOB</button>
            <a href="dashboard.php" class="btn btn-link w-100 mt-2 text-decoration-none text-muted">Cancel and Go Back</a>
        </form>
    </div>
</div>
</body>
</html>