<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$data = json_decode(file_get_contents('php://input'), true);
$job_id = intval($data['job_id'] ?? 0);

if (!$job_id) {
    json_response(false, 'Invalid job ID');
}

$stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
$stmt->bind_param("i", $job_id);

if ($stmt->execute()) {
    json_response(true, 'Job deleted successfully');
} else {
    json_response(false, 'Failed to delete job');
}
?>
