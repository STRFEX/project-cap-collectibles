<?php
/**
 * Delete User Item
 * Allows sellers to remove their own listings (Archive/Delete)
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

// Prevent GET deletions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: seller_dashboard.php');
    exit;
}

// CSRF check
if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
    die("Security verification failed.");
}

$itemId = isset($_POST['id']) ? intval($_POST['id']) : 0;
$userId = $_SESSION['user_id'];

// Ownership Check: Fetch item and verify seller_id
$stmt = $pdo->prepare("SELECT * FROM user_items WHERE id = ?");
$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item) {
    header('Location: seller_dashboard.php?error=item_not_found');
    exit;
}

if ($item['seller_id'] != $userId && !isAdmin()) {
    die("Security Error: Unauthorized transaction. Ownership verification failed.");
}

// Perform deletion (or archive by setting status to 'hidden')
// User request usually prefers hard delete for their own listings if not sold
if ($item['status'] == 'active' || $item['status'] == 'hidden') {
    $stmt = $pdo->prepare("DELETE FROM user_items WHERE id = ? AND seller_id = ?");
    if ($stmt->execute([$itemId, $userId])) {
        // Delete image file if it exists
        if ($item['image_url'] && file_exists($item['image_url'])) {
            @unlink($item['image_url']);
        }
        header('Location: seller_dashboard.php?success=item_deleted');
        exit;
    }
}
else {
    // If pending or sold, don't allow deletion to preserve transaction history
    header('Location: seller_dashboard.php?error=item_immutable');
    exit;
}

header('Location: seller_dashboard.php');
exit;
?>
