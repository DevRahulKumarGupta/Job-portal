
<?php
include '../config/database.php';

if (!is_logged_in() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request');
}

$name = sanitize($_POST['name'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$skills = sanitize($_POST['skills'] ?? '');
$bio = sanitize($_POST['bio'] ?? '');

if (!$name || strlen($name) < 3) {
    json_response(false, 'Invalid name');
}

if (!validate_phone($phone)) {
    json_response(false, 'Invalid phone');
}

if (!$skills) {
    json_response(false, 'Skills required');
}

$stmt = $conn->prepare("UPDATE users SET name=?, phone=?, skills=?, bio=? WHERE id=?");
$stmt->bind_param("ssssi", $name, $phone, $skills, $bio, $_SESSION['user_id']);

if ($stmt->execute()) {
    json_response(true, 'Profile updated successfully');
} else {
    json_response(false, 'Update failed');
}
?>