<?php
// ... PHP LOGIC DITO (HUWAG PALITAN) ...
session_start();
include 'db.php'; 

$msg = "";
$max_attempts = 3;

if (isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
    
    if ($result) { $result->free(); }

    if ($user) {
        
        // --- ADMIN BYPASS LOGIC ---
        if ($user['role'] == 'Admin') {
            if ($password === $user['password']) {
                $conn->query("UPDATE users SET failed_attempts = 0 WHERE id = " . $user['id']);
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role']; 
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['permissions'] = explode(',', $user['permissions']);
                
                $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                             VALUES ('".$user['fullname']."', '".$user['role']."', 'Login', 'Admin logged in successfully')");
                
                header("Location: admin_dashboard.php"); 
                exit();
            } else {
                $msg = "INVALID USERNAME OR PASSWORD (Admin).";
            }
            
        } 
        
        // --- REGULAR USER LOCKOUT LOGIC ---
        else { 
            
            if ($user['status'] == 'Locked') {
                $msg = "ACCOUNT LOCKED DUE TO MULTIPLE FAILED LOG IN ATTEMPTS.";
            } elseif ($user['status'] == 'Disabled') {
                $msg = "Your account is disabled. Contact Administrator.";
            } else {
                
                if ($password === $user['password']) { 
                    $conn->query("UPDATE users SET failed_attempts = 0 WHERE id = " . $user['id']);
                    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role']; 
                    $_SESSION['fullname'] = $user['fullname'];
                    $_SESSION['permissions'] = explode(',', $user['permissions']);
                    
                    $conn->query("INSERT INTO activity_logs (user_fullname, role, action, description) 
                                 VALUES ('".$user['fullname']."', '".$user['role']."', 'Login', 'User logged in successfully')");
                    
                    header("Location: employee_portal.php"); 
                    exit();

                } else {
                    $attempts = $user['failed_attempts'] + 1;
                    
                    if ($attempts >= $max_attempts) {
                        $conn->query("UPDATE users SET status = 'Locked', failed_attempts = $attempts WHERE id = " . $user['id']);
                        $msg = "ACCOUNT LOCKED DUE TO MULTIPLE FAILED LOG IN ATTEMPTS.";
                    } else {
                        $conn->query("UPDATE users SET failed_attempts = $attempts WHERE id = " . $user['id']);
                        $remaining = $max_attempts - $attempts;
                        $msg = "INVALID USERNAME OR PASSWORD. YOU HAVE $remaining ATTEMPT REMAINING BEFORE YOUR ACCOUNT IS LOCKED.";
                    }
                }
            }
        }
    } else {
        $msg = "INVALID USERNAME OR PASSWORD.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>IAS102 - Log in System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* NEW DESIGN STYLES */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #1d406a, #112a44); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4); width: 380px; }
        h1 { color: #1d406a; text-align: center; margin-bottom: 30px; }
        .password-container { position: relative; }
        input[type="text"], #password_input { width: 100%; padding: 12px; margin: 8px 0; display: inline-block; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 16px; transition: border-color 0.3s; }
        input[type="text"]:focus, #password_input:focus { border-color: #007bff; outline: none; }
        .toggle-password { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #666; padding-top: 25px; }
        button { background-color: #007bff; color: white; padding: 14px 20px; margin: 15px 0 0; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 17px; transition: background-color 0.3s; }
        button:hover { background-color: #0056b3; }
        p { text-transform: uppercase; text-align: center; }
        label { font-weight: bold; color: #333; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1><i class="fas fa-lock" style="margin-right: 10px;"></i> IAS102 Login</h1>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required>
            
            <label>Password</label>
            <div class="password-container">
                <input type="password" name="password" id="password_input" required>
                <i class="far fa-eye toggle-password" id="togglePassword"></i>
            </div>
            
            <button type="submit" name="login">LOG IN</button>
        </form>
        <p style="color:red; margin-top: 15px; font-weight: bold;"><?php echo $msg; ?></p>
    </div>
    <script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#password_input');
    togglePassword.addEventListener('click', function (e) {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
    </script>
</body>
</html>