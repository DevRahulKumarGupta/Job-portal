<?php
include '../config/database.php';

// Debug info
echo "<pre>";
echo "Session ID: " . session_id() . "<br>";
echo "Is Logged In: " . (is_logged_in() ? 'YES' : 'NO') . "<br>";
echo "Session User ID: " . ($_SESSION['user_id'] ?? 'NOT SET') . "<br>";
echo "All SESSION vars: " . print_r($_SESSION, true) . "<br>";

if (is_logged_in()) {
    $user = get_current_user();
    echo "User Data: " . print_r($user, true) . "<br>";
} else {
    echo "Not logged in, redirecting...<br>";
    redirect('../login.php');
}
echo "</pre>";
?>