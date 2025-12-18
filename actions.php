<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    // Only Admin can access these actions directly
    // This is necessary because some actions like delete_employee are called via URL
    if (isset($_GET['action']) && $_GET['action'] == 'delete_employee') {
        // Allow if action is delete, but redirect to index if not Admin
        header("Location: index.php");
        exit();
    }
    // For other actions, redirect to index
    if (!isset($_POST['save_employee'])) { // Allow save_employee if user has permission
         header("Location: index.php");
         exit();
    }
}

$admin_fullname = $_SESSION['fullname'] ?? 'SYSTEM';
$redirect_page = "admin_dashboard.php"; 

// --- 1. USER MANAGEMENT ACTIONS (RESET/DISABLE/ENABLE) ---
if (isset($_GET['action']) && isset($_GET['id']) && $_SESSION['role'] == 'Admin') {
    $action = $_GET['action'];
    $user_id = (int)$_GET['id'];
    
    $target_user_info = $conn->query("SELECT username, fullname, role FROM users WHERE id = $user_id")->fetch_assoc();

    if ($target_user_info) {
        $target_username = $target_user_info['username'];
        $log_desc = "";

        switch ($action) {
            case 'reset':
                $new_password_plain = generate_strong_password(); 
                $conn->query("UPDATE users SET password = '$new_password_plain', failed_attempts = 0, status = 'Active' WHERE id = $user_id");
                $log_desc = "Reset password for user: $target_username. (New Password: $new_password_plain)"; 
                break;
            case 'disable':
                $conn->query("UPDATE users SET status = 'Disabled' WHERE id = $user_id");
                $log_desc = "Disabled account for user: $target_username";
                break;
            case 'enable':
                $conn->query("UPDATE users SET status = 'Active', failed_attempts = 0 WHERE id = $user_id");
                $log_desc = "Enabled account for user: $target_username (Reset from Locked/Disabled)";
                break;
        }
        
        if (!empty($log_desc)) {
             $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                           VALUES ('$admin_fullname', 'Admin', '".ucfirst($action)." User', '$log_desc')");
        }
    }
    
    header("Location: $redirect_page");
    exit();
}

// --- 2. ADD NEW USER (FORM SUBMISSION) ---
if (isset($_POST['add_user']) && $_SESSION['role'] == 'Admin') {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $conn->real_escape_string($_POST['role']);
    
    $username_base = strtolower(explode(' ', $fullname)[0]);
    $username = $username_base . rand(10, 99); 
    
    $password = $conn->real_escape_string($_POST['password']);
    
    $permissions = $conn->real_escape_string(implode(',', $_POST['permissions']));

    $sql = "INSERT INTO users (fullname, email, username, password, role, permissions) 
            VALUES ('$fullname', '$email', '$username', '$password', '$role', '$permissions')";

    if ($conn->query($sql)) {
        $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                     VALUES ('$admin_fullname', 'Admin', 'Add User', 'Added new user: $username')");
        header("Location: admin_dashboard.php?status=user_added");
        exit();
    } else {
        echo "ERROR adding user: " . $conn->error;
        exit();
    }
}

// --- 3. EDIT USER (FORM SUBMISSION) ---
if (isset($_POST['update_user']) && $_SESSION['role'] == 'Admin') {
    $user_id = (int)$_POST['user_id'];
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $conn->real_escape_string($_POST['role']);
    $permissions = $conn->real_escape_string(implode(',', $_POST['permissions']));

    $sql = "UPDATE users SET 
            fullname = '$fullname', 
            email = '$email', 
            role = '$role', 
            permissions = '$permissions' 
            WHERE id = $user_id";

    if ($conn->query($sql)) {
        $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                     VALUES ('$admin_fullname', 'Admin', 'Edit User', 'Updated user ID: $user_id')");
        header("Location: admin_dashboard.php?status=user_updated");
        exit();
    } else {
        echo "ERROR updating user: " . $conn->error;
        exit();
    }
}

// --- 4. ADD/EDIT EMPLOYEE RECORD ---
if (isset($_POST['save_employee']) && in_array('Edit', $_SESSION['permissions']) || in_array('Add', $_SESSION['permissions']) ) {
    $emp_id = (int)$_POST['emp_id']; 
    $employee_number = $conn->real_escape_string($_POST['employee_number']);
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $department = $conn->real_escape_string($_POST['department']);
    $position = $conn->real_escape_string($_POST['position']);
    $hired_date = $conn->real_escape_string($_POST['hired_date']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $address = $conn->real_escape_string($_POST['address']);
    
    if ($emp_id > 0) {
        // EDIT RECORD
        $sql = "UPDATE employees SET 
                employee_number = '$employee_number', 
                fullname = '$fullname', 
                department = '$department', 
                position = '$position', 
                hired_date = '$hired_date', 
                contact = '$contact', 
                address = '$address' 
                WHERE emp_id = $emp_id";
        $action_type = "Edit Employee";
        $action_desc = "Edited employee record: $fullname ($employee_number)";

    } else {
        // ADD NEW RECORD
        $sql = "INSERT INTO employees (employee_number, fullname, department, position, hired_date, contact, address) 
                VALUES ('$employee_number', '$fullname', '$department', '$position', '$hired_date', '$contact', '$address')";
        $action_type = "Add Employee";
        $action_desc = "Added new employee record: $fullname ($employee_number)";
    }

    if ($conn->query($sql)) {
        $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                     VALUES ('$admin_fullname', '".$_SESSION['role']."', '$action_type', '$action_desc')");
        header("Location: employee_records.php?status=success");
        exit();
    } else {
        echo "ERROR saving employee record: " . $conn->error;
        exit();
    }
}

// --- 5. DELETE EMPLOYEE RECORD ---
if (isset($_GET['action']) && $_GET['action'] == 'delete_employee' && isset($_GET['id']) && $_SESSION['role'] == 'Admin' && in_array('Delete', $_SESSION['permissions'])) {
    $emp_id = (int)$_GET['id'];
    
    // Fetch employee name for logging
    $emp_info = $conn->query("SELECT fullname, employee_number FROM employees WHERE emp_id = $emp_id")->fetch_assoc();
    
    if ($emp_info) {
        $sql = "DELETE FROM employees WHERE emp_id = $emp_id";
        
        if ($conn->query($sql)) {
            $action_desc = "Deleted employee record: " . $emp_info['fullname'] . " (" . $emp_info['employee_number'] . ")";
            $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                         VALUES ('$admin_fullname', 'Admin', 'Delete Employee', '$action_desc')");
            header("Location: employee_records.php?status=deleted");
            exit();
        } else {
            echo "ERROR deleting record: " . $conn->error;
            exit();
        }
    }
}

header("Location: admin_dashboard.php");
exit();
?>