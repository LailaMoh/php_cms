<?php
// public/post.php

// 1. Force error reporting so any hidden database or syntax problems print on screen
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';

$database = new Database();
$db = $database->connect();

// 2. Check if a valid slug is present in the browser URL address string
if (!isset($_GET['slug']) || empty($_GET['slug'])) {
    header("Location: index.php");
    exit;
}

$slug = $_GET['slug'];

try {
    // 3. Fetch the specific article matching the unique slug parameter
    $query = "SELECT posts.*, categories.name AS category_name 
              FROM posts 
              LEFT JOIN categories ON posts.category_id = categories.id 
              WHERE posts.slug = :slug AND posts.status = 'published' 
              LIMIT 1";

    $stmt = $db->prepare($query);
    $stmt->execute([':slug' => $slug]);
    $post = $stmt->fetch();

    // If no article matches that slug, bounce them back to the main blog feed
    if (!$post) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    die("Database transaction failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?> - The Dev Blog</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>

    <nav style="background: #1e293b; padding: 1rem; text-align: center;">
        <a href="index.php" style="color: #38bdf8; text-decoration: none; font-weight: 600; font-family: sans-serif;">← Back to All Articles</a>
    </nav>

    <main style="max-width: 800px; margin: 4rem auto; padding: 0 1.5rem; font-family: sans-serif; line-height: 1.8;">
        
        <span style="background: #e0f2fe; color: #0369a1; padding: 0.35rem 0.75rem; border-radius: 4px; font-size: 0.85rem; font-weight: 600; text-transform: uppercase;">
            <?= htmlspecialchars($post['category_name'] ?? 'General') ?>
        </span>

        <h1 style="font-size: 2.8rem; color: #0f172a; margin-top: 1.5rem; margin-bottom: 0.5rem; line-height: 1.2;">
            <?= htmlspecialchars($post['title']) ?>
        </h1>

        <div style="color: #64748b; font-size: 0.95rem; margin-bottom: 3rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1.5rem;">
            Published on <?= date('F d, Y', strtotime($post['created_at'])) ?>
        </div>

        <div style="color: #334155; font-size: 1.15rem; white-space: pre-line;">
            <?= htmlspecialchars($post['content']) ?>
        </div>

    </main>

    <footer style="text-align: center; padding: 4rem 0; color: #64748b; font-size: 0.9rem; border-top: 1px solid #e2e8f0; margin-top: 8rem;">
        <p>&copy; 2026 The Dev Blog Engine. Custom PHP Architecture.</p>
    </footer>

</body>
</html>