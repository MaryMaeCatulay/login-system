<?php
// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ias_final_db"; // FINAL DATABASE NAME! 

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Security Functions 
function hash_password($password) {
    return $password; 
}
function generate_strong_password($length = 12) {
    $chars = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()";
    $password = "Ab1"; 
    for ($i = 3; $i < $length; $i++) {
        $password .= $chars[rand(0, strlen($chars) - 1)];
    }
    return str_shuffle($password);
}
?>