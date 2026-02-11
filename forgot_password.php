<?php
/**
 * Forgot Password Page
 * Request OTP for password reset
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF protection
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    }
    else {
        $email = sanitize($_POST['email']);

        if (empty($email)) {
            $error = 'Please enter your email address.';
        }
        elseif (!isValidEmail($email)) {
            $error = 'Please enter a valid email address.';
        }
        else {
            // Check if email exists
            $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // Generate and store OTP
                $otpCode = createPasswordResetOTP($pdo, $user['id'], $email);

                if ($otpCode) {
                    // Send email
                    if (sendOTPEmail($email, $otpCode, $user['full_name'])) {
                        // Store email in session (not URL) to avoid leaking in logs/history
                        $_SESSION['reset_email'] = $email;
                        header('Location: verify_otp.php?sent=1');
                        exit;
                    }
                    else {
                        $error = 'Failed to send OTP email. Please check your email configuration.';
                    }
                }
                else {
                    $error = 'Please wait before requesting another OTP.';
                }
            }
            else {
                // Anti-enumeration: same redirect behavior for non-existent accounts
                $_SESSION['reset_email'] = $email;
                header('Location: verify_otp.php?sent=1');
                exit;
            }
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
                        <i class="bi bi-shield-lock-fill display-5"></i>
                    </div>
                    <h2 class="fw-bold mb-0">Recover Account</h2>
                    <p class="text-white-50 small mt-2 mb-0">Securely reset your password credentials</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <p class="text-center text-muted small mb-4">
                        Enter your verified email address. We'll send a One-Time Password (OTP) to authenticate your request.
                    </p>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0 rounded-4 small p-3 mb-4 d-flex align-items-center">
                            <i class="bi bi-exclamation-octagon-fill fs-5 me-2"></i>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        </div>
                    <?php
endif; ?>
                    
                    <form method="POST">
                        <?php echo csrfField(); ?>
                        <div class="mb-4">
                            <label for="email" class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control border-start-0 ps-0 bg-light rounded-end-3" 
                                       placeholder="you@example.com" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm mb-4">
                            Send Secure OTP <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                        
                        <div class="text-center">
                            <a href="login.php" class="text-decoration-none small text-muted hover-primary">
                                <i class="bi bi-arrow-left me-1"></i> Return to Sign In
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-primary:hover {
        color: var(--bs-primary) !important;
    }
</style>

<?php include 'includes/footer.php'; ?>
