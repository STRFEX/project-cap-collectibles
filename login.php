<?php
/**
 * User Login Page
 * Authenticate users and redirect to appropriate pages
 */
require_once 'config.php';
require_once 'includes/functions.php';

$error = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fix: Verify CSRF Token
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        die("Security verification failed. Please refresh and try again.");
    }

    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    }
    else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login successful

            // Fix: Session Fixation - Regenerate session ID upon successful login
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['is_admin'] = $user['is_admin'];

            // Fix: Open Redirect - Validate redirect URL
            // Ensure redirect is internal and doesn't contain protocol/domain
            if (!empty($redirect) && (strpos($redirect, 'http') === 0 || strpos($redirect, '//') === 0)) {
                $redirect = 'index.php';
            }

            header('Location: ' . $redirect);
            exit;
        }
        else {
            $error = 'Invalid email or password.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5 mt-5 animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">
            <div class="text-center mb-5">
                <a href="index.php" class="text-decoration-none">
                    <h1 class="fw-bold text-dark display-6 mb-0">Collectibles<span class="text-accent">Shop</span></h1>
                </a>
                <p class="text-muted mt-2">Welcome back to the collection</p>
            </div>

            <div class="card border-0 bg-white shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-4 text-center">Sign In</h3>

                    <?php if ($error): ?>
                        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show rounded-4 p-3 mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php
endif; ?>

                    <form method="POST">
                        <?php echo csrfField(); ?>
                        <div class="mb-4">
                            <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Email Address</label>
                            <input type="email" name="email" class="form-control border-light py-3 px-4" placeholder="name@example.com" required autofocus value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="small fw-bold text-muted text-uppercase mb-0">Password</label>
                                <a href="forgot_password.php" class="smallest text-decoration-none">Forgot?</a>
                            </div>
                            <input type="password" name="password" class="form-control border-light py-3 px-4" placeholder="••••••••" required>
                        </div>
                        
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label smallest text-muted" for="rememberMe">Keep me signed in</label>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary btn-lg w-100 py-3 shadow-sm mb-4">
                            Secure Login <i class="bi bi-shield-lock ms-2"></i>
                        </button>
                    </form>

                    <div class="text-center">
                        <p class="text-muted small mb-0">Don't have an account? <a href="register.php" class="fw-bold text-accent text-decoration-none">Create Account</a></p>
                    </div>
                </div>
                
                <div class="card-footer bg-light border-0 p-4 text-center">
                    <div class="p-3 bg-white rounded-3 shadow-sm">
                        <h6 class="smallest fw-bold text-muted text-uppercase mb-2 letter-spacing-1">Demo Access</h6>
                        <div class="row g-2 smallest">
                            <div class="col-6 text-start">
                                <span class="text-muted">Admin:</span><br>
                                <code class="text-primary">admin@shop.com</code>
                            </div>
                            <div class="col-6 text-start">
                                <span class="text-muted">User:</span><br>
                                <code class="text-primary">test@example.com</code>
                            </div>
                        </div>
                        <div class="mt-2 pt-2 border-top">
                            <small class="text-muted">Password: <code class="text-dark">admin123</code> or <code class="text-dark">test123</code></small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <p class="smallest text-muted">
                    &copy; <?php echo date('Y'); ?> CollectiblesShop. Secure & Authenticated.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
