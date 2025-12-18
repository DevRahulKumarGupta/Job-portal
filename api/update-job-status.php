<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$data = json_decode(file_get_contents('php://input'), true);
$job_id = intval($data['job_id'] ?? 0);
$status = sanitize($data['status'] ?? '');

if (!$job_id || !in_array($status, ['active', 'inactive', 'closed'])) {
    json_response(false, 'Invalid data');
}

$stmt = $conn->prepare("UPDATE jobs SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $job_id);

if ($stmt->execute()) {
    json_response(true, 'Job status updated');
} else {
    json_response(false, 'Failed to update job');
}
?>