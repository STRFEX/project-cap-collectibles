<?php
require_once '../config.php';
require_once '../includes/functions.php';

// If already logging in as admin, redirect to dashboard
if (isAdmin()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Basic CSRF check using session token
    if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
        $error = "Session expired or invalid request. Please refresh and try again.";
    }
    else {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];

        try {
            // Check for admin user
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_admin = 1 LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['is_admin'] = 1;

                // Redirect to admin dashboard
                header('Location: index.php');
                exit;
            }
            else {
                $error = "Invalid credentials or access denied.";
            }
        }
        catch (PDOException $e) {
            error_log("Login error: " + $e->getMessage());
            $error = "System error. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Collectibles Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/assets/images/favicon.ico?v=1.1">
    <link rel="icon" type="image/svg+xml" href="<?php echo SITE_URL; ?>/assets/images/favicon.svg?v=1.1">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
        }
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
        }
        .btn-primary {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card login-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-primary">Admin Panel</h4>
                        <p class="text-muted small">Restricted Access</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger text-center small py-2 mb-4">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php
endif; ?>

                    <form method="POST" action="">
                        <?php echo csrfField(); ?>
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small text-muted text-uppercase fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            Sign In
                        </button>
                        <div class="text-center">
                            <a href="../index.php" class="text-decoration-none small text-muted">
                                &larr; Back to Shop
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
