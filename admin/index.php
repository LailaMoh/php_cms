<?php
// Must sit at the absolute top of the file!
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// admin/index.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';

$database = new Database();
$db = $database->connect();

$query = "SELECT posts.*, categories.name AS category_name 
          FROM posts 
          LEFT JOIN categories ON posts.category_id = categories.id 
          ORDER BY posts.created_at DESC";

$stmt = $db->query($query);
$posts = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div style="max-width: 1000px; margin: 2rem auto; padding: 0 1rem; font-family: sans-serif;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Manage Blog Posts</h2>
        <a href="create.php" style="background: #2563eb; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; font-weight: 600;">+ Add New Post</a>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-radius: 6px; overflow: hidden;">
        <thead>
            <tr style="background-color: #f1f5f9; text-align: left; border-bottom: 2px solid #cbd5e1;">
                <th style="padding: 1rem;">Title</th>
                <th style="padding: 1rem;">Category</th>
                <th style="padding: 1rem;">Status</th>
                <th style="padding: 1rem; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 1rem; font-weight: 500;"><?= htmlspecialchars($post['title']) ?></td>
                    <td style="padding: 1rem;"><?= htmlspecialchars($post['category_name'] ?? 'General') ?></td>
                    <td style="padding: 1rem; font-weight: 600; color: #16a34a;"><?= ucfirst($post['status']) ?></td>
                    <td style="padding: 1rem; text-align: right;">
                        <a href="edit.php?id=<?= $post['id'] ?>" style="color: #2563eb; text-decoration: none; margin-right: 1rem;">Edit</a>
                        <a href="delete.php?id=<?= $post['id'] ?>" style="color: #dc2626; text-decoration: none;" onclick="return confirm('Delete this post?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <p style="margin-top: 2rem; text-align: center;">
        <a href="../public/index.php" style="color: #475569; text-decoration: none; font-weight: 600;">→ View Live Public Site</a>
    </p>
</div>
 

<?php require_once '../includes/footer.php'; ?>