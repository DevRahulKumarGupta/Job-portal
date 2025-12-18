<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$job_id = intval($_POST['job_id'] ?? 0);
$title = sanitize($_POST['title'] ?? '');
$description = sanitize($_POST['description'] ?? '');
$skills = sanitize($_POST['required_skills'] ?? '');
$salary = sanitize($_POST['salary'] ?? '');
$location = sanitize($_POST['location'] ?? '');
$job_type = sanitize($_POST['job_type'] ?? '');

if (!$job_id || !$title || !$description || !$skills || !$location) {
    json_response(false, 'Invalid data');
}

$stmt = $conn->prepare("UPDATE jobs SET title = ?, description = ?, required_skills = ?, salary = ?, location = ?, job_type = ? WHERE id = ?");
$stmt->bind_param("ssssssi", $title, $description, $skills, $salary, $location, $job_type, $job_id);

if ($stmt->execute()) {
    json_response(true, 'Job updated successfully');
} else {
    json_response(false, 'Failed to update job');
}
?>