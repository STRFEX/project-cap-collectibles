<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Require login (Seller access)
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        $error = "Security validation failed. Please refresh.";
    }
    else {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $price = floatval($_POST['price']);
        $category = sanitize($_POST['category']);
        $condition = sanitize($_POST['condition']);
        $seller_id = $_SESSION['user_id']; // Strict session-based ownership

        // Handle Image Upload - Exact Mirror of Admin Logic
        $imageUrl = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploaded = uploadProductImage($_FILES['image']);
                if ($uploaded) {
                    $imageUrl = $uploaded;
                }
                else {
                    $error = "Failed to upload image. Ensure it is a valid image file. (Max 5MB)";
                }
            }
            else {
                switch ($_FILES['image']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $error = 'The uploaded file is too large. Max 5MB allowed.';
                        break;
                    default:
                        $error = 'Upload error (Code: ' . $_FILES['image']['error'] . '). Please try again.';
                }
            }
        }
        else {
            $error = "Item image is required.";
        }

        if (!$error) {
            try {
                // Mirroring the Admin INSERT pattern for user_items
                $stmt = $pdo->prepare("INSERT INTO user_items (seller_id, name, description, price, category, item_condition, image_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
                if ($stmt->execute([$seller_id, $name, $description, $price, $category, $condition, $imageUrl])) {
                    $success = "Item listed successfully!";
                    // Optional: Redirect or clear form. Admin redirects to index.php.
                    // For Seller, we might stay or go to dashboard. I'll match the "redirect after success" pattern.
                    header('Location: seller_dashboard.php');
                    exit;
                }
                else {
                    $error = "Database error: Could not list item.";
                }
            }
            catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}

// Fetch categories for consistency
$categoriesStmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'List New Item';
include 'includes/header.php';
?>

        <!-- Mirrored Main Content Structure from Admin -->
        <main class="container py-5">
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Marketplace Control</h6>
                    <h1 class="h2 fw-bold mb-0">List New Collectible</h1>
                </div>
                <div>
                     <a href="seller_dashboard.php" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                        <i class="bi bi-arrow-left me-2"></i> Cancel
                    </a>
                </div>
            </header>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                     <div class="card border-0 shadow-sm p-4 rounded-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger rounded-3"><?php echo htmlspecialchars($error); ?></div>
                        <?php
endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <?php echo csrfField(); ?>
                            
                            <div class="mb-4">
                                <label class="form-label detail-label text-dark">Item Title</label>
                                <input type="text" name="name" class="form-control form-control-lg" required placeholder="e.g. 1999 Shadowless Charizard Holo">
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Category</label>
                                    <select name="category" class="form-select form-select-lg" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                                        <?php
endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Price ($)</label>
                                    <input type="number" step="0.01" min="0.01" name="price" class="form-control form-control-lg" required placeholder="0.00">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label detail-label text-dark">Detailed Description</label>
                                <textarea name="description" class="form-control" rows="5" required placeholder="Describe the item, its history, flaws, and authenticity..."></textarea>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Item Condition</label>
                                    <select name="condition" class="form-select form-select-lg" required>
                                        <option value="">Select Condition</option>
                                        <option value="Gem Mint">Gem Mint (PSA 10 Equivalent)</option>
                                        <option value="Mint">Mint / Near Mint</option>
                                        <option value="Excellent">Excellent</option>
                                        <option value="Good">Good / Played</option>
                                        <option value="Fair">Fair / Damaged</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Item Image</label>
                                    <input type="file" name="image" class="form-control form-control-lg" accept="image/*" required>
                                    <div class="form-text">Recommended size: 800x800px. Max 5MB.</div>
                                </div>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold py-3">
                                    <i class="bi bi-plus-circle me-2"></i> Finalize & List Item
                                </button>
                            </div>
                        </form>
                     </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'includes/footer.php'; ?>
