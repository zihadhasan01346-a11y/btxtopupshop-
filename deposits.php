<?php
require '../bootstrap.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 check_csrf(); $id=(int)($_POST['id']??0); $status=$_POST['status']??'';
 if(in_array($status,['approved','rejected'],true)){
  $pdo=db(); $pdo->beginTransaction();
  $q=$pdo->prepare('SELECT * FROM deposits WHERE id=? FOR UPDATE'); $q->execute([$id]); $d=$q->fetch();
  if($d && $d['status']==='pending'){
   $pdo->prepare('UPDATE deposits SET status=? WHERE id=?')->execute([$status,$id]);
   if($status==='approved') $pdo->prepare('UPDATE users SET balance=balance+? WHERE id=?')->execute([$d['amount'],$d['user_id']]);
  }
  $pdo->commit(); flash('Deposit review updated.'); header('Location: deposits.php'); exit;
 }
}
$rows=db()->query('SELECT d.*,u.name FROM deposits d JOIN users u ON u.id=d.user_id ORDER BY d.id DESC')->fetchAll();
page_start('Deposits');
?>
<div class="panel"><h1>Deposit Requests</h1><p class="muted">বাস্তবে পেমেন্ট যাচাই করার পরই অনুমোদন দিন।</p><div class="table-wrap"><table>
<tr><th>User</th><th>Details</th><th>Amount / Status</th><th>Action</th></tr>
<?php foreach($rows as $r):?><tr><td><?=e($r['name'])?></td><td><?=e($r['method'])?> · <?=e($r['sender_number'])?> · Ref <?=e($r['transaction_ref'])?></td>
<td><?=cash((float)$r['amount'])?> / <?=e($r['status'])?></td><td><?php if($r['status']==='pending'):?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="id" value="<?=$r['id']?>">
<button name="status" value="approved">Approve</button> <button name="status" value="rejected">Reject</button></form><?php endif;?></td></tr><?php endforeach;?>
</table></div></div><?php page_end(); ?>
