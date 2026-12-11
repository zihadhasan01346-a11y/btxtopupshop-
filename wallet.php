<?php
require 'bootstrap.php'; require_login();
$q=db()->prepare('SELECT balance FROM users WHERE id=?'); $q->execute([current_user()['id']]); $balance=(float)$q->fetchColumn();
$q=db()->prepare('SELECT * FROM deposits WHERE user_id=? ORDER BY id DESC'); $q->execute([current_user()['id']]); $rows=$q->fetchAll();
page_start('Wallet');
?>
<div class="panel"><h1>আমার Wallet</h1><div class="balance"><?=cash($balance)?></div>
<p class="muted">শুধু Admin অনুমোদিত জমার পরিমাণ এখানে যোগ হবে।</p><h2>জমার অনুরোধ</h2><div class="table-wrap"><table>
<tr><th>মাধ্যম</th><th>পরিমাণ</th><th>অবস্থা</th></tr>
<?php foreach($rows as $r):?><tr><td><?=e($r['method'])?></td><td><?=cash((float)$r['amount'])?></td><td><?=e($r['status'])?></td></tr><?php endforeach;?>
</table></div></div><?php page_end(); ?>
