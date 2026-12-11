<?php
require 'bootstrap.php'; require_login();
$packages = db()->query('SELECT * FROM packages WHERE active=1 ORDER BY price')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 check_csrf(); $uid = trim($_POST['player_uid'] ?? ''); $packageId = (int)($_POST['package_id'] ?? 0);
 $q = db()->prepare('SELECT * FROM packages WHERE id=? AND active=1'); $q->execute([$packageId]); $p = $q->fetch();
 if (!preg_match('/^[0-9]{5,20}$/', $uid) || !$p) $error = 'সঠিক Player UID এবং প্যাকেজ বেছে নিন।';
 else {
  $q = db()->prepare('INSERT INTO orders(user_id,player_uid,package_id,amount) VALUES(?,?,?,?)');
  $q->execute([current_user()['id'],$uid,$packageId,$p['price']]);
  flash('অর্ডার জমা হয়েছে। এটি Pending অবস্থায় আছে।'); header('Location: orders.php'); exit;
 }
}
page_start('Top Up');
?>
<div class="panel"><h1>Free Fire Top Up</h1><p class="muted">দামগুলো নমুনা। বাস্তব বিক্রির আগে সরবরাহকারীর দাম যাচাই করে Admin পেজে বদলান।</p>
<?php if($error) echo '<p class="error">'.e($error).'</p>';?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>">
<label>Player UID</label><input name="player_uid" inputmode="numeric" pattern="[0-9]{5,20}" required placeholder="আপনার Player UID">
<label>প্যাকেজ</label><select name="package_id" required><?php foreach($packages as $p):?>
<option value="<?=$p['id']?>"><?=e($p['title'])?> — <?=$p['diamonds']?> Diamonds — <?=cash((float)$p['price'])?></option>
<?php endforeach;?></select><button class="btn">অর্ডার জমা দিন</button></form></div>
<?php page_end(); ?>
