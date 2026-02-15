<?php
require_once 'config.php';

$stmt = $pdo->query("DESCRIBE order_items");
while ($row = $stmt->fetch()) {
    echo $row['Field'] . " | " . $row['Type'] . " | Null: " . $row['Null'] . "\n";
}
?>
