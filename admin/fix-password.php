<?php
// admin/fix-password.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';

try {
    $database = new Database();
    $db = $database->connect();

    // Generate a fresh, complete, untruncated BCRYPT hash
    $full_hash = password_hash('SecretPassword789', PASSWORD_BCRYPT);

    // Update the database record directly through PHP execution
    $query = "UPDATE users SET password = :password WHERE username = 'coder'";
    $stmt = $db->prepare($query);
    $stmt->execute([':password' => $full_hash]);

    echo "<div style='font-family: sans-serif; text-align: center; padding: 3rem;'>";
    echo "<h2 style='color: #16a34a;'>✅ Database Password Hash Repaired!</h2>";
    echo "<p>The database now holds the complete, full-length password hash string.</p>";
    echo "<p><a href='password.php' style='color: #2563eb; font-weight: bold;'>Go back to Change Password Form</a></p>";
    echo "</div>";

} catch (PDOException $e) {
    die("Database update failed: " . $e->getMessage());
}