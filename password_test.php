<?php
require 'config.php';

// Test password hashing directly
$hash = password_hash('admin123', PASSWORD_DEFAULT);
$test = password_verify('admin123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

echo "New hash for 'admin123': $hash<br>";
echo "Verification test: " . ($test ? "SUCCESS" : "FAILED") . "<br>";

// Test database retrieval
$conn->set_charset("utf8mb4");
$result = $conn->query("SELECT password FROM users WHERE username = 'admin'");
$row = $result->fetch_assoc();

echo "Database hash: " . $row['password'] . "<br>";
echo "Length: " . strlen($row['password']) . "<br>";
echo "Verification from DB: " . 
    (password_verify('admin123', $row['password']) ? "SUCCESS" : "FAILED");
?>