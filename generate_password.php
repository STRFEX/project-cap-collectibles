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
    $password = $_GET['password'] ?? 'password123';
    echo "<h1>Password Hash Generator</h1>";
    echo "<p>Password: <strong>" . htmlspecialchars($password) . "</strong></p>";
    echo "<p>Hash: <code>" . password_hash($password, PASSWORD_DEFAULT) . "</code></p>";
    echo "<form method='get'>";
    echo "<input type='text' name='password' placeholder='Enter password'>";
    echo "<button type='submit'>Generate Hash</button>";
    echo "</form>";
}
?>
