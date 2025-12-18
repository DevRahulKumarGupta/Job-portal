<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$job_id = intval($_GET['id'] ?? 0);

if (!$job_id) {
    json_response(false, 'Invalid job ID');
}

$stmt = $conn->prepare("SELECT j.*, u.name as employer_name FROM jobs j JOIN users u ON j.user_id = u.id WHERE j.id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();

if ($job) {
    json_response(true, 'Job found', $job);
} else {
    json_response(false, 'Job not found');
}
?>