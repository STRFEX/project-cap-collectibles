<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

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
        $stock = intval($_POST['stock']);

        // Handle Image Upload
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
            $error = "Product image is required.";
        }

        if (!$error) {
            try {
                $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, image_url, stock) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$name, $description, $price, $category, $imageUrl, $stock])) {
                    header('Location: index.php');
                    exit;
                }
                else {
                    $error = "Database error: Could not add product.";
                }
            }
            catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
$pageTitle = 'Add Product';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Inventory Control</h6>
                    <h1 class="h2 fw-bold mb-0">Add New Product</h1>
                </div>
                <div>
                     <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                        <i class="bi bi-arrow-left me-2"></i> Cancel
                    </a>
                </div>
            </header>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                     <div class="card border-0 shadow-sm p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php
endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <?php echo csrfField(); ?>
                            
                            <div class="mb-4">
                                <label class="form-label detail-label text-dark">Product Name</label>
                                <input type="text" name="name" class="form-control form-control-lg" required>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Category</label>
                                    <select name="category" class="form-select form-select-lg" required>
                                        <option value="">Select Category</option>
                                        <option value="Pokemon Cards">Pokemon Cards</option>
                                        <option value="Stamps">Stamps</option>
                                        <option value="Coins">Coins</option>
                                        <option value="Vintage Toys">Vintage Toys</option>
                                        <option value="Trading Cards">Trading Cards</option>
                                        <option value="Comics">Comics</option>
                                        <option value="Art">Art</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Price ($)</label>
                                    <input type="number" step="0.01" name="price" class="form-control form-control-lg" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label detail-label text-dark">Description</label>
                                <textarea name="description" class="form-control" rows="5" required></textarea>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Stock Quantity</label>
                                    <input type="number" name="stock" class="form-control form-control-lg" value="1" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Product Image</label>
                                    <input type="file" name="image" class="form-control form-control-lg" accept="image/*" required>
                                    <div class="form-text">Recommended size: 800x800px. Max 5MB.</div>
                                </div>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold py-3">
                                    <i class="bi bi-plus-circle me-2"></i> Create Product Listing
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
