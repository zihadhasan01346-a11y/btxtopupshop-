<?php
require 'bootstrap.php';
if (current_user()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 check_csrf();
 $email = strtolower(trim($_POST['email'] ?? ''));
 $q = db()->prepare('SELECT * FROM users WHERE email=?'); $q->execute([$email]); $u = $q->fetch();
 if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
  session_regenerate_id(true);
  $_SESSION['user'] = ['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
  header('Location: index.php'); exit;
 }
 $error = 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।';
}
page_start('Login');
?>
<div class="panel narrow"><h1>Login</h1><?php if($error) echo '<p class="error">'.e($error).'</p>';?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>">
<label>ইমেইল</label><input name="email" type="email" required>
<label>পাসওয়ার্ড</label><input name="password" type="password" required>
<button class="btn">Login</button></form></div><?php page_end(); ?>
