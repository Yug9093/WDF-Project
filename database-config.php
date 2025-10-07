<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost','root','', 'ecommerce');  // set real creds
$conn->set_charset('utf8mb4');

// Harden session cookie and start once
ini_set('session.use_strict_mode', 1);
session_set_cookie_params([
  'lifetime'=>0,'path'=>'/','domain'=>'',
  'secure'=>isset($_SERVER['HTTPS']),
  'httponly'=>true,'samesite'=>'Lax'
]);
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Tiny helpers
function is_admin(){ return !empty($_SESSION['is_admin']); }
function require_login(){
  if (empty($_SESSION['email'])) {
    header('Location: login.php'); exit;
  }
}
function next_row_num() {
  static $n = 0;
  $n += 1;
  return $n;
}
?>