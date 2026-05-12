<?php
// ================================================
// login.php - Fixed Version
// ================================================

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        response("error", "Invalid data received");
    }

    $email    = trim($data['email'] ?? '');
    $password = $data['password'] ?? '';

    if (empty($email) || empty($password)) {
        response("error", "Email and Password are required");
    }

    // Fetch user
    $stmt = $mysql->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        
        $token = bin2hex(random_bytes(32));

        $sessionData = [
            'user_id'    => $user['id'],
            'username'   => $user['username'],
            'email'      => $email,
            'login_time' => time()
        ];

        // Store in Redis (if available)
        if (isset($redis) && $redis) {
            $redis->setex("session:" . $token, 3600, json_encode($sessionData));
        }

        response("success", "Login Successful!", [
            "token"    => $token,
            "username" => $user['username']
        ]);

    } else {
        response("error", "Invalid Email or Password!");
    }
} else {
    response("error", "Invalid Request");
}
?>