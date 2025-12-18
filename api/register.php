<?php
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Invalid request method');
}

$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$skills = sanitize($_POST['skills'] ?? '');
$password = $_POST['password'] ?? '';

// Validation
if (!$name || strlen($name) < 3) {
    json_response(false, 'Invalid name');
}

if (!validate_email($email)) {
    json_response(false, 'Invalid email');
}

if (!validate_phone($phone)) {
    json_response(false, 'Invalid phone');
}

if (!$skills) {
    json_response(false, 'Skills required');
}

if (strlen($password) < 8) {
    json_response(false, 'Password too short');
}

// Check existing email
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    json_response(false, 'Email already registered');
}

// Register user
$hashed = hash_password($password);
$stmt = $conn->prepare("INSERT INTO users (name, email, phone, skills, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $phone, $skills, $hashed);

if ($stmt->execute()) {
    json_response(true, 'Registration successful');
} else {
    json_response(false, 'Registration failed');
}
?>