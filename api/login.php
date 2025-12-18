<?php
// IMPORTANT: Start session BEFORE any output
if (!session_id()) {
    session_start();
}

include '../config/database.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Invalid request method']));
}

$email = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validate inputs
if (!validate_email($email)) {
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Invalid email format']));
}

if (empty($password)) {
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Password is required']));
}

// Prepare statement to fetch user
$stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email = ?");

if (!$stmt) {
    http_response_code(500);
    die(json_encode(['success' => false, 'message' => 'Database error']));
}

$stmt->bind_param("s", $email);

if (!$stmt->execute()) {
    http_response_code(500);
    die(json_encode(['success' => false, 'message' => 'Query execution failed']));
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    die(json_encode(['success' => false, 'message' => 'Email not found']));
}

$user = $result->fetch_assoc();
$stmt->close();

// Verify password
if (!verify_password($password, $user['password'])) {
    http_response_code(401);
    die(json_encode(['success' => false, 'message' => 'Invalid password']));
}

// Set session variables
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['email'] = $user['email'];

// Verify session was actually set
if (empty($_SESSION['user_id'])) {
    http_response_code(500);
    die(json_encode(['success' => false, 'message' => 'Failed to create session']));
}

// Save session data
session_write_close();

// Determine redirect URL based on role
$redirect = ($user['role'] === 'admin') ? 'admin/dashboard.php' : 'dashboard/profile.php';

// Return success response
header('Content-Type: application/json');
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Login successful',
    'data' => [
        'redirect' => $redirect,
        'user_id' => $user['id'],
        'role' => $user['role']
    ]
]);

exit();
?>