<?php
include '../config/database.php';

if (empty($_SESSION['user_id'])) {
    json_response(false, 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$data = json_decode(file_get_contents('php://input'), true);
$app_id = intval($data['app_id'] ?? 0);
$status = sanitize($data['status'] ?? '');

if (!$app_id || !in_array($status, ['pending', 'reviewed', 'accepted', 'rejected'])) {
    json_response(false, 'Invalid data');
}

// Verify that the application belongs to a job posted by this user
$verify_stmt = $conn->prepare("
    SELECT a.id FROM applications a 
    JOIN jobs j ON a.job_id = j.id 
    WHERE a.id = ? AND j.user_id = ?
");

if (!$verify_stmt) {
    json_response(false, 'Database error');
}

$verify_stmt->bind_param("ii", $app_id, $_SESSION['user_id']);
$verify_stmt->execute();
$result = $verify_stmt->get_result();

if ($result->num_rows === 0) {
    json_response(false, 'You do not have permission to update this application');
}

// Update the application status
$update_stmt = $conn->prepare("UPDATE applications SET status = ? WHERE id = ?");

if (!$update_stmt) {
    json_response(false, 'Database error');
}

$update_stmt->bind_param("si", $status, $app_id);

if ($update_stmt->execute()) {
    json_response(true, 'Application status updated successfully');
} else {
    json_response(false, 'Failed to update application status');
}
?>