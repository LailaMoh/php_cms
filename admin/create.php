<?php 
// Must sit at the absolute top of the file!
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
// admin/create.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';

$database = new Database();
$db = $database->connect();

// Fetch categories for the dropdown menu dynamically
try {
    $cat_query = "SELECT * FROM categories ORDER BY name ASC";
    $cat_stmt = $db->query($cat_query);
    $categories = $cat_stmt->fetchAll();
} catch (PDOException $e) {
    $categories = []; // Fallback empty array if categories table isn't built yet
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    $category_id = $_POST['category_id'];
    $status = $_POST['status'];
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($slug) && !empty($content)) {
        try {
            $query = "INSERT INTO posts (title, slug, category_id, status, content, created_at) 
                      VALUES (:title, :slug, :category_id, :status, :content, NOW())";
            
            $stmt = $db->prepare($query);
            $stmt->execute([
                ':title' => $title,
                ':slug' => $slug,
                ':category_id' => $category_id,
                ':status' => $status,
                ':content' => $content
            ]);

            // Clean redirect back to the main management table after saving
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error saving post: " . $e->getMessage();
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
        <h2 style="font-size: 2rem; color: #0f172a; margin-top: 0.5rem;">Create New Blog Post</h2>
    </div>

    <?php if (isset($error)): ?>
        <div style="background-color: #fef2f2; color: #991b1b; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; border: 1px solid #fca5a5;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="create.php" method="POST" style="background: white; padding: 2.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Post Title *</label>
            <input type="text" name="title" required placeholder="e.g., Mastering PHP Layouts" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">URL Slug (lowercase, hyphenated) *</label>
            <input type="text" name="slug" required placeholder="e.g., mastering-php-layouts" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
        </div>

        <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
            
            <div style="flex: 1;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Category</label>
                <select name="category_id" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; background: white;">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; if(empty($categories)): ?>
                        <option value="1">Coding</option>
                        <option value="2">Lifestyle</option>
                    <?php endif; ?>
                </select>
            </div>

            <div style="flex: 1;">
                <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Status</label>
                <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; background: white;">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>

        </div>

        <div style="margin-bottom: 2rem;">
            <label style="display: block; font-weight: 600; color: #334155; margin-bottom: 0.5rem;">Article Content *</label>
            <textarea name="content" required rows="10" placeholder="Write your thoughts here..." style="width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 1rem; font-family: inherit; line-height: 1.5; box-sizing: border-box; resize: vertical;"></textarea>
        </div>

        <button type="submit" style="width: 100%; background: #2563eb; color: white; padding: 0.85rem; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s;">
            Publish Article
        </button>

    </form>

</div>

<?php 
// Pull in the global clean footer element
require_once '../includes/footer.php'; 
?>