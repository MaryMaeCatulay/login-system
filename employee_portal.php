<?php
session_start();
include 'db.php'; 

// CRITICAL: Access check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Regular') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];
$permissions = $_SESSION['permissions'];

$sql_info = "SELECT 
                u.role, 
                e.employee_number, 
                e.position, 
                e.department, 
                e.hired_date 
             FROM users u 
             LEFT JOIN employees e ON u.fullname = e.fullname 
             WHERE u.id = $user_id";

$user_info = $conn->query($sql_info)->fetch_assoc();

$emp_number = $user_info['employee_number'] ?? 'N/A';
$position = $user_info['position'] ?? 'N/A';
$department = $user_info['department'] ?? 'N/A';
$hired_date = $user_info['hired_date'] ?? 'N/A';

$total_employee_records = $conn->query("SELECT COUNT(emp_id) AS total_records FROM employees")->fetch_assoc()['total_records'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Employee Portal Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* NEW REGULAR USER DESIGN */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f8f9fa; }
        .sidebar { width: 220px; height: 100vh; background-color: #f0f0f0; color: #333; float: left; padding-top: 20px; box-shadow: 1px 0 5px rgba(0, 0, 0, 0.1); }
        .sidebar h2 { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 15px; color: #007bff; }
        .sidebar a { display: flex; align-items: center; padding: 12px 20px; text-decoration: none; color: #495057; border-left: 3px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a:focus { background-color: #e9ecef; color: #007bff; border-left: 3px solid #007bff; }
        .sidebar a i { margin-right: 10px; }
        .content { margin-left: 240px; padding: 30px; }
        h1 { color: #1d406a; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        .info-card-container { display: flex; gap: 20px; margin-top: 20px; }
        .info-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); flex: 1; border-top: 4px solid #007bff; }
        .info-card h3 { color: #007bff; border-bottom: 1px solid #eee; padding-bottom: 8px; margin-top: 0; }
        .info-card p { margin: 5px 0; }
        .quick-actions a { display: inline-block; padding: 10px 15px; margin-right: 10px; margin-top: 15px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; transition: background-color 0.3s; }
        .quick-actions a:hover { background-color: #1e7e34; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fas fa-user-circle"></i> Employee Portal</h2>
        <a href="employee_portal.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="employee_records.php"><i class="fas fa-database"></i> Employee Records</a>
        <a href="change_password.php"><i class="fas fa-key"></i> Change Password</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h1>Welcome, **<?php echo $fullname; ?>**!</h1>
        
        <div class="info-card-container">
            
            <div class="info-card">
                <h3><i class="fas fa-info-circle"></i> Account Information</h3>
                <p><strong>Full Name:</strong> <?php echo $fullname; ?></p>
                <p><strong>Role:</strong> <?php echo $user_info['role']; ?></p>
                <p><strong>Your Permissions:</strong> **<?php echo implode(', ', $permissions); ?>**</p>
            </div>

            <div class="info-card" style="border-top: 4px solid #ffc107;">
                <h3><i class="fas fa-id-badge"></i> Employee Summary (My Record)</h3>
                <p><strong>Employee Number:</strong> <?php echo $emp_number; ?></p>
                <p><strong>Position:</strong> <?php echo $position; ?></p>
                <p><strong>Department:</strong> <?php echo $department; ?></p>
                <p><strong>Hired Date:</strong> <?php echo $hired_date; ?></p>
            </div>
            
        </div>

        <div class="info-card" style="margin-top: 20px;">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
            <p>Total Employee Records in System: **<?php echo $total_employee_records; ?>**</p>

            <div class="quick-actions">
                <a href="employee_records.php"><i class="fas fa-eye"></i> View Records</a>
                <a href="employee_records.php"><i class="fas fa-search"></i> Browse Records</a>
                <a href="change_password.php" style="background-color: #ffc107; color: black;"><i class="fas fa-unlock-alt"></i> Change Password</a>
            </div>
        </div>

    </div>

</body>
</html>