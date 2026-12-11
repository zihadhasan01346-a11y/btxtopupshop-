<?php
require 'bootstrap.php'; require_login(); $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 check_csrf(); $method = $_POST['method'] ?? ''; $number = trim($_POST['sender_number'] ?? '');
 $ref = trim($_POST['transaction_ref'] ?? ''); $amount = (float)($_POST['amount'] ?? 0);
 if (!in_array($method,['bKash','Nagad','Rocket'],true) || !preg_match('/^[0-9+ -]{8,20}$/',$number) || $ref === '' || $amount < 10 || $amount > 5000) {
  $error = 'তথ্যগুলো যাচাই করুন। পরিমাণ ১০–৫০০০ টাকার মধ্যে দিন।';
 } else {
  $q = db()->prepare('INSERT INTO deposits(user_id,method,sender_number,transaction_ref,amount) VALUES(?,?,?,?,?)');
  $q->execute([current_user()['id'],$method,$number,$ref,$amount]);
  flash('Add Money অনুরোধ জমা হয়েছে; Admin যাচাই না করা পর্যন্ত ব্যালেন্স বাড়বে না।');
  header('Location: wallet.php'); exit;
 }
}
page_start('Add Money');
?>
<div class="panel narrow"><h1>Add Money Request</h1>
<p class="muted">এটি ম্যানুয়াল রিভিউয়ের অনুরোধ; এখানে পেমেন্ট পাঠানো বা স্বয়ংক্রিয় যাচাই হয় না। PIN/OTP দেবেন না।</p>
<?php if($error) echo '<p class="error">'.e($error).'</p>';?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>">
<label>পেমেন্ট মাধ্যম</label><select name="method"><option>bKash</option><option>Nagad</option><option>Rocket</option></select>
<label>যে নম্বর থেকে পাঠিয়েছেন</label><input name="sender_number" required>
<label>Transaction Reference</label><input name="transaction_ref" required>
<label>পরিমাণ (৳)</label><input name="amount" type="number" min="10" max="5000" step="1" required>
<button class="btn">অনুরোধ জমা দিন</button></form></div><?php page_end(); ?>
