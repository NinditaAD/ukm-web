<?php require '../includes/init.php';require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 if(($_POST['action']??'')==='add'){
  $pdo->prepare("INSERT INTO operational_issues (order_id,item_id,issue_type,severity,description,reported_by) VALUES (?,?,?,?,?,?)")->execute([$_POST['order_id']?:null,$_POST['item_id']?:null,$_POST['issue_type'],$_POST['severity'],trim($_POST['description']),$_SESSION['user']['id']]);flash('Kendala dicatat.');
 } else {$s=$_POST['status'];
  $pdo->prepare("UPDATE operational_issues SET status=?,resolved_at=CASE WHEN ?='resolved' THEN NOW() ELSE NULL END WHERE id=?")->execute([$s,$s,(int)$_POST['id']]);flash('Status diperbarui.');}
 header('Location: issues.php');exit;}
$rows=$pdo->query("SELECT x.*,o.order_code,i.name iname FROM operational_issues x LEFT JOIN orders o ON o.id=x.order_id LEFT JOIN items i ON i.id=x.item_id ORDER BY x.status='resolved',x.created_at DESC")->fetchAll();
$os=$pdo->query("SELECT id,order_code FROM orders")->fetchAll();$is=$pdo->query("SELECT id,name FROM items")->fetchAll();
page_head('Kendala','../',true); ?>
<h1>Catatan Kendala Operasional</h1>
<div class="box tw"><table><tr><th>Jenis</th><th>Terkait</th><th>Deskripsi</th><th>Status</th></tr>
<?php foreach($rows as $x){echo '<tr><td>'.ISSUE_TYPES[$x['issue_type']].'<br><span class="b '.($x['severity']==='high'?'bad':($x['severity']==='medium'?'warn':'ok')).'">'.SEV[$x['severity']].'</span></td><td>'.e($x['order_code']).'<br>'.e($x['iname']).'</td><td>'.e($x['description']).'<br><span class="muted">'.e($x['created_at']).'</span></td><td><form class="row" method="post">'.csrf_field().'<input type="hidden" name="id" value="'.$x['id'].'"><select name="status">';
foreach(ISTATUS as $k=>$n)echo "<option value=$k".($k===$x['status']?' selected':'').">$n</option>";
echo '</select><button class="btn sm">Ubah</button></form></td></tr>';}?></table></div>
<div class="box"><h2>Catat Kendala Baru</h2><form class="f" method="post"><?=csrf_field()?><input type="hidden" name="action" value="add">
<div class="row"><div><label>Jenis</label><select name="issue_type"><?php foreach(ISSUE_TYPES as $k=>$n)echo "<option value=$k>$n</option>";?></select></div>
<div><label>Tingkat</label><select name="severity"><?php foreach(SEV as $k=>$n)echo "<option value=$k".($k==='medium'?' selected':'').">$n</option>";?></select></div>
<div><label>Pesanan terkait</label><select name="order_id"><option value="">-</option><?php foreach($os as $o)echo '<option value="'.$o['id'].'">'.e($o['order_code']).'</option>';?></select></div>
<div><label>Barang terkait</label><select name="item_id"><option value="">-</option><?php foreach($is as $o)echo '<option value="'.$o['id'].'">'.e($o['name']).'</option>';?></select></div></div>
<div><label>Deskripsi</label><textarea name="description" rows="3" required></textarea></div><div><button class="btn">Simpan</button></div></form></div>
<?php page_foot();
