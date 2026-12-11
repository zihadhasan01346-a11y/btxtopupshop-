<?php
require '../bootstrap.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 check_csrf(); $id=(int)($_POST['id']??0); $status=$_POST['status']??'';
 if(in_array($status,['processing','completed','rejected'],true)){
  $q=db()->prepare('UPDATE orders SET status=? WHERE id=?'); $q->execute([$status,$id]);
  flash('অর্ডারের অবস্থা আপডেট হয়েছে।'); header('Location: orders.php'); exit;
 }
}
$rows=db()->query('SELECT o.*,u.name,p.title FROM orders o JOIN users u ON u.id=o.user_id JOIN packages p ON p.id=o.package_id ORDER BY o.id DESC')->fetchAll();
page_start('Manage Orders');
?>
<div class="panel"><h1>Orders</h1><div class="table-wrap"><table><tr><th>Customer</th><th>UID / Package</th><th>Status</th><th>Update</th></tr>
<?php foreach($rows as $r):?><tr><td>#<?=$r['id']?> <?=e($r['name'])?></td><td><?=e($r['player_uid'])?> / <?=e($r['title'])?></td><td><?=e($r['status'])?></td>
<td><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="id" value="<?=$r['id']?>">
<select name="status"><option value="processing">processing</option><option value="completed">completed</option><option value="rejected">rejected</option></select><button>Save</button></form></td></tr><?php endforeach;?>
</table></div></div><?php page_end(); ?>
