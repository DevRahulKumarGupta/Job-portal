<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$user_id = intval($_POST['user_id'] ?? 0);
$name = sanitize($_POST['name'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$skills = sanitize($_POST['skills'] ?? '');
$bio = sanitize($_POST['bio'] ?? '');

if (!$user_id || !$name || !$phone || !$skills) {
    json_response(false, 'Invalid data');
}

$stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, skills = ?, bio = ? WHERE id = ? AND role = 'user'");
$stmt->bind_param("ssssi", $name, $phone, $skills, $bio, $user_id);

if ($stmt->execute()) {
    json_response(true, 'User updated successfully');
} else {
    json_response(false, 'Failed to update user');
}
?>