<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = intval($data['user_id'] ?? 0);

if (!$user_id) {
    json_response(false, 'Invalid user ID');
}

$stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    json_response(true, 'User deleted successfully');
} else {
    json_response(false, 'Failed to delete user');
}
?>