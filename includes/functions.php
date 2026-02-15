<?php
/**
 * Utility Functions
 * 
 * Helper functions used throughout the application
 */

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Check if current user is admin
 * @return bool
 */
function isAdmin()
{
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

/**
 * Redirect to login if not authenticated
 */
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

/**
 * Redirect to admin login if not admin
 */
function requireAdmin()
{
    if (!isAdmin()) {
        header('Location: admin/login.php');
        exit;
    }
}

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Format price with currency
 * @param float $price
 * @return string
 */
function formatPrice($price)
{
    return '$' . number_format($price, 2);
}

/**
 * Get cart items count
 * @return int
 */
/**
 * Get total cart items count (Store + Marketplace)
 * @return int
 */
function getCartCount()
{
    $count = 0;
    if (isset($_SESSION['cart']['store'])) {
        $count += array_sum($_SESSION['cart']['store']);
    }
    if (isset($_SESSION['cart']['marketplace'])) {
        $count += array_sum($_SESSION['cart']['marketplace']);
    }

    // Support legacy flat cart format for backward compatibility during transition
    if (isset($_SESSION['cart']) && !isset($_SESSION['cart']['store']) && !isset($_SESSION['cart']['marketplace'])) {
        foreach ($_SESSION['cart'] as $key => $val) {
            if (is_numeric($key))
                $count += $val;
        }
    }

    return $count;
}

/**
 * Add item to cart
 * @param int $productId
 * @param int $quantity
 */
/**
 * Add item to cart
 * @param int $productId
 * @param int $quantity
 * @param string $type 'store' or 'marketplace'
 */
function addToCart($productId, $quantity = 1, $type = 'store')
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = ['store' => [], 'marketplace' => []];
    }

    // Ensure nested structure exists
    if (!isset($_SESSION['cart']['store']))
        $_SESSION['cart']['store'] = [];
    if (!isset($_SESSION['cart']['marketplace']))
        $_SESSION['cart']['marketplace'] = [];

    if (isset($_SESSION['cart'][$type][$productId])) {
        $_SESSION['cart'][$type][$productId] += $quantity;
    }
    else {
        $_SESSION['cart'][$type][$productId] = $quantity;
    }
}

/**
 * Update cart item quantity
 * @param int $productId
 * @param int $quantity
 */
/**
 * Update cart item quantity
 * @param int $productId
 * @param int $quantity
 * @param string $type
 */
function updateCart($productId, $quantity, $type = 'store')
{
    if ($quantity <= 0) {
        removeFromCart($productId, $type);
    }
    else {
        $_SESSION['cart'][$type][$productId] = $quantity;
    }
}

/**
 * Remove item from cart
 * @param int $productId
 */
/**
 * Remove item from cart
 * @param int $productId
 * @param string $type
 */
function removeFromCart($productId, $type = 'store')
{
    if (isset($_SESSION['cart'][$type][$productId])) {
        unset($_SESSION['cart'][$type][$productId]);
    }
}

/**
 * Clear entire cart
 */
function clearCart()
{
    $_SESSION['cart'] = ['store' => [], 'marketplace' => []];
}

/**
 * Get cart items with product details
 * @param PDO $pdo
 * @return array
 */
/**
 * Get cart items with product details
 * @param PDO $pdo
 * @return array
 */
function getCartItems($pdo)
{
    $cartItems = [];

    // 1. Get Store Items
    if (!empty($_SESSION['cart']['store'])) {
        $productIds = array_keys($_SESSION['cart']['store']);
        $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($productIds);
        $products = $stmt->fetchAll();

        foreach ($products as $product) {
            $product['quantity'] = $_SESSION['cart']['store'][$product['id']];
            $product['subtotal'] = $product['price'] * $product['quantity'];
            $product['item_type'] = 'store';
            $cartItems[] = $product;
        }
    }

    // 2. Get Marketplace Items
    if (!empty($_SESSION['cart']['marketplace'])) {
        $userItemIds = array_keys($_SESSION['cart']['marketplace']);
        $placeholders = str_repeat('?,', count($userItemIds) - 1) . '?';
        $stmt = $pdo->prepare("SELECT ui.*, u.full_name as seller_name FROM user_items ui JOIN users u ON ui.seller_id = u.id WHERE ui.id IN ($placeholders)");
        $stmt->execute($userItemIds);
        $userItems = $stmt->fetchAll();

        foreach ($userItems as $item) {
            $item['quantity'] = $_SESSION['cart']['marketplace'][$item['id']];
            $item['subtotal'] = $item['price'] * $item['quantity'];
            $item['item_type'] = 'marketplace';
            $cartItems[] = $item;
        }
    }

    return $cartItems;
}

