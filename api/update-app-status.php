<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$data = json_decode(file_get_contents('php://input'), true);
$app_id = intval($data['app_id'] ?? 0);
$status = sanitize($data['status'] ?? '');

if (!$app_id || !in_array($status, ['pending', 'reviewed', 'accepted', 'rejected'])) {
    json_response(false, 'Invalid data');
}

$stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $app_id);

if ($stmt->execute()) {
    json_response(true, 'Application status updated');
} else {
    json_response(false, 'Failed to update application');
}
?>