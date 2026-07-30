<?php
session_start();
require_once '../config/database.php';

$database = new Database();
$db = $database->connect();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!empty($current_password) && !empty($new_password) && !empty($confirm_password)) {
        if ($new_password !== $confirm_password) {
            $error = "New password and confirmation do not match.";
        } else {
            // Hash the new password securely (full 60-char hash)
            $new_hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

            // Update database directly
            $update_stmt = $db->prepare("UPDATE users SET password = :password WHERE username = 'coder'");
            $update_stmt->execute([':password' => $new_hashed_password]);

            $success = "Password updated successfully! Your new password is set.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<div style="max-width: 500px; margin: 4rem auto; padding: 0 1rem; font-family: sans-serif;">
    
    <div style="margin-bottom: 2rem;">
        <a href="index.php" style="color: #2563eb; text-decoration: none; font-weight: 600;">← Back to Dashboard</a>
        <h2 style="font-size: 2rem; color: #0f172a; margin-top: 0.5rem;">Security Settings</h2>
        <p style="color: #64748b; margin: 0;">Update your administrator account password</p>
    </div>

    <?php if (!empty($error)): ?>
        <div style="background-color: #fef2f2; color: #991b1b; padding: 0.75rem; border-radius: 6px; margin-bottom: 1.5rem; border: 1px solid #fca5a5; font-size: 0.9rem;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div style="background-color: #f0fdf4; color: #166534; padding: 0.75rem; border-radius: 6px; margin-bottom: 1.5rem; border: 1px solid #bbf7d0; font-size: 0.9rem;">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form action="password.php" method="POST" style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
        
        <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem; font-size: 0.9rem;">Current Password</label>
            <input type="password" name="current_password" required autocomplete="off" placeholder="••••••••" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
        </div>

        <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 1.5rem 0;">

        <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem; font-size: 0.9rem;">New Password</label>
            <input type="password" name="new_password" required autocomplete="new-password" placeholder="••••••••" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 2rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem; font-size: 0.9rem;">Confirm New Password</label>
            <input type="password" name="confirm_password" required autocomplete="new-password" placeholder="••••••••" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
        </div>

        <button type="submit" style="width: 100%; background: #2563eb; color: white; padding: 0.75rem; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">
            Update Security Credentials
        </button>
    </form>

</div>

<?php require_once '../includes/footer.php'; ?>