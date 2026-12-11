<?php
// Run ONCE to create the first admin. DELETE THIS FILE immediately afterwards.
require 'bootstrap.php';
$existing=(int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
if($existing>0) exit('Admin already exists. Delete install-admin.php now.');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 check_csrf(); $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
 if($name!=='' && filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($pass)>=14){
  $q=db()->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')");
  $q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
  exit('Admin created. DELETE install-admin.php now, then log in.');
 }
 $error='সব তথ্য দিন; পাসওয়ার্ড কমপক্ষে ১৪ অক্ষরের হতে হবে।';
}
?><!doctype html><html lang="bn"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><h1>Create first admin</h1>
<?php if($error) echo '<p>'.htmlspecialchars($error).'</p>';?>
<form method="post"><input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf())?>">
<p>নাম <input name="name" required></p><p>ইমেইল <input name="email" type="email" required></p>
<p>পাসওয়ার্ড <input name="password" type="password" minlength="14" required></p><button>Create admin</button></form></html>
