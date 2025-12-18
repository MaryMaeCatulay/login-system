<?php
session_start();
include 'db.php'; 

if (isset($_SESSION['fullname']) && isset($_SESSION['role'])) {
    $fullname = $conn->real_escape_string($_SESSION['fullname']);
    $role = $conn->real_escape_string($_SESSION['role']);
    
    // Log activity
    if (isset($conn) && $conn->ping()) {
        $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                     VALUES ('$fullname', '$role', 'Logout', 'User logged out successfully')");
    }
}

if (isset($conn)) {
    $conn->close();
}

session_unset();
session_destroy();

header("Location: index.php"); // REDIRECT TO LOGIN PAGE AFTER LOGOUT
exit();
?>