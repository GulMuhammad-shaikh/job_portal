<?php
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    $photo_name = "default_user.png"; // Default if no photo uploaded

    // Handle Photo Upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/photos/";
        $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir . $photo_name);
    }

    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, role, profile_photo) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$fullname, $email, $password, $role, $photo_name])) {
        header("Location: login.php?msg=registered");
    }
}
?>

<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head>
<body class="bg-light p-5">
    <div class="container card shadow-sm p-4" style="max-width: 500px;">
        <h3>Candidate Registration</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="fullname" class="form-control mb-2" placeholder="Full Name" required>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <select name="role" class="form-select mb-2">
                <option value="candidate">Job Seeker</option>
                <option value="company">Employer</option>
            </select>
            <label class="form-label small">Upload Profile Photo</label>
            <input type="file" name="photo" class="form-control mb-3" accept="image/*">
            <button class="btn btn-primary w-100">Register</button>
        </form>
    </div>
</body>
</html>