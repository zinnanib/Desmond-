<?php
require 'config.php';

// Test 1: Basic password verification
$test1 = password_verify('admin123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
echo "Test 1 (Direct verify): " . ($test1 ? "PASS" : "FAIL") . "<br>";

// Test 2: Database retrieval test
$result = $conn->query("SELECT password FROM users WHERE username = 'admin'");
$row = $result->fetch_assoc();
$test2 = password_verify('admin123', $row['password']);
echo "Test 2 (Database verify): " . ($test2 ? "PASS" : "FAIL") . "<br>";

// Test 3: Hex dump of stored password
echo "Stored password hex: " . bin2hex($row['password']) . "<br>";
echo "Expected hex: " . bin2hex('$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
?>