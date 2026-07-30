<?php
// admin/delete.php

// 1. Display errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php';

// 2. Check if an ID was passed in the URL string
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $database = new Database();
        $db = $database->connect();

        // 3. Execute the delete statement safely using named parameters
        $sql = "DELETE FROM posts WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);

    } catch (PDOException $e) {
        // If something breaks, stop execution and show the database error
        die("Error deleting post: " . $e->getMessage());
    }
}

// 4. Redirect the user straight back to the Admin Dashboard
header("Location: index.php");
exit();