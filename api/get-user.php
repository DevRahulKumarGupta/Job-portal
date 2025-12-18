<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$user_id = intval($_GET['id'] ?? 0);

if (!$user_id) {
    json_response(false, 'Invalid user ID');
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user) {
    json_response(true, 'User found', $user);
} else {
    json_response(false, 'User not found');
}
?>