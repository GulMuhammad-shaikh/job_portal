<?php
require '../includes/db.php';

// Create the hash for 'admin123'
$hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);

try {
    // Clear old admins and insert the clean one
    $pdo->exec("TRUNCATE TABLE admins");
    $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES ('admin', ?)");
    $stmt->execute([$hashedPassword]);
    
    echo "<h3>Success!</h3>";
    echo "User: <b>admin</b><br>";
    echo "Pass: <b>admin123</b><br><br>";
    echo "Now delete this file (reset.php) and try <a href='login.php'>logging in</a>.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>