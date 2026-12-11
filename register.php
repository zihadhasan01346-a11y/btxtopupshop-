<?php
require 'bootstrap.php';
if (current_user()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 check_csrf();
 $name = trim($_POST['name'] ?? '');
 $email = strtolower(trim($_POST['email'] ?? ''));
 $password = $_POST['password'] ?? '';
 if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
  $error = 'নাম ও সঠিক ইমেইল দিন; পাসওয়ার্ড কমপক্ষে ১০ অক্ষরের করুন।';
 } else {
  try {
   $q = db()->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)');
   $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
   flash('অ্যাকাউন্ট তৈরি হয়েছে। এখন লগইন করুন।'); header('Location: login.php'); exit;
  } catch (PDOException $ex) { $error = 'এই ইমেইলটি আগে ব্যবহার করা হয়েছে।'; }
 }
}
page_start('Register');
?>
<div class="panel narrow"><h1>অ্যাকাউন্ট খুলুন</h1>
<?php if ($error) echo '<p class="error">'.e($error).'</p>'; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>">
<label>নাম</label><input name="name" maxlength="80" required>
<label>ইমেইল</label><input name="email" type="email" required>
<label>পাসওয়ার্ড (কমপক্ষে ১০ অক্ষর)</label><input name="password" type="password" minlength="10" required>
<button class="btn">Register</button></form></div>
<?php page_end(); ?>
