<?php
/**
 * Admin Login Page
 * Authenticate admin users
 */
require_once '../config.php';
require_once '../includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    }
    else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_admin = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['is_admin'] = $user['is_admin'];

            header('Location: index.php');
            exit;
        }
        else {
            $error = 'Invalid admin credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Console Authentication</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #0f172a;
            --accent-indigo: #6366f1;
            --slate-400: #94a3b8;
            --slate-800: #1e293b;
            --radius-xl: 1.5rem;
        }
        body { 
            font-family: 'Outfit', sans-serif; 
            background: radial-gradient(circle at 10% 20%, rgb(15, 23, 42) 0%, rgb(30, 41, 59) 90.2%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: none;
            border-radius: var(--radius-xl);
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        .form-control {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 0.8rem 1.2rem 0.8rem 3rem;
            border-radius: 1rem;
            transition: all 0.3s;
        }
        .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: var(--accent-indigo);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
            color: white;
        }
        .input-group-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            color: var(--slate-400);
        }
        .btn-auth {
            background: var(--accent-indigo);
            border: none;
            padding: 1rem;
            border-radius: 1rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            transition: all 0.3s;
        }
        .btn-auth:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
        }
        .animate-fade {
            animation: fadeIn 0.8s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container py-5 animate-fade">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-5">
                    <div class="bg-indigo-soft d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow" style="width: 70px; height: 70px; background: rgba(99, 102, 241, 0.1);">
                        <i class="bi bi-shield-lock-fill text-accent-indigo" style="font-size: 2rem; color: #6366f1;"></i>
                    </div>
                    <h2 class="fw-bold mb-1">Management Console</h2>
                    <p class="text-slate-400 small">Secure Administrative Gateway v2.0</p>
                </div>

                <div class="card login-card">
                    <div class="card-body p-4 p-md-5">
                        <?php if ($error): ?>
                            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger rounded-4 py-3 mb-4 small animate-fade">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php
endif; ?>

                        <form method="POST">
                            <div class="mb-4 position-relative">
                                <label class="smallest fw-bold text-uppercase text-slate-400 mb-2 d-block ms-1">Security Credential</label>
                                <i class="bi bi-person-badge input-group-icon"></i>
                                <input type="email" name="email" class="form-control" placeholder="Admin ID..." required autofocus>
                            </div>

                            <div class="mb-5 position-relative">
                                <label class="smallest fw-bold text-uppercase text-slate-400 mb-2 d-block ms-1">Access Key</label>
                                <i class="bi bi-key-fill input-group-icon"></i>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-auth w-100 mb-4">
                                Authorize Access <i class="bi bi-chevron-right ms-2 smallest"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-5">
                    <a href="<?php echo SITE_URL; ?>" class="text-decoration-none text-slate-400 small opacity-75 hover-opacity-100 transition-all">
                        <i class="bi bi-arrow-left me-1"></i> Return to Terminal / Storefront
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

