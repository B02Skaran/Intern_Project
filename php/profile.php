<?php
// ================================================
// profile.php - Fixed Version
// ================================================

require_once 'config.php';

$token = $_GET['token'] ?? $_POST['token'] ?? '';

if (empty($token)) {
    response("error", "Token is missing");
}

// Check Redis session
$session = $redis ? $redis->get("session:" . $token) : null;

if (!$session) {
    response("error", "Session expired! Please login again.");
}

$sessionData = json_decode($session, true);
$user_id = $sessionData['user_id'];

// MongoDB namespace
$namespace = 'internship.user_profiles';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = new MongoDB\Driver\Query(['user_id' => $user_id]);
    $cursor = $mongo->executeQuery($namespace, $query);
    $profile = current($cursor->toArray()) ?: null;
    
    response("success", "Profile fetched", $profile);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (!$data) {
        response("error", "Invalid data");
    }

    $bulk = new MongoDB\Driver\BulkWrite;
    
    $bulk->update(
        ['user_id' => $user_id],
        ['$set' => [
            'user_id'    => $user_id,
            'age'        => (int)($data['age'] ?? 0),
            'dob'        => $data['dob'] ?? '',
            'contact'    => $data['contact'] ?? '',
            'updated_at' => date('Y-m-d H:i:s')
        ]],
        ['upsert' => true]
    );

    $mongo->executeBulkWrite($namespace, $bulk);
    
    response("success", "Profile updated successfully!");
}
?>