<?php
// Usage: php generate_password.php <your_password>
// Or visit in browser: http://localhost/shop/generate_password.php?password=your_password

if (php_sapi_name() === 'cli') {
    if (isset($argv[1])) {
        $password = $argv[1];
        echo "Password: " . $password . "\n";
        echo "Hash: " . password_hash($password, PASSWORD_DEFAULT) . "\n";
    }
    else {
        echo "Usage: php generate_password.php <password>\n";
    }
}
else {
    require_once 'config.php';
    require_once 'includes/functions.php';

    // Restrict to admin users only
    if (!isLoggedIn() || !isAdmin()) {
        header('Location: login.php');
        exit;
    }

    include 'includes/header.php';
    $password = $_GET['password'] ?? '';
    $hash = $password ? password_hash($password, PASSWORD_DEFAULT) : '';
?>

<main class="container py-12 animate-fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-xl border-0 overflow-hidden">
                <div class="card-header bg-primary text-white p-4 border-0">
                    <h3 class="mb-0 text-white">
                        <i class="bi bi-shield-lock me-2"></i> Security Toolkit
                    </h3>
                    <p class="text-white-50 small mb-0 mt-1">Generate industry-standard cryptographic hashes</p>
                </div>
                <div class="card-body p-4 p-lg-5">
                    <form method="get" class="mb-5">
                        <div class="detail-label mb-3">Target Secret</div>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
                            <input type="text" name="password" class="form-control border-start-0 py-3" 
                                   placeholder="Enter password string..." 
                                   value="<?php echo htmlspecialchars($password); ?>" required>
                            <button type="submit" class="btn btn-primary px-4">
                                Generate <i class="bi bi-cpu ms-2"></i>
                            </button>
                        </div>
                    </form>

                    <?php if ($hash): ?>
                        <div class="animate-fade-in">
                            <div class="bg-soft p-4 rounded-4 border border-subtle mb-4">
                                <div class="detail-label mb-2">Cryptographic Hash (Bcrypt)</div>
                                <div class="position-relative">
                                    <code class="d-block p-3 bg-white rounded-3 border text-break fs-5 font-monospace text-primary">
                                        <?php echo $hash; ?>
                                    </code>
                                    <button class="btn btn-sm btn-outline-secondary position-absolute top-0 end-0 m-2" 
                                            onclick="copyToClipboard('<?php echo $hash; ?>', this)">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="alert alert-info border-0 shadow-sm rounded-4 d-flex align-items-center mb-0">
                                <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                                <div class="small fw-500">
                                    This generator uses <code>PASSWORD_DEFAULT</code> (Bcrypt) which is the recommended algorithm for PHP 8.1+.
                                </div>
                            </div>
                        </div>
                    <?php
    else: ?>
                        <div class="text-center py-4 text-muted opacity-50">
                            <i class="bi bi-unlock display-4 mb-3 d-block"></i>
                            <p class="small fw-bold text-uppercase letter-spacing-1">Input a string to begin hashing</p>
                        </div>
                    <?php
    endif; ?>
                </div>
                <div class="card-footer bg-light p-4 text-center border-0">
                    <a href="<?php echo SITE_URL; ?>/admin/index.php" class="btn btn-link text-secondary text-decoration-none small fw-600">
                        <i class="bi bi-arrow-left me-2"></i> Return to Console
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const icon = btn.querySelector('i');
        icon.classList.replace('bi-clipboard', 'bi-check-lg');
        btn.classList.replace('btn-outline-secondary', 'btn-success');
        setTimeout(() => {
            icon.classList.replace('bi-check-lg', 'bi-clipboard');
            btn.classList.replace('btn-success', 'btn-outline-secondary');
        }, 2000);
    });
}
</script>

<?php
    include 'includes/footer.php';
}

?>
?>