/**
 * Calculate cart total
 * @param array $cartItems
 * @return float
 */
function getCartTotal($cartItems)
{
    $total = 0;
    foreach ($cartItems as $item) {
        $total += $item['subtotal'];
    }
    return $total;
}

/**
 * Validate email format
 * @param string $email
 * @return bool
 */
function isValidEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generate error message HTML
 * @param string $message
 * @return string
 */
function errorMessage($message)
{
    return '<div class="alert alert-danger">' . htmlspecialchars($message) . '</div>';
}

/**
 * Generate success message HTML
 * @param string $message
 * @return string
 */
function successMessage($message)
{
    return '<div class="alert alert-success">' . htmlspecialchars($message) . '</div>';
}

/**
 * Upload product image
 * @param array $file
 * @return string|false Returns filename on success, false on failure
 */
function uploadProductImage($file)
{
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    // Validate file
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    if ($file['size'] > $maxSize) {
        error_log("Upload failed: File too large (" . $file['size'] . " bytes)");
        return false;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        error_log("Upload failed: Invalid MIME type (" . $mimeType . ")");
        return false;
    }

    // Generate unique filename
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (empty($extension)) {
        $extension = ($mimeType == 'image/png') ? 'png' : 'jpg';
    }
    $filename = uniqid('product_', true) . '.' . $extension;
    $destination = UPLOAD_DIR . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'uploads/' . $filename;
    }

    error_log("Upload failed: move_uploaded_file failed to move " . $file['tmp_name'] . " to " . $destination . " (Check permissions)");
    return false;
}

/**
 * Upload payment proof image
 * @param array $file
 * @return string|false Returns filename on success, false on failure
 */
function uploadPaymentProof($file)
{
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    // Validate file
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    if ($file['size'] > $maxSize) {
        return false;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        return false;
    }

    // Ensure directory exists
    $uploadDir = __DIR__ . '/../uploads/payments/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (empty($extension)) {
        $extension = ($mimeType == 'image/png') ? 'png' : 'jpg';
    }
    $filename = uniqid('proof_', true) . '.' . $extension;
    $destination = $uploadDir . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'uploads/payments/' . $filename;
    }

    return false;
}

/**
 * Get order details by ID
 * @param PDO $pdo
 * @param int $orderId
 * @return array|false
 */
function getOrderDetails($pdo, $orderId)
{
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    return $stmt->fetch();
}

/**
 * Generate a random 6-digit OTP
 * @return string
 */
