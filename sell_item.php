<?php
/**
 * Sell Item Page
 * Allows registered users to list items for sale
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF verification
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed.");
    }

    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $category = sanitize($_POST['category']);
    $condition = sanitize($_POST['condition']);

    // Validation
    if (empty($name) || empty($description) || $price <= 0 || empty($category) || empty($condition)) {
        $error = 'All fields are required and must be valid.';
    }
    elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please upload an item image.';
    }
    else {
        // Handle marketplace image upload
        $imageUrl = uploadProductImage($_FILES['image']); // Reusing the secure upload function

        if ($imageUrl === false) {
            $error = 'Image upload failed. Ensure file is JPG/PNG/GIF and under 5MB.';
        }
        else {
            // Insert into user_items
            $stmt = $pdo->prepare("
                INSERT INTO user_items (seller_id, name, description, price, item_condition, category, image_url, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'active')
            ");

            if ($stmt->execute([
            $_SESSION['user_id'],
            $name,
            $description,
            $price,
            $condition,
            $category,
            $imageUrl
            ])) {
                $success = 'Your item has been listed successfully!';
                // Clear form
                $_POST = [];
            }
            else {
                $error = 'Failed to list item. Please try again.';
            }
        }
    }
}

// Get categories from both store and marketplace for consistency
$categoriesStmt = $pdo->query("SELECT DISTINCT category FROM products UNION SELECT DISTINCT category FROM user_items ORDER BY category");
$allCategories = $categoriesStmt->fetchAll(PDO::FETCH_COLUMN);

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="seller_dashboard.php" class="btn btn-outline-secondary btn-sm rounded-pill me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h1 class="h3 fw-bold m-0">List New Collectible</h1>
            </div>

            <?php if ($error):
    echo errorMessage($error);
endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success rounded-4 p-4 text-center">
                    <i class="bi bi-check-circle-fill fs-1 text-success d-block mb-3"></i>
                    <h5 class="fw-bold"><?php echo $success; ?></h5>
                    <div class="mt-4">
                        <a href="seller_dashboard.php" class="btn btn-success rounded-pill px-4">Go to My Dashboard</a>
                        <a href="marketplace.php" class="btn btn-outline-success rounded-pill px-4 ms-2">View Marketplace</a>
                    </div>
                </div>
            <?php
else: ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-lg-5">
                        <form method="POST" enctype="multipart/form-data">
                            <?php echo csrfField(); ?>
                            
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Item Title *</label>
                                    <input type="text" name="name" class="form-control" required placeholder="e.g. 1999 Shadowless Charizard Holo">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Category *</label>
                                    <input type="text" name="category" class="form-control" list="categoryList" required placeholder="Select or type category">
                                    <datalist id="categoryList">
                                        <?php foreach ($allCategories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat); ?>">
                                        <?php
    endforeach; ?>
                                    </datalist>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Price ($) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted border-end-0">$</span>
                                        <input type="number" name="price" class="form-control border-start-0" step="0.01" min="0.01" required placeholder="0.00">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Condition *</label>
                                    <select name="condition" class="form-select" required>
                                        <option value="">Select condition...</option>
                                        <option value="Gem Mint">Gem Mint (PSA 10 Equivalent)</option>
                                        <option value="Mint">Mint / Near Mint</option>
                                        <option value="Excellent">Excellent</option>
                                        <option value="Good">Good / Played</option>
                                        <option value="Fair">Fair / Damaged</option>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Detailed Description *</label>
                                    <textarea name="description" class="form-control" rows="6" required placeholder="Describe the item, its history, any flaws, and authenticity..."></textarea>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-uppercase text-muted">Item Image *</label>
                                    <div class="border rounded-4 p-4 text-center bg-light" id="dropZone" style="cursor: pointer;">
                                        <input type="file" name="image" id="imageInput" class="d-none" accept="image/*" required>
                                        <div id="previewContainer" class="d-none mb-3">
                                            <img id="imagePreview" src="#" class="img-fluid rounded-3 shadow-sm" style="max-height: 250px;">
                                        </div>
                                        <div id="uploadPrompt">
                                            <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                                            <p class="mt-2 mb-0 fw-500">Click to upload or drag and drop image</p>
                                            <p class="smallest text-muted">JPG, PNG, WEBP (Max 5MB)</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-5">
                                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">
                                        Finalize & List Item <i class="bi bi-shop ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<script>
    const dropZone = document.getElementById('dropZone');
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const uploadPrompt = document.getElementById('uploadPrompt');

    dropZone.addEventListener('click', () => imageInput.click());

    imageInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                previewContainer.classList.remove('d-none');
                uploadPrompt.classList.add('d-none');
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    ['dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, e => {
            e.preventDefault();
            e.stopPropagation();
        });
    });

    dropZone.addEventListener('dragover', () => dropZone.classList.add('bg-primary-subtle'));
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('bg-primary-subtle'));
    dropZone.addEventListener('drop', e => {
        dropZone.classList.remove('bg-primary-subtle');
        const files = e.dataTransfer.files;
        if (files.length) {
            imageInput.files = files;
            const event = new Event('change');
            imageInput.dispatchEvent(event);
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
