<?php
require __DIR__.'/database-config.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT name,email,password,is_admin FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['email'] = $u['email'];
        $_SESSION['name']  = $u['name'];
        $_SESSION['is_admin'] = (int)$u['is_admin'];
        header('Location: home.php'); exit;
    }
    http_response_code(401); echo 'Invalid credentials';
}
?>