function generateOTP()
{
    return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * Send OTP via Email using PHPMailer
 * @param string $email Recipient email
 * @param string $otpCode The OTP code
 * @param string $userName User's full name
 * @return bool True if sent, false otherwise
 */
function sendOTPEmail($email, $otpCode, $userName)
{
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;

        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($email, $userName);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Password Reset OTP - Collectibles Shop';

        // Load email template
        ob_start();
        include __DIR__ . '/../email_templates/otp_email.php';
        $mail->Body = ob_get_clean();

        $mail->AltBody = "Your OTP code is: $otpCode. It expires in " . OTP_EXPIRY_MINUTES . " minutes.";

        $mail->send();
        return true;
    }
    catch (Exception $e) {
        error_log("OTP Email Error: " . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Validate password strength
 * @param string $password
 * @return string|true Returns true if valid, error message string if invalid
 */
function validatePasswordStrength($password)
{
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    if (!preg_match('/[A-Z]/', $password)) {
        return 'Password must contain at least one uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $password)) {
        return 'Password must contain at least one lowercase letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'Password must contain at least one digit.';
    }
    return true;
}

/**
 * Cleanup expired and old verified OTPs
 * @param PDO $pdo
 */
function cleanupExpiredOTPs($pdo)
{
    $pdo->prepare("DELETE FROM password_reset_otps WHERE expires_at < NOW() OR verified = 1")->execute();
}

/**
 * Check if OTP request cooldown is active for a user
 * @param PDO $pdo
 * @param int $userId
 * @return bool True if cooldown is active (should block), false if OK to proceed
 */
function isOTPRequestOnCooldown($pdo, $userId)
{
    $stmt = $pdo->prepare("
        SELECT created_at FROM password_reset_otps 
        WHERE user_id = ? 
        AND TIMESTAMPDIFF(SECOND, created_at, NOW()) < ?
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $stmt->execute([$userId, OTP_REQUEST_COOLDOWN_SECONDS]);
    return (bool)$stmt->fetch();
}

/**
 * Create a new OTP record with hashed OTP
 * @param PDO $pdo
 * @param int $userId
 * @param string $email
 * @return string|false The plain OTP code (for email) or false on failure
 */
function createPasswordResetOTP($pdo, $userId, $email)
{
    // Cleanup expired/verified OTPs first
    cleanupExpiredOTPs($pdo);

    // Rate limit: enforce cooldown between requests
    if (isOTPRequestOnCooldown($pdo, $userId)) {
        return false;
    }

    // Delete any existing unverified OTPs for this user
    $stmt = $pdo->prepare("DELETE FROM password_reset_otps WHERE user_id = ? AND verified = 0");
    $stmt->execute([$userId]);

    $otpCode = generateOTP();
    $hashedOtp = password_hash($otpCode, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("
        INSERT INTO password_reset_otps (user_id, email, otp_code, expires_at, attempts) 
        VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE), 0)
    ");

    if ($stmt->execute([$userId, $email, $hashedOtp, OTP_EXPIRY_MINUTES])) {
        return $otpCode;
    }

    return false;
}

/**
 * Verify OTP code using password_verify against hashed OTP
 * @param PDO $pdo
 * @param string $email
 * @param string $otpCode Plain OTP entered by user
 * @return array|false Returns OTP record if valid, false otherwise
 */
function verifyOTP($pdo, $email, $otpCode)
{
    // Fetch all unexpired, unverified, non-locked OTPs for this email
    $stmt = $pdo->prepare("
        SELECT * FROM password_reset_otps 
        WHERE email = ? 
        AND verified = 0 
        AND expires_at > NOW()
        AND attempts < " . OTP_MAX_ATTEMPTS . "
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $record = $stmt->fetch();

    if (!$record) {
        return false;
    }

    // Verify the plain OTP against the stored hash
    if (password_verify($otpCode, $record['otp_code'])) {
        return $record;
    }

    // Increment failed attempts on mismatch
    $stmt = $pdo->prepare("UPDATE password_reset_otps SET attempts = attempts + 1 WHERE id = ?");
    $stmt->execute([$record['id']]);

    return false;
}

/**
 * Reset password using verified OTP
 * @param PDO $pdo
 * @param string $email
 * @param string $otpCode
 * @param string $newPassword
 * @return bool
 */
function resetPasswordWithOTP($pdo, $email, $otpCode, $newPassword)
{
    // Verify OTP
    $otpRecord = verifyOTP($pdo, $email, $otpCode);

    if (!$otpRecord) {
        return false;
    }

    try {
        $pdo->beginTransaction();

        // Update user password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $otpRecord['user_id']]);

        // Mark OTP as verified (prevents reuse)
        $stmt = $pdo->prepare("UPDATE password_reset_otps SET verified = 1 WHERE id = ?");
        $stmt->execute([$otpRecord['id']]);

        // Delete all OTPs for this user (full cleanup)
        $stmt = $pdo->prepare("DELETE FROM password_reset_otps WHERE user_id = ?");
        $stmt->execute([$otpRecord['user_id']]);

        $pdo->commit();

        // Invalidate current session and regenerate ID
        session_regenerate_id(true);

        return true;
    }
    catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

/**
 * Generate a CSRF token and store it in session
 * @return string
 */
function generateCsrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get current CSRF token
 * @return string
 */
function getCsrfToken()
{
    return $_SESSION['csrf_token'] ?? generateCsrfToken();
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCsrfToken($token)
{
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generate CSRF hidden input field
 * @return string
 */
function csrfField()
{
    $token = getCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}
?>
