
<?php
include '../config/database.php';

if (!is_logged_in() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request');
}

$job_id = intval($_POST['job_id'] ?? 0);
$cover_letter = sanitize($_POST['cover_letter'] ?? '');

if (!$job_id) {
    json_response(false, 'Invalid job');
}

if (strlen($cover_letter) < 50 || strlen($cover_letter) > 1000) {
    json_response(false, 'Cover letter invalid');
}

$stmt = $conn->prepare("INSERT INTO applications (job_id, user_id, cover_letter) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $job_id, $_SESSION['user_id'], $cover_letter);

if ($stmt->execute()) {
    json_response(true, 'Application submitted successfully');
} else {
    json_response(false, 'Already applied to this job');
}
?>