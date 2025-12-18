<?php
if (!session_id()) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'job_portal');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection Failed']));
}

$conn->set_charset("utf8");

// Make $conn global for functions
$GLOBALS['db_conn'] = $conn;

// Security
define('ENCRYPTION_KEY', 'your-secret-key-min-32-chars-long-!@#');

// Functions - Only declare once
if (!function_exists('sanitize')) {
    function sanitize($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }
}

if (!function_exists('validate_email')) {
    function validate_email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}

if (!function_exists('validate_phone')) {
    function validate_phone($phone) {
        return preg_match('/^[0-9]{10,15}$/', preg_replace('/[^0-9]/', '', $phone));
    }
}

if (!function_exists('hash_password')) {
    function hash_password($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}

if (!function_exists('verify_password')) {
    function verify_password($password, $hash) {
        return password_verify($password, $hash);
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in() {
        return isset($_SESSION['user_id']);
    }
}

if (!function_exists('get_current_user')) {
    function get_current_user() {
        global $conn;
        
        if (!is_logged_in()) {
            return null;
        }
        
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        
        if (!$stmt) {
            return null;
        }
        
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
    }
}

if (!function_exists('redirect')) {
    function redirect($path) {
        header("Location: " . $path);
        exit();
    }
}

if (!function_exists('json_response')) {
    function json_response($success, $message, $data = []) {
        header('Content-Type: application/json');
        echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
        exit();
    }
}
?>