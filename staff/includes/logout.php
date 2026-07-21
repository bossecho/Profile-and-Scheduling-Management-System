<?php
session_start(); // Start session to access user ID

include("../../connection.php"); // ✅ Include your DB connection

$userId = $_SESSION["user_id"] ?? null;

if ($userId) {
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];

    // ✅ Log the logout action
    $log_query = "INSERT INTO login_logs (user_id, action, ip_address, user_agent) 
                  VALUES ('$userId', 'logout', '$ip_address', '$user_agent')";
    mysqli_query($conn, $log_query);
}

session_unset();            // Unset all session variables
session_destroy();          // Destroy the session
header("Location: ../../login.php"); // Redirect to login page
exit();                     // Stop script execution
?>