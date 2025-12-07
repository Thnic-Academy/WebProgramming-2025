<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'user10');
define('DB_PASS', 'thnicacademy');
define('DB_NAME', 'std31');

// สร้างการเชื่อมต่อ
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error);
}

// ตั้งค่า charset
$conn->set_charset("utf8mb4");

// Grid Configuration
define('GRID_ROWS', 40);
define('GRID_COLS', 40);
?>
