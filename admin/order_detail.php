<?php require '../includes/init.php';require_login();
$id=(int)($_GET['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 $act=$_POST['action']??'stage';$r=$_SESSION['user']['role'];
 if($act==='edit'&&in_array($r,['owner','admin'])){$pdo->prepare("UPDATE orders SET buyer_name=?,destination=?,target_qty=?,deadline=? WHERE id=?")->execute([trim($_POST['buyer_name']),trim($_POST['destination']),max(1,(int)$_POST['target_qty']),$_POST['deadline'],$id]);flash('Pesanan diperbarui.');header("Location: order_detail.php?id=$id");exit;}
 if($act==='delete'&&$r==='owner'){$pdo->prepare("DELETE FROM orders WHERE id=?")->execute([$id]);flash('Pesanan dihapus.');header('Location: orders.php');exit;}
 if($act!=='stage'){header("Location: order_detail.php?id=$id");exit;}
 $st=$_POST['stage'];$q=max(0,(int)$_POST['processed_qty']);
 if(isset(STAGES[$st])){
  $pdo->prepare("INSERT INTO order_stage_logs (order_id,stage,processed_qty,notes,updated_by) VALUES (?,?,?,?,?)")->execute([$id,$st,$q,trim($_POST['notes']),$_SESSION['user']['id']]);
  $pdo->prepare("UPDATE orders SET current_stage=?,completed_qty=? WHERE id=?")->execute([$st,$q,$id]);flash('Tahapan dicatat.');}
 header("Location: order_detail.php?id=$id");exit;}
$s=$pdo->prepare("SELECT o.*,i.name iname FROM orders o JOIN items i ON i.id=o.item_id WHERE o.id=?");$s->execute([$id]);$o=$s->fetch();
if(!$o){http_response_code(404);die('Pesanan tidak ditemukan.');}
$s=$pdo->prepare("SELECT l.*,u.name uname FROM order_stage_logs l LEFT JOIN users u ON u.id=l.updated_by WHERE order_id=? ORDER BY l.id DESC");$s->execute([$id]);$logs=$s->fetchAll();
page_head($o['order_code'],'../',true);
$keys=array_keys(STAGES);$cur=array_search($o['current_stage'],$keys); ?>
<p><a href="orders.php">← Pesanan</a></p><h1><?=e($o['order_code'])?></h1>
<p><?=e($o['buyer_name'])?> · <?=e($o['destination'])?> · <?=e($o['iname'])?> · Deadline <?=e($o['deadline'])?></p>
<div class="box"><div class="row"><?php foreach($keys as $n=>$k)echo '<div class="b '.($n<$cur?'ok':($n==$cur?'warn':'')).'" style="text-align:center;padding:8px;background:'.($n>$cur?'#eee':'').'">'.STAGES[$k].'</div>';?></div>
<p>Selesai: <b><?=$o['completed_qty']?></b> / <?=$o['target_qty']?></p></div>
<div class="box"><h2>Catat Perubahan Tahapan</h2><form class="f" method="post"><?=csrf_field()?><div class="row">
<div><label>Tahap</label><select name="stage"><?php foreach(STAGES as $k=>$n)echo "<option value=$k".($k===$o['current_stage']?' selected':'').">$n</option>";?></select></div>
<div><label>Jumlah diproses (pcs)</label><input type="number" name="processed_qty" min="0" value="<?=$o['completed_qty']?>" required></div></div>
<div><label>Catatan</label><textarea name="notes" rows="2"></textarea></div><div><button class="btn">Simpan Log</button></div></form></div>
<div class="box tw"><h2>Riwayat</h2><table><tr><th>Waktu</th><th>Tahap</th><th>Qty</th><th>Catatan</th><th>Oleh</th></tr>
<?php foreach($logs as $l)echo '<tr><td>'.e($l['created_at']).'</td><td>'.STAGES[$l['stage']].'</td><td>'.$l['processed_qty'].'</td><td>'.e($l['notes']).'</td><td>'.e($l['uname']).'</td></tr>';?></table></div>
<?php if(in_array($_SESSION['user']['role'],['owner','admin'])): ?>
<div class="box"><h2>Ubah Data Pesanan</h2><form class="f" method="post"><?=csrf_field()?><input type="hidden" name="action" value="edit"><div class="row"><div><label>Pembeli</label><input name="buyer_name" value="<?=e($o['buyer_name'])?>" required></div><div><label>Tujuan</label><input name="destination" value="<?=e($o['destination'])?>" required></div><div><label>Target</label><input type="number" name="target_qty" min="1" value="<?=$o['target_qty']?>"></div><div><label>Deadline</label><input type="date" name="deadline" value="<?=e($o['deadline'])?>"></div></div><div><button class="btn">Simpan Perubahan</button></div></form>
<?php if($_SESSION['user']['role']==='owner'): ?><form method="post" style="margin-top:10px" onsubmit="return confirm('Hapus pesanan beserta riwayatnya?')"><?=csrf_field()?><input type="hidden" name="action" value="delete"><button class="btn red sm">Hapus Pesanan</button></form><?php endif; ?></div>
<?php endif; ?>
<?php page_foot();
