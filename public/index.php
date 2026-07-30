<?php
// public/index.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';

$database = new Database();
$db = $database->connect();

try {
    $query = "SELECT posts.*, categories.name AS category_name 
              FROM posts 
              LEFT JOIN categories ON posts.category_id = categories.id 
              WHERE posts.status = 'published'
              ORDER BY posts.created_at DESC";

    $stmt = $db->query($query);
    $posts = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database query failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Dev Blog</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>

    <header style="background-color: #0f172a; color: white; padding: 3rem 1rem; text-align: center; margin-bottom: 3rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">The Dev Blog</h1>
        <p style="color: #94a3b8; font-size: 1.1rem;">Thoughts, tutorials, and insights built from scratch.</p>
        <p style="margin-top: 1rem;"><a href="../admin/index.php" style="color: #38bdf8; text-decoration: none; font-weight: 600;">→ Access CMS Admin Dashboard</a></p>
    </header>

    <main style="max-width: 1000px; margin: 0 auto; padding: 0 1rem;">
        <?php if (empty($posts)): ?>
            <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="color: #475569;">No articles published yet!</h3>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 5rem;">
                <?php foreach ($posts as $post): ?>
                    <article style="background: white; border-radius: 8px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); overflow: hidden; display: flex; flex-direction: column;">
                        <div style="padding: 1.5rem; flex-grow: 1;">
                            <span style="background: #e0f2fe; color: #0369a1; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase;">
                                <?= htmlspecialchars($post['category_name'] ?? 'General') ?>
                            </span>
                            <h2 style="font-size: 1.4rem; margin-top: 1rem; margin-bottom: 0.75rem; color: #0f172a;">
                                <?= htmlspecialchars($post['title']) ?>
                            </h2>
                            <p style="color: #475569; font-size: 0.95rem; line-height: 1.5; margin-bottom: 1.5rem;">
                                <?= htmlspecialchars(substr($post['content'], 0, 120)) ?>...
                            </p>
                        </div>
                        <div style="padding: 1rem 1.5rem; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #64748b; font-size: 0.85rem;"><?= date('M d, Y', strtotime($post['created_at'])) ?></span>
                            <a href="post.php?slug=<?= $post['slug'] ?>" style="color: #2563eb; text-decoration: none; font-weight: 600; font-size: 0.9rem;">Read More →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>