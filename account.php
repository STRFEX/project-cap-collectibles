<?php
/**
 * User Account Page
 * View profile and change password
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Ensure user is logged in
requireLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF protection
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    }
    else {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Validation
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'All fields are required.';
        }
        else {
            // Enforce password policy
            $passwordCheck = validatePasswordStrength($new_password);
            if ($passwordCheck !== true) {
                $error = $passwordCheck;
            }
            elseif ($new_password !== $confirm_password) {
                $error = 'New passwords do not match.';
            }
            else {
                // Verify current password
                $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();

                if ($user && password_verify($current_password, $user['password'])) {
                    // Update password
                    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");

                    if ($stmt->execute([$hashedPassword, $_SESSION['user_id']])) {
                        // Regenerate session for security
                        session_regenerate_id(true);
                        $success = 'Password updated successfully.';
                    }
                    else {
                        $error = 'Failed to update password. Please try again.';
                    }
                }
                else {
                    $error = 'Incorrect current password.';
                }
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container my-5 pb-5">
    <div class="row g-4">
        <!-- Sidebar Navigation (Future Proofing) -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="bg-primary p-4 text-center">
                    <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-fill text-white display-4"></i>
                    </div>
                    <h5 class="text-white fw-bold mb-0"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h5>
                    <p class="text-white-50 small mb-0"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                </div>
                <div class="list-group list-group-flush">
                    <a href="account.php" class="list-group-item list-group-item-action active border-0 px-4 py-3">
                        <i class="bi bi-person-gear me-2"></i> Account Settings
                    </a>
                    <a href="my_orders.php" class="list-group-item list-group-item-action border-0 px-4 py-3">
                        <i class="bi bi-bag-check me-2"></i> My Order History
                    </a>
                    <a href="seller_dashboard.php" class="list-group-item list-group-item-action border-0 px-4 py-3">
                        <i class="bi bi-shop-window me-2"></i> Seller Console
                    </a>
                    <a href="cart.php" class="list-group-item list-group-item-action border-0 px-4 py-3">
                        <i class="bi bi-cart3 me-2"></i> My Cart
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Header -->
            <div class="mb-4">
                <h1 class="h3 fw-bold mb-1">Account & Security</h1>
                <p class="text-muted small">Manage your profile and protect your account</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
                    <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                    <div><?php echo htmlspecialchars($success); ?></div>
                </div>
            <?php
endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
                    <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
                    <div><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php
endif; ?>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="fw-bold mb-0">Update Password</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST">
                                <?php echo csrfField(); ?>
                                <div class="mb-3">
                                    <label for="current_password" class="form-label small fw-bold text-muted text-uppercase">Current Password</label>
                                    <input type="password" name="current_password" id="current_password" 
                                           class="form-control rounded-3 py-2" required>
                                </div>
                                <hr class="my-4 opacity-50">
                                <div class="mb-3">
                                    <label for="new_password" class="form-label small fw-bold text-muted text-uppercase">New Password</label>
                                    <input type="password" name="new_password" id="new_password" 
                                           class="form-control rounded-3 py-2" minlength="8" required>
                                    <div class="form-text smallest mt-2">Min 8 chars. Must include uppercase, lowercase, and a digit.</div>
                                </div>
                                <div class="mb-4">
                                    <label for="confirm_password" class="form-label small fw-bold text-muted text-uppercase">Confirm New Password</label>
                                    <input type="password" name="confirm_password" id="confirm_password" 
                                           class="form-control rounded-3 py-2" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                                    Update Security <i class="bi bi-shield-lock ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-light border-start border-4 border-primary">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Security Tips</h5>
                            <div class="d-flex mb-4">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                        <i class="bi bi-key-fill"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-1">Use Strong Passwords</h6>
                                    <p class="small text-muted mb-0">Combine letters, numbers, and symbols for maximum security.</p>
                                </div>
                            </div>
                            <div class="d-flex mb-4">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-1">Rotate Regularly</h6>
                                    <p class="small text-muted mb-0">Change your password every 3-6 months to keep your account safe.</p>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-2">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                </div>
                                <div class="ms-3">
                                    <h6 class="fw-bold mb-1">Profile Privacy</h6>
                                    <p class="small text-muted mb-0">We never share your personal information with third parties.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
