<?php
/**
 * Verify OTP Page
 * Verify OTP code and reset password
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$email = isset($_GET['email']) ? sanitize($_GET['email']) : '';
$sent = isset($_GET['sent']);
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $otp_code = trim($_POST['otp_code']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($email) || empty($otp_code) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    }
    elseif (strlen($password) < 6) {
        $error = 'New password must be at least 6 characters long.';
    }
    elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    }
    else {
        // Attempt reset
        if (resetPasswordWithOTP($pdo, $email, $otp_code, $password)) {
            $success = 'Password reset successfully! Redirecting to login...';
            // Redirect after 3 seconds
            header("refresh:3;url=login.php");
        }
        else {
            $error = 'Invalid or expired OTP code. Please try requesting a new one.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="bg-primary p-4 p-md-5 text-center text-white">
                    <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-shield-check display-5"></i>
                    </div>
                    <h2 class="fw-bold mb-0">Verify OTP</h2>
                    <p class="text-white-50 small mt-2 mb-0">Authenticate your reset request</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <?php if ($sent && empty($success) && empty($error)): ?>
                        <div class="alert alert-info border-0 rounded-4 p-3 mb-4 d-flex align-items-start">
                            <i class="bi bi-info-circle-fill fs-5 me-2 mt-1"></i>
                            <div class="small">If an account exists for <strong><?php echo htmlspecialchars($email); ?></strong>, a 6-digit code has been sent.</div>
                        </div>
                    <?php
endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="text-center py-4">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-check-lg fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-success"><?php echo $success; ?></h5>
                            <p class="small text-muted mb-0">Redirecting to secure login...</p>
                        </div>
                    <?php
endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0 rounded-4 small p-3 mb-4 d-flex align-items-center">
                            <i class="bi bi-exclamation-octagon-fill fs-5 me-2"></i>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        </div>
                    <?php
endif; ?>
                    
                    <?php if (!$success): ?>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase">Target Account</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" 
                                   class="form-control bg-light border-0 py-2 rounded-3 text-muted" required readonly>
                        </div>
                        
                        <div class="mb-4">
                            <label for="otp_code" class="form-label small fw-bold text-muted text-uppercase d-block text-center mb-3">6-Digit Verification Code</label>
                            <input type="text" name="otp_code" id="otp_code" class="form-control text-center py-3 rounded-4" 
                                   placeholder="0 0 0 0 0 0" maxlength="6" pattern="[0-9]{6}" required 
                                   style="font-size: 2rem; letter-spacing: 0.5rem; font-weight: 800; border: 2px solid var(--bs-primary-bg-subtle);">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-bold text-muted text-uppercase">New Password</label>
                            <input type="password" name="password" id="password" class="form-control py-2 rounded-3" 
                                   placeholder="Min 6 characters" minlength="6" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label small fw-bold text-muted text-uppercase">Confirm Password</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control py-2 rounded-3" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm mb-4">
                            Reset Password <i class="bi bi-check2-all ms-2"></i>
                        </button>
                        
                        <div class="text-center">
                            <a href="forgot_password.php" class="text-decoration-none small text-muted hover-primary">
                                <i class="bi bi-arrow-clockwise me-1"></i> Resend OTP Code
                            </a>
                        </div>
                    </form>
                    <?php
endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-primary:hover {
        color: var(--bs-primary) !important;
    }
    #otp_code:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.1);
    }
</style>

<?php include 'includes/footer.php'; ?>
