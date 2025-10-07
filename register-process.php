<?php

session_start();
require 'database-config.php';

// Initialize variables
$errors = array();
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = ($_POST['name']);
    $email = ($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['repassword'];
    $phone = ($_POST['phone'] ?? '');
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Check if user already exists
    if (empty($errors)) {
            
            // Check for existing username or email
            $chk = $conn->prepare('SELECT 1 FROM users WHERE name=? OR email=? LIMIT 1');
            $chk->bind_param('ss', $name, $email);
            $chk->execute();
            
            if ($chk->get_result()->num_rows > 0) {
                $errors[] = "Username or email already exists";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $phone_digits = preg_replace('/\D+/', '', (string)($phone ?? ''));
                $ins = $conn->prepare('INSERT INTO users (name,email,password,phone,is_admin) VALUES (?,?,?,?,0)');
                $ins->bind_param('sssi', $name, $email, $hashed_password, $phone_digits);
                $ins->execute();
                header('Location: login.php?registered=1'); exit();
            }   
    }
}

// Store errors in session for display
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: signup.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Status</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f8f8; }
        .container { max-width: 400px; margin: 60px auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px #ccc; }
        .alert { padding: 12px; margin-bottom: 16px; border-radius: 4px; }
        .alert-success { background: #e6ffed; color: #256029; border: 1px solid #b7eb8f; }
        .alert-danger { background: #fff1f0; color: #a8071a; border: 1px solid #ffa39e; }
        .btn { display: inline-block; padding: 8px 16px; border: none; border-radius: 4px; text-decoration: none; margin-top: 8px; }
        .btn-primary { background: #1890ff; color: #fff; }
        .btn-secondary { background: #aaa; color: #fff; }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
            </div>
            <a href="login.php" class="btn btn-primary">Go to Login</a>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul style="margin:0; padding-left:18px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <a href="signup.html" class="btn btn-secondary">Back to Registration</a>
        <?php endif; ?>
    </div>
</body>
</html>