<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_role = $_SESSION['role'];
$permissions = $_SESSION['permissions'];

// Search Logic
$search_query = "";
$search_condition = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = $conn->real_escape_string($_GET['search']);
    $search_condition = " WHERE employee_number LIKE '%$search_query%' OR fullname LIKE '%$search_query%' OR department LIKE '%$search_query%' OR position LIKE '%$search_query%'";
}

$employee_data_query = "SELECT * FROM employees" . $search_condition . " ORDER BY employee_number ASC";
$employee_data = $conn->query($employee_data_query);


$edit_mode = false;
$record = null;
$form_title = "Add New Employee Record";

// Check if user is trying to edit/add without permission
$can_edit = in_array('Edit', $permissions);
$can_add = in_array('Add', $permissions);

if (isset($_GET['edit_id']) && $can_edit) {
    $edit_mode = true;
    $emp_id = (int)$_GET['edit_id'];
    $record = $conn->query("SELECT * FROM employees WHERE emp_id = $emp_id")->fetch_assoc();
    $form_title = "Edit Employee Record: " . $record['fullname'];
} elseif (isset($_GET['add']) && !$can_add) {
    header("Location: employee_records.php");
    exit();
}

$msg = "";
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $msg = "Record saved successfully!";
    } elseif ($_GET['status'] == 'deleted') {
        $msg = "Record deleted successfully!";
    }
}

$sidebar_bg = ($user_role == 'Admin' ? '#1d406a' : '#f0f0f0');
$sidebar_color = ($user_role == 'Admin' ? 'white' : '#333');
$link_color = ($user_role == 'Admin' ? '#c4d7eb' : '#495057');
$link_hover_bg = ($user_role == 'Admin' ? '#3d6a99' : '#e9ecef');
$link_active_color = ($user_role == 'Admin' ? '#007bff' : '#007bff');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Employee Records</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* NEW RECORD PAGE DESIGN */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f8f9fa; }
        
        /* SIDEBAR (Dynamic based on Role) */
        .sidebar { width: 220px; height: 100vh; background-color: <?php echo $sidebar_bg; ?>; color: <?php echo $sidebar_color; ?>; float: left; padding-top: 20px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1); }
        .sidebar h2 { text-align: center; margin-bottom: 30px; border-bottom: 1px solid <?php echo ($user_role == 'Admin' ? '#3d6a99' : '#ddd'); ?>; padding-bottom: 15px; color: <?php echo ($user_role == 'Admin' ? 'white' : '#007bff'); ?>; }
        .sidebar a { display: flex; align-items: center; padding: 12px 20px; text-decoration: none; color: <?php echo $link_color; ?>; border-left: 3px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a:focus { background-color: <?php echo $link_hover_bg; ?>; color: <?php echo $link_active_color; ?>; border-left: 3px solid <?php echo $link_active_color; ?>; }
        .sidebar a i { margin-right: 10px; }
        
        .content { margin-left: 240px; padding: 30px; }
        h1 { color: #1d406a; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: left; font-size: 14px; }
        th { background-color: #f8f9fa; color: #495057; font-weight: 600; }
        
        .btn-action { padding: 8px 12px; cursor: pointer; border-radius: 5px; border: none; margin-right: 5px; font-size: 13px; transition: background-color 0.3s; }
        .btn-view { background-color: #17a2b8; color: white; }
        .btn-view:hover { background-color: #138496; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-edit:hover { background-color: #e0a800; }
        .btn-delete { background-color: #dc3545; color: white; } 
        .btn-delete:hover { background-color: #c82333; } 
        .btn-add-rec { background-color: #28a745; color: white; padding: 10px 15px; display: inline-block; text-decoration: none; margin-bottom: 10px; border-radius: 5px; }
        
        .record-form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); max-width: 600px; margin-bottom: 20px; border-top: 4px solid #007bff; }
        .record-form-container input[type="text"], .record-form-container input[type="date"], .record-form-container textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .record-form-container button { padding: 10px 20px; margin-top: 10px; border: none; border-radius: 4px; cursor: pointer; transition: background-color 0.3s; }
        .btn-save { background-color: #007bff; color: white; }
        .btn-save:hover { background-color: #0056b3; }
        .btn-cancel { background-color: #6c757d; color: white; padding: 10px 20px; border-radius: 4px; text-decoration: none; margin-left: 10px; }
        .btn-cancel:hover { background-color: #5a6268; }

        .search-container { margin-bottom: 15px; display: flex; gap: 10px; }
        .search-container input[type="text"] { flex-grow: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .search-container button { padding: 10px 15px; background-color: #1d406a; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .search-container a { padding: 10px 15px; display: flex; align-items: center; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fas fa-desktop"></i> <?php echo $user_role; ?> Portal</h2>
        <a href="<?php echo ($user_role == 'Admin' ? 'admin_dashboard.php' : 'employee_portal.php'); ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="employee_records.php"><i class="fas fa-database"></i> Employee Records</a>
        <a href="change_password.php"><i class="fas fa-key"></i> Change Password</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h1><i class="fas fa-users"></i> Employee Records Management</h1>

        <?php if (!empty($msg)): ?>
            <p style="color: green; font-weight: bold; padding: 10px; background-color: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px;"><?php echo $msg; ?></p>
        <?php endif; ?>

        <?php if ($edit_mode || (isset($_GET['add']) && $can_add)): ?>
            <div class="record-form-container">
                <h3><i class="fas fa-edit"></i> <?php echo $form_title; ?></h3>
                <form action="actions.php" method="POST">
                    <input type="hidden" name="emp_id" value="<?php echo $record['emp_id'] ?? 0; ?>">
                    <input type="hidden" name="save_employee" value="1">

                    <label>Employee Number</label>
                    <input type="text" name="employee_number" value="<?php echo $record['employee_number'] ?? ''; ?>" required>

                    <label>Full Name</label>
                    <input type="text" name="fullname" value="<?php echo $record['fullname'] ?? ''; ?>" required>

                    <label>Department</label>
                    <input type="text" name="department" value="<?php echo $record['department'] ?? ''; ?>" required>

                    <label>Position</label>
                    <input type="text" name="position" value="<?php echo $record['position'] ?? ''; ?>" required>

                    <label>Hired Date</label>
                    <input type="date" name="hired_date" value="<?php echo $record['hired_date'] ?? ''; ?>" required>

                    <label>Contact Number</label>
                    <input type="text" name="contact" value="<?php echo $record['contact'] ?? ''; ?>">
                    
                    <label>Address</label>
                    <textarea name="address"><?php echo $record['address'] ?? ''; ?></textarea>

                    <button type="submit" class="btn-save"><i class="fas fa-save"></i> SAVE RECORD</button>
                    <a href="employee_records.php" class="btn-cancel"><i class="fas fa-times"></i> CANCEL</a>
                </form>
            </div>

        <?php else: ?>
            <?php if ($can_add): ?>
                <a href="employee_records.php?add=true" class="btn-add-rec"><i class="fas fa-user-plus"></i> ADD EMPLOYEE RECORD</a>
            <?php endif; ?>

            <div class="search-container">
                <form method="GET" action="employee_records.php" style="display: flex; gap: 10px; width: 100%;">
                    <input type="text" name="search" placeholder="Search by Name, ID, or Dept..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit"><i class="fas fa-search"></i> SEARCH</button>
                    <?php if (!empty($search_query)): ?>
                        <a href="employee_records.php" class="btn-cancel" style="padding: 10px 15px; text-decoration: none;"><i class="fas fa-redo"></i> Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Employee No.</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Hired Date</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($employee_data->num_rows > 0):
                        while ($emp = $employee_data->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $emp['employee_number']; ?></td>
                        <td><?php echo $emp['fullname']; ?></td>
                        <td><?php echo $emp['department']; ?></td>
                        <td><?php echo $emp['position']; ?></td>
                        <td><?php echo $emp['hired_date']; ?></td>
                        <td><?php echo $emp['contact']; ?></td>
                        <td>
                            <button class="btn-action btn-view" onclick="viewRecord(<?php echo htmlspecialchars(json_encode($emp)); ?>)"><i class="fas fa-eye"></i> VIEW</button>
                            <?php if ($can_edit): ?>
                                <a href="employee_records.php?edit_id=<?php echo $emp['emp_id']; ?>" class="btn-action btn-edit"><i class="fas fa-pen"></i> EDIT</a>
                            <?php endif; ?>
                            <?php if ($user_role == 'Admin' && in_array('Delete', $permissions)): ?>
                                <button class="btn-action btn-delete" onclick="deleteRecord(<?php echo $emp['emp_id']; ?>, '<?php echo $emp['fullname']; ?>')"><i class="fas fa-trash"></i> DELETE</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; 
                    else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No records found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>

    <script>
    function viewRecord(record) {
        Swal.fire({
            title: 'Employee Details: ' + record.fullname,
            html: `
                <p><strong>Employee Number:</strong> ${record.employee_number}</p>
                <p><strong>Department:</strong> ${record.department}</p>
                <p><strong>Position:</strong> ${record.position}</p>
                <p><strong>Hired Date:</strong> ${record.hired_date}</p>
                <p><strong>Contact:</strong> ${record.contact}</p>
                <p><strong>Address:</strong> ${record.address}</p>
            `,
            confirmButtonText: 'Close'
        });
    }

    function deleteRecord(id, fullname) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to delete the record for " + fullname + ". This cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "actions.php?action=delete_employee&id=" + id;
            }
        })
    }
    </script>
</body>
</html>