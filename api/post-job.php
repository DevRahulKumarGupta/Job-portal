<?php
include '../config/database.php';

if (!is_logged_in() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request');
}

$title = sanitize($_POST['title'] ?? '');
$description = sanitize($_POST['description'] ?? '');
$required_skills = sanitize($_POST['required_skills'] ?? '');
$salary = sanitize($_POST['salary'] ?? '');
$location = sanitize($_POST['location'] ?? '');
$job_type = sanitize($_POST['job_type'] ?? '');

if (!$title || strlen($title) < 5 || strlen($title) > 150) {
    json_response(false, 'Invalid title');
}

if (!$description || strlen($description) < 20 || strlen($description) > 500) {
    json_response(false, 'Invalid description');
}

if (!$required_skills) {
    json_response(false, 'Skills required');
}

if (!$location) {
    json_response(false, 'Location required');
}

if (!in_array($job_type, ['Full-time', 'Part-time', 'Contract', 'Internship'])) {
    json_response(false, 'Invalid job type');
}

$stmt = $conn->prepare("INSERT INTO jobs (user_id, title, description, required_skills, salary, location, job_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss", $_SESSION['user_id'], $title, $description, $required_skills, $salary, $location, $job_type);

if ($stmt->execute()) {
    json_response(true, 'Job posted successfully');
} else {
    json_response(false, 'Failed to post job');
}
?>