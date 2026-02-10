<?php
/**
 * Payment Instructions Page
 * Provide e-wallet details and proof upload
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$multi = isset($_GET['multi']) ? (bool)$_GET['multi'] : false;

// Fetch order with seller info
$stmt = $pdo->prepare("
    SELECT o.*, u.full_name as seller_name 
    FROM orders o 
    LEFT JOIN users u ON o.seller_id = u.id 
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$order = $stmt->fetch();

// Basic validation
if (!$order || $order['payment_method'] == 'cod') {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed.");
    }

    if (isset($_FILES['proof_image'])) {
        $uploadResult = uploadPaymentProof($_FILES['proof_image']);

        if ($uploadResult) {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO payments (order_id, amount, payment_method, proof_file, status)
                    VALUES (?, ?, ?, ?, 'pending')
                ");
                $stmt->execute([
                    $order['id'],
                    $order['total'],
                    $order['payment_method'],
                    $uploadResult
                ]);

                $success = 'Payment proof uploaded successfully! Our admin will verify it soon.';
            }
            catch (Exception $e) {
                $error = 'Failed to record payment. Please contact support.';
            }
        }
        else {
            $error = 'Failed to upload proof. Please ensure it is a valid image (JPG/PNG, max 2MB).';
        }
    }
    else {
        $error = 'Please select an image to upload.';
    }
}

include 'includes/header.php';
?>

<div class="container my-5 pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="text-center mb-5">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-wallet2 fs-1"></i>
                </div>
                <h1 class="fw-bold h2 mb-2"><?php echo $multi ? 'Next Step: Payments' : 'Final Step: Payment'; ?></h1>
                <p class="text-muted"><?php echo $multi ? 'Follow the instructions below for the first part of your acquisitions.' : 'Follow the instructions below to complete your order #' . $order['id']; ?></p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-body p-4 p-md-5">
                    <?php if ($multi): ?>
                        <div class="alert alert-indigo border-0 rounded-4 mb-4 small d-flex align-items-center">
                            <i class="bi bi-info-circle-fill fs-5 me-3"></i>
                            <div><strong>Note:</strong> Your cart contained items from different sellers. You are currently viewing payment for Order #<?php echo $order['id']; ?>. Please visit <strong>My Order History</strong> next to pay for the rest.</div>
                        </div>
                    <?php
endif; ?>

                    <div class="mb-4 text-center">
                        <div class="detail-label small fw-bold text-muted text-uppercase mb-1">Payment Method</div>
                        <div class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?php echo strtoupper($order['payment_method']); ?></div>
                    </div>

                    <div class="bg-light rounded-4 p-4 mb-4 text-center border-start border-4 <?php echo($order['seller_id'] == 0) ? 'border-primary' : 'border-indigo'; ?>">
                        <h5 class="fw-bold mb-3 small text-uppercase text-muted">Beneficiary Details</h5>
                        <div class="h4 fw-bold text-dark mb-1">
                            <?php echo($order['seller_id'] == 0) ? 'Collectibles Shop Inc.' : htmlspecialchars($order['seller_name']); ?>
                        </div>
                        <div class="h3 fw-bold <?php echo($order['seller_id'] == 0) ? 'text-primary' : 'text-indigo'; ?> mb-3">
                            <?php echo($order['seller_id'] == 0) ? '0917-123-4567' : '0918-765-4321'; // Placeholder for seller info ?>
                        </div>
                        <p class="small text-muted mb-0">Please transfer exactly <span class="fw-bold text-dark"><?php echo formatPrice($order['total']); ?></span> to the account above.</p>
                    </div>

                    <?php if ($success): ?>
                        <div class="text-center py-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-check-lg fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-success mb-3"><?php echo $success; ?></h5>
                            <a href="account.php" class="btn btn-primary rounded-pill px-5 fw-bold">Track My Order</a>
                        </div>
                    <?php
else: ?>
                        <?php if ($error): ?>
                            <div class="alert alert-danger border-0 rounded-4 mb-4 small">
                                <i class="bi bi-exclamation-circle me-2"></i> <?php echo $error; ?>
                            </div>
                        <?php
    endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <?php echo csrfField(); ?>
                            <div class="mb-4">
                                <label for="proof_image" class="form-label small fw-bold text-muted text-uppercase mb-2">Upload Transaction Receipt</label>
                                <div class="upload-zone p-4 variant-dashed rounded-4 text-center bg-light border-2">
                                    <input class="form-control" type="file" id="proof_image" name="proof_image" accept="image/*" required>
                                    <div class="form-text smallest mt-2 px-3">Snap a screenshot of your successful transfer. Max 2MB (JPG, PNG, WEBP).</div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm">
                                Submit for Verification <i class="bi bi-cloud-arrow-up ms-2"></i>
                            </button>
                        </form>
                    <?php
endif; ?>
                </div>
                <div class="card-footer bg-light p-4 text-center border-0">
                    <p class="smallest text-muted mb-0">
                        <i class="bi bi-shield-check me-1"></i> Your payment is protected. Verification takes 1-12 business hours.
                    </p>
                </div>
            </div>

            <div class="text-center">
                <a href="index.php" class="btn btn-link text-muted text-decoration-none small">
                    <i class="bi bi-arrow-left me-1"></i> Back to Store
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .variant-dashed {
        border: 2px dashed #e2e8f0;
    }
</style>

<?php include 'includes/footer.php'; ?>
