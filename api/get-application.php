<?php
include '../config/database.php';

if (!is_logged_in() || $_SESSION['role'] !== 'admin') {
    json_response(false, 'Unauthorized');
}

$app_id = intval($_GET['id'] ?? 0);

if (!$app_id) {
    json_response(false, 'Invalid application ID');
}

$stmt = $conn->prepare("SELECT a.*, j.title, u.name, u.email FROM applications a 
                        JOIN jobs j ON a.job_id = j.id 
                        JOIN users u ON a.user_id = u.id 
                        WHERE a.id = ?");
$stmt->bind_param("i", $app_id);
$stmt->execute();
$app = $stmt->get_result()->fetch_assoc();

if ($app) {
    json_response(true, 'Application found', $app);
} else {
    json_response(false, 'Application not found');
}
?>