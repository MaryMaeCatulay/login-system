<?php
session_start();
include 'db.php'; 

// CRITICAL: Access check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: index.php");
    exit();
}

// Data fetching...
$total_users = $conn->query("SELECT COUNT(id) AS total FROM users")->fetch_assoc()['total'];
$total_records = $conn->query("SELECT COUNT(emp_id) AS total_records FROM employees")->fetch_assoc()['total_records'];
$disabled_accounts = $conn->query("SELECT COUNT(id) AS disabled FROM users WHERE status = 'Disabled'")->fetch_assoc()['disabled'];
$blocked_accounts = $conn->query("SELECT COUNT(id) AS locked FROM users WHERE status = 'Locked'")->fetch_assoc()['locked'];

// Activity Log Data
$logs = $conn->query("SELECT log_id, timestamp, user_fullname, role, action, description FROM activity_logs ORDER BY timestamp DESC LIMIT 7");

// User Management Data
$all_users = $conn->query("SELECT id, username, fullname, email, role, status, permissions FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard & User Management</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* NEW ADMIN DESIGN */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #e9ecef; }
        .sidebar { width: 220px; height: 100vh; background-color: #1d406a; color: white; float: left; padding-top: 20px; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2); }
        .sidebar h2 { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #3d6a99; padding-bottom: 15px; }
        .sidebar a { display: flex; align-items: center; padding: 12px 20px; text-decoration: none; color: #c4d7eb; border-left: 3px solid transparent; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a:focus { background-color: #3d6a99; color: white; border-left: 3px solid #007bff; }
        .sidebar a i { margin-right: 10px; }
        .content { margin-left: 240px; padding: 30px; }
        h2 { color: #1d406a; margin-top: 0; border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        .cards-container { display: flex; gap: 20px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); flex: 1; text-align: center; border-left: 5px solid #007bff; }
        .card:nth-child(2) { border-left-color: #28a745; }
        .card:nth-child(3) { border-left-color: #dc3545; }
        .card:nth-child(4) { border-left-color: #ffc107; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: left; font-size: 14px; }
        th { background-color: #f8f9fa; color: #495057; font-weight: 600; }
        .btn-action { padding: 8px 12px; cursor: pointer; border-radius: 5px; border: none; margin-right: 5px; font-size: 13px; transition: background-color 0.3s; }
        .btn-reset { background-color: #007bff; color: white; }
        .btn-reset:hover { background-color: #0056b3; }
        .btn-disable { background-color: #dc3545; color: white; }
        .btn-disable:hover { background-color: #c82333; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-edit:hover { background-color: #e0a800; }
        .btn-add { background-color: #28a745; color: white; padding: 10px 15px; margin-bottom: 10px; display: inline-block; text-decoration: none; border-radius: 5px; }
        
        /* SweetAlert Form Styles */
        #userForm input[type="text"], #userForm input[type="email"], #userForm select { border-radius: 5px; }
        .toggle-password-sa { position: absolute; right: 10px; top: 10px; cursor: pointer; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fas fa-crown"></i> Admin Panel</h2>
        <a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard Overview</a>
        <a href="#user-management"><i class="fas fa-users-cog"></i> User Management</a>
        <a href="employee_records.php"><i class="fas fa-database"></i> Employee Records</a>
        <a href="change_password.php"><i class="fas fa-key"></i> Change Password</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <h2>Dashboard Overview (Welcome, <?php echo $_SESSION['fullname']; ?>!)</h2>
        
        <div class="cards-container">
            <div class="card">TOTAL USER: **<?php echo $total_users; ?>**</div>
            <div class="card">EMPLOYEE RECORDS: **<?php echo $total_records; ?>**</div>
            <div class="card" style="color: red;">DISABLED ACCOUNTS: **<?php echo $disabled_accounts; ?>**</div>
            <div class="card" style="color: orange;">BLOCKED ACCOUNTS: **<?php echo $blocked_accounts; ?>**</div>
        </div>
        
        <h2 id="user-management"><i class="fas fa-user-shield"></i> User Management</h2>
        <a href="javascript:void(0);" onclick="showAddUserForm()" class="btn-add"><i class="fas fa-plus-circle"></i> ADD NEW USER</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Role</th>
                    <th>Permissions</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $all_users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['username']; ?></td>
                    <td><?php echo $user['fullname']; ?></td>
                    <td><?php echo $user['role']; ?></td>
                    <td><?php echo $user['permissions']; ?></td>
                    <td>**<?php echo $user['status']; ?>**</td>
                    <td>
                        <button class="btn-action btn-edit" onclick="editUser(<?php echo $user['id']; ?>, '<?php echo $user['fullname']; ?>', '<?php echo $user['email']; ?>', '<?php echo $user['role']; ?>', '<?php echo $user['permissions']; ?>')">EDIT</button>
                        <?php if ($user['status'] == 'Locked' || $user['status'] == 'Disabled'): ?>
                             <button class="btn-action btn-reset" onclick="enableUser(<?php echo $user['id']; ?>)">ENABLE</button> 
                        <?php else: ?>
                            <button class="btn-action btn-reset" onclick="resetPassword(<?php echo $user['id']; ?>)">RESET</button>
                            <button class="btn-action btn-disable" onclick="disableUser(<?php echo $user['id']; ?>)">DISABLE</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <h2 id="activity-log"><i class="fas fa-history"></i> Recent Activity</h2>
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Action</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($log = $logs->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('Y-m-d H:i:s', strtotime($log['timestamp'])); ?></td>
                    <td><?php echo $log['user_fullname']; ?></td>
                    <td><?php echo $log['role']; ?></td>
                    <td><?php echo $log['action']; ?></td>
                    <td><?php echo $log['description']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
    
    function generateRandomPassword() {
        const length = 10;
        const chars = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()";
        let password = "Ab1"; 
        for (let i = 3; i < length; i++) {
            password += chars[Math.floor(Math.random() * chars.length)];
        }
        return password.split('').sort(() => 0.5 - Math.random()).join('');
    }

    function showAddUserForm(id = null, fullname = '', email = '', role = 'Regular', permissions = 'View') {
        const isEdit = id !== null;
        let defaultPassword = generateRandomPassword();
        let permissionsArray = permissions.split(',');

        Swal.fire({
            title: isEdit ? 'Update User' : 'Add New User',
            html: `
                <form id="userForm" action="actions.php" method="POST">
                    <input type="hidden" name="user_id" value="${id}">
                    <input type="hidden" name="${isEdit ? 'update_user' : 'add_user'}" value="1">

                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" value="${fullname}" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="${email}" required>

                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="Regular" ${role === 'Regular' ? 'selected' : ''}>Regular</option>
                        <option value="Admin" ${role === 'Admin' ? 'selected' : ''}>Admin</option>
                    </select>
                    
                    <label>Access Permission:</label><br>
                    <input type="checkbox" name="permissions[]" value="Add" ${permissionsArray.includes('Add') ? 'checked' : ''}> Add 
                    <input type="checkbox" name="permissions[]" value="Edit" ${permissionsArray.includes('Edit') ? 'checked' : ''}> Edit 
                    <input type="checkbox" name="permissions[]" value="View" ${permissionsArray.includes('View') ? 'checked' : ''}> View 
                    
                    ${!isEdit ? 
                        `<label for="password">Password (Auto Generated)</label>
                         <div style="position: relative;">
                            <input type="password" id="password_input_sa" name="password" value="${defaultPassword}" readonly required>
                            <span class="toggle-password-sa" onclick="togglePassSA(this)">👁️</span>
                         </div>
                         <button type="button" onclick="document.getElementById('password_input_sa').value = generateRandomPassword();">Generate New</button>
                        ` : ''
                    }
                </form>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: isEdit ? 'Update User' : 'Create User',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                document.getElementById('userForm').submit();
            }
        });
    }

    function togglePassSA(element) {
        const input = document.getElementById('password_input_sa');
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        element.innerHTML = type === 'password' ? '👁️' : '🔒';
    }
    
    function editUser(id, fullname, email, role, permissions) {
        showAddUserForm(id, fullname, email, role, permissions);
    }

    function resetPassword(id) {
        Swal.fire({
            title: 'Are you sure you want to reset this user password?',
            text: "A new strong password will be generated.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "actions.php?action=reset&id=" + id;
            }
        })
    }

    function disableUser(id) {
        Swal.fire({
            title: 'Are you sure you want to disable this user?',
            text: "They will not be able to log in.",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "actions.php?action=disable&id=" + id;
            }
        })
    }
    
    function enableUser(id) {
        Swal.fire({
            title: 'Are you sure you want to enable this account?',
            text: "This will set the account status back to Active and reset failed attempts.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'OK',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "actions.php?action=enable&id=" + id;
            }
        })
    }
    </script>
</body>
</html>