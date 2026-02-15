<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$success = '';

// Fetch Product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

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

        $imageUrl = $product['image_url']; // Keep existing by default

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploaded = uploadProductImage($_FILES['image']);
                if ($uploaded) {
                    $imageUrl = $uploaded;
                }
                else {
                    $error = "Failed to upload new image. Ensure it is a valid visual. (Max 5MB)";
                }
            }
            else {
                switch ($_FILES['image']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $error = 'The uploaded file exceeds maximum size (5MB).';
                        break;
                    default:
                        $error = 'Upload error (Code: ' . $_FILES['image']['error'] . '). Please try again.';
                }
            }
        }

        if (!$error) {
            try {
                $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ?, image_url = ?, stock = ? WHERE id = ?");
                if ($stmt->execute([$name, $description, $price, $category, $imageUrl, $stock, $id])) {
                    // Update successful, refresh data
                    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                    $stmt->execute([$id]);
                    $product = $stmt->fetch();
                    $success = "Product updated successfully.";
                }
                else {
                    $error = "Database error: Could not update product.";
                }
            }
            catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
$pageTitle = 'Edit Product';
include 'includes/header.php';
include 'includes/sidebar.php';
?>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Inventory Control</h6>
                    <h1 class="h2 fw-bold mb-0">Edit Product</h1>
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
                            <div class="alert alert-danger rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($error); ?></div>
                        <?php
endif; ?>
                         <?php if ($success): ?>
                            <div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success); ?></div>
                        <?php
endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <?php echo csrfField(); ?>
                            
                            <div class="mb-4">
                                <label class="form-label detail-label text-dark">Product Name</label>
                                <input type="text" name="name" class="form-control form-control-lg" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Category</label>
                                    <select name="category" class="form-select form-select-lg" required>
                                        <option value="">Select Category</option>
                                        <?php
$categories = ["Pokemon Cards", "Stamps", "Coins", "Vintage Toys", "Trading Cards", "Comics", "Art"];
foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat; ?>" <?php echo $product['category'] == $cat ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                                        <?php
endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Price ($)</label>
                                    <input type="number" step="0.01" name="price" class="form-control form-control-lg" value="<?php echo $product['price']; ?>" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label detail-label text-dark">Description</label>
                                <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Stock Quantity</label>
                                    <input type="number" name="stock" class="form-control form-control-lg" value="<?php echo $product['stock']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label detail-label text-dark">Current Image</label>
                                    <div class="d-flex align-items-center mb-3">
                                        <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" class="rounded-3 shadow-sm me-3" width="60" height="60" style="object-fit: cover;">
                                        <input type="file" name="image" class="form-control form-control-lg" accept="image/*">
                                    </div>
                                    <div class="form-text">Leave empty to keep current image.</div>
                                </div>
                            </div>

                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold py-3">
                                    <i class="bi bi-save me-2"></i> Update Product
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
