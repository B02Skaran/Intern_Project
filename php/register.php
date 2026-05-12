<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        response("error", "Invalid JSON data");
    }

    $username = trim($data['username'] ?? '');
    $email    = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        response("error", "All fields are required");
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $mysql->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        response("success", "Registration Successful! Please login.");
    } else {
        response("error", "Username or Email already exists!");
    }
} else {
    response("error", "Invalid Request Method");
}
?>