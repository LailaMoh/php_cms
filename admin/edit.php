<?php

// Must sit at the absolute top of the file!
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// admin/edit.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';

$database = new Database();
$db = $database->connect();

// 1. Make sure an ID was passed in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 2. Fetch the existing post data to pre-fill the form
try {
    $post_query = "SELECT * FROM posts WHERE id = :id LIMIT 1";
    $post_stmt = $db->prepare($post_query);
    $post_stmt->execute([':id' => $id]);
    $post = $post_stmt->fetch();

    if (!$post) {
        header("Location: index.php");
        exit;
    }

    // Fetch categories for the dropdown menu
    $cat_query = "SELECT * FROM categories ORDER BY name ASC";
    $cat_stmt = $db->query($cat_query);
    $categories = $cat_stmt->fetchAll();
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// 3. Handle Form Submission (Saving the Updates)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($slug) && !empty($content)) {
        try {
            $query = "UPDATE posts 
                      SET title = :title, slug = :slug, category_id = :category_id, status = :status, content = :content 
                      WHERE id = :id";
            
            $stmt = $db->prepare($query);
            $stmt->execute([
                ':title' => $title,
                ':slug' => $slug,
                ':category_id' => $category_id,
                ':status' => $status,
                ':content' => $content,
                ':id' => $id
            ]);

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error updating post: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields.";
    }
}

// Pull in the global professional navigation header
require_once '../includes/header.php';
?>

<div style="max-width: 700px; margin: 3rem auto; padding: 0 1rem; font-family: sans-serif;">
    
    <div style="margin-bottom: 2rem;">
        <a href="index.php" style="color: #2563eb; text-decoration: none; font-weight: 600;">← Back to Dashboard</a>
        <h2 style="font-size: 2rem; color: #0f172a; margin-top: 0.5rem;">Edit Post</h2>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #fef2f2; color: #991b1b; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; border: 1px solid #fca5a5;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="edit.php?id=<?= $id ?>" method="POST" style="background: white; padding: 2.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Post Title *</label>
            <input type="text" name="title" required value="<?= htmlspecialchars($post['title']) ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">URL Slug *</label>
            <input type="text" name="slug" required value="<?= htmlspecialchars($post['slug']) ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
        </div>

        <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
            
            <div style="flex: 1;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Category</label>
                <select name="category_id" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; background: white;">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $post['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="flex: 1;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Status</label>
                <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; background: white;">
                    <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>

        </div>

        <div style="margin-bottom: 2rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Article Content *</label>
            <textarea name="content" required rows="10" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; font-family: inherit; line-height: 1.5; box-sizing: border-box; resize: vertical;"><?= htmlspecialchars($post['content']) ?></textarea>
        </div>

        <button type="submit" style="width: 100%; background: #16a34a; color: white; padding: 0.85rem; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">
            Save Changes
        </button>

    </form>

</div>

<?php require_once '../includes/footer.php'; ?>