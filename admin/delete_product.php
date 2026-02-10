<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

// Fix: Critical - Prevent CSRF by requiring POST and token verification
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
    die("Security verification failed. Please refresh and try again.");
}

$productId = isset($_POST['id']) ? intval($_POST['id']) : 0;

// Fetch product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

// Delete product and associated image
$imageUrl = $product['image_url'];

// Delete from database
$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
if ($stmt->execute([$productId])) {
    // Delete image file if it exists
    if ($imageUrl && file_exists('../' . $imageUrl)) {
        @unlink('../' . $imageUrl);
    }
}

header('Location: index.php');
exit;
?>
