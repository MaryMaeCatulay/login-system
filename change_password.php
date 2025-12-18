<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$msg = "";
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $user = $conn->query("SELECT password, fullname, role FROM users WHERE id = $user_id")->fetch_assoc();
    
    if ($current_password !== $user['password']) { 
        $msg = "Incorrect current password.";
    } 
    elseif ($new_password !== $confirm_password) {
        $msg = "New password and Confirm password do not match.";
    } 
    // Password Requirements: at least 8 chars, 1 uppercase, 1 lowercase, 1 number
    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $new_password)) {
        $msg = "Password must be at least 8 characters, contain 1 uppercase, 1 lowercase, and 1 number.";
    }
    else {
        // Update Password
        $conn->query("UPDATE users SET password = '$new_password' WHERE id = $user_id");
        
        $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                     VALUES ('".$user['fullname']."', '".$user['role']."', 'Change Password', 'Successfully changed password')");

        session_destroy();
        header("Location: index.php");
        exit();
    }
}

$theme_color = ($user_role == 'Admin' ? '#1d406a' : '#007bff');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* NEW PASSWORD DESIGN */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #e9ecef; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .password-form-container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); width: 450px; border-top: 5px solid <?php echo $theme_color; ?>; }
        h2 { color: <?php echo $theme_color; ?>; text-align: center; margin-bottom: 25px; }
        input[type="password"] { width: 100%; padding: 12px; margin: 8px 0; display: inline-block; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
        button { background-color: #ffc107; color: black; padding: 14px 20px; margin: 15px 0 0; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 17px; transition: background-color 0.3s; }
        button:hover { background-color: #e0a800; }
        .cancel-link { display: block; text-align: center; margin-top: 15px; color: #6c757d; text-decoration: none; font-weight: bold; }
        .requirements { font-size: 0.9em; color: #555; margin-top: 15px; border: 1px dashed #ccc; padding: 15px; border-radius: 6px; background-color: #f9f9f9; }
        .requirements ul { margin: 5px 0 0; padding-left: 20px; }
        label { font-weight: 600; color: #333; }
        p { text-align: center; }

        /* Password Strength Styles */
        #password-strength { font-weight: bold; margin-top: 5px; font-size: 0.9em; }
        .weak { color: #dc3545; }
        .medium { color: #ffc107; }
        .strong { color: #28a745; }
    </style>
</head>
<body>
    <div class="password-form-container">
        <h2><i class="fas fa-lock"></i> Change Password</h2>
        <form method="POST">
            <p style="color:red; font-weight: bold;"><?php echo $msg; ?></p>
            
            <label>Current Password</label>
            <input type="password" name="current_password" required>
            
            <label>New Password</label>
            <input type="password" name="new_password" id="new_password_input" required>
            <span id="password-strength"></span>
            
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
            
            <div class="requirements">
                <h4>Password Requirements:</h4>
                <ul>
                    <li>At least 8 characters</li>
                    <li>1 Uppercase Letter (A-Z)</li>
                    <li>1 Lowercase Letter (a-z)</li>
                    <li>1 Number (0-9)</li>
                </ul>
            </div>
            
            <button type="submit" name="change_password"><i class="fas fa-sync-alt"></i> CHANGE PASSWORD</button>
            <a href="<?php echo ($user_role == 'Admin' ? 'admin_dashboard.php' : 'employee_portal.php'); ?>" class="cancel-link">Cancel</a>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const newPassInput = document.getElementById('new_password_input');
        const strengthIndicator = document.getElementById('password-strength');

        function checkPasswordStrength(password) {
            let strength = 0;
            const status = { text: '', class: '' };

            if (password.length >= 8) strength++; // Length
            if (password.match(/[A-Z]/)) strength++; // Uppercase
            if (password.match(/[a-z]/)) strength++; // Lowercase
            if (password.match(/\d/)) strength++; // Number
            if (password.match(/[^A-Za-z0-9]/)) strength++; // Special Character (Bonus)

            if (password.length === 0) {
                status.text = '';
            } else if (strength <= 2) {
                status.text = 'WEAK';
                status.class = 'weak';
            } else if (strength === 3 || strength === 4) {
                status.text = 'MEDIUM';
                status.class = 'medium';
            } else if (strength >= 5) {
                status.text = 'STRONG';
                status.class = 'strong';
            }
            return status;
        }

        newPassInput.addEventListener('input', function() {
            const result = checkPasswordStrength(this.value);
            strengthIndicator.textContent = 'Strength: ' + result.text;
            strengthIndicator.className = result.class;
        });
    });
    </script>
</body>
</html>