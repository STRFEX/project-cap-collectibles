<?php
/**
 * User Registration Page
 * Create new user accounts
 */
require_once 'config.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fix: Verify CSRF Token
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed. Please refresh and try again.");
    }

    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitize($_POST['full_name']);

    // Validation
    if (empty($email) || empty($password) || empty($full_name)) {
        $error = 'All fields are required.';
    }
    elseif (!isValidEmail($email)) {
        $error = 'Please enter a valid email address.';
    }
    elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    }
    elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    }
    else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Email address is already registered.';
        }
        else {
            // Create user account
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (email, password, full_name, is_admin) VALUES (?, ?, ?, 0)");

            if ($stmt->execute([$email, $hashedPassword, $full_name])) {
                $success = 'Account created successfully! You can now login.';
                // Clear form
                $_POST = [];
            }
            else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5 mt-5 animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-9">
            <div class="text-center mb-5">
                <a href="index.php" class="text-decoration-none">
                    <h1 class="fw-bold text-dark display-6 mb-0">Collectibles<span class="text-accent">Shop</span></h1>
                </a>
                <p class="text-muted mt-2">Start your premium collection today</p>
            </div>

            <div class="card border-0 bg-white shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-4 text-center">Create Account</h3>

                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show rounded-4 p-3 mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php
endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success border-0 shadow-sm rounded-4 p-4 mb-4 text-center">
                            <i class="bi bi-check-circle-fill fs-1 text-success d-block mb-3"></i>
                            <h5 class="fw-bold"><?php echo htmlspecialchars($success); ?></h5>
                            <p class="small text-muted mb-4">You can now sign in to your new account.</p>
                            <a href="login.php" class="btn btn-success w-100 rounded-4 py-2 fw-bold shadow-sm">Login Now</a>
                        </div>
                    <?php
else: ?>
                        <form method="POST">
                            <?php echo csrfField(); ?>
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Full Name</label>
                                    <input type="text" name="full_name" class="form-control border-light py-3 px-4" placeholder="John Doe" required autofocus value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                                </div>
                                <div class="col-md-12">
                                    <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Email Address</label>
                                    <input type="email" name="email" class="form-control border-light py-3 px-4" placeholder="name@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Password</label>
                                    <input type="password" name="password" class="form-control border-light py-3 px-4" placeholder="••••••••" required minlength="6">
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control border-light py-3 px-4" placeholder="••••••••" required minlength="6">
                                </div>
                            </div>

                            <div class="mt-4 mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required>
                                <label class="form-check-label smallest text-muted" for="terms">
                                    I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                </label>
                            </div>

                            <button type="submit" name="register" class="btn btn-primary btn-lg w-100 py-3 shadow-sm mb-4">
                                Create Account <i class="bi bi-person-plus ms-2"></i>
                            </button>
                        </form>

                        <div class="text-center">
                            <p class="text-muted small mb-0">Already a member? <a href="login.php" class="fw-bold text-accent text-decoration-none">Sign In</a></p>
                        </div>
                    <?php
endif; ?>
                </div>
            </div>

            <div class="text-center mt-5">
                <p class="smallest text-muted">
                    Joined by over 5,000 collectors worldwide.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
