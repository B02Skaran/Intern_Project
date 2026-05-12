<?php
// ================================================
// config.php - MINIMAL VERSION (Only MySQL)
// ================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);   // Temporarily show errors

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

// ====================== MySQL Only ======================
$mysql = new mysqli("localhost", "root", "", "internship_db2");

if ($mysql->connect_error) {
    echo json_encode(["status" => "error", "message" => "MySQL Error: " . $mysql->connect_error]);
    exit;
}

// Create table
$mysql->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

function response($status, $message, $data = null) {
    echo json_encode(["status" => $status, "message" => $message, "data" => $data]);
    exit;
}
?>