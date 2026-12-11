<?php
require '../bootstrap.php'; require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
 check_csrf(); $id=(int)($_POST['id']??0); $price=(float)($_POST['price']??0);
 if($price>0 && $price<=5000){$q=db()->prepare('UPDATE packages SET price=? WHERE id=?');$q->execute([$price,$id]);flash('দাম আপডেট হয়েছে।');header('Location: packages.php');exit;}
}
$rows=db()->query('SELECT * FROM packages ORDER BY price')->fetchAll(); page_start('Packages');
?>
<div class="panel"><h1>প্যাকেজ ও দাম</h1><div class="table-wrap"><table><tr><th>Package</th><th>Diamonds</th><th>Price</th><th>Update</th></tr>
<?php foreach($rows as $r):?><tr><td><?=e($r['title'])?></td><td><?=$r['diamonds']?></td><td><?=cash((float)$r['price'])?></td>
<td><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><input type="hidden" name="id" value="<?=$r['id']?>">
<input name="price" type="number" step="0.01" min="1" max="5000" value="<?=e((string)$r['price'])?>"><button>Save</button></form></td></tr><?php endforeach;?>
</table></div></div><?php page_end(); ?>
