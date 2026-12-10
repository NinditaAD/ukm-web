<?php require '../includes/init.php';require_login();
$canEdit=in_array($_SESSION['user']['role'],['owner','admin']);
if($canEdit&&$_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 try{$pdo->prepare("INSERT INTO orders (order_code,buyer_name,market_type,destination,item_id,target_qty,deadline,created_by) VALUES (?,?,?,?,?,?,?,?)")->execute([trim($_POST['order_code']),trim($_POST['buyer_name']),$_POST['market_type'],trim($_POST['destination']),(int)$_POST['item_id'],(int)$_POST['target_qty'],$_POST['deadline'],$_SESSION['user']['id']]);flash('Pesanan ditambahkan.');}
 catch(PDOException $e){flash('Gagal: kode pesanan mungkin sudah ada.');}
 header('Location: orders.php');exit;}
$rows=$pdo->query("SELECT o.*,i.name iname FROM orders o JOIN items i ON i.id=o.item_id ORDER BY o.deadline")->fetchAll();
$prods=$pdo->query("SELECT id,name FROM items WHERE item_type='finished_product'")->fetchAll();
page_head('Pesanan','../',true); ?>
<h1>Manajemen Pesanan</h1><p><a class="btn sm alt" href="export.php?type=orders">⬇ Ekspor CSV (Excel)</a></p>
<div class="box tw"><table><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Tahap</th><th>Capaian Produksi</th><th>Deadline</th></tr>
<?php foreach($rows as $o){$p=min(100,round($o['completed_qty']/max(1,$o['target_qty'])*100));
echo '<tr><td><a href="order_detail.php?id='.$o['id'].'">'.e($o['order_code']).'</a></td><td>'.e($o['buyer_name']).'<br><span class="muted">'.($o['market_type']==='export'?'Ekspor':'Domestik').' · '.e($o['destination']).'</span></td><td>'.e($o['iname']).'</td><td>'.STAGES[$o['current_stage']].'</td><td><b>'.$p.'%</b> <span class="muted">('.$o['completed_qty'].'/'.$o['target_qty'].')</span><div class="bar2"><i style="width:'.$p.'%"></i></div></td><td>'.e($o['deadline']).'</td></tr>';}?></table></div>
<?php if($canEdit): ?><div class="box"><h2>Tambah Pesanan</h2><form class="f" method="post"><?=csrf_field()?>
<div class="row"><div><label>Kode</label><input name="order_code" required placeholder="ORD-2026-003"></div><div><label>Pembeli</label><input name="buyer_name" required></div>
<div><label>Pasar</label><select name="market_type"><option value="export">Ekspor</option><option value="domestic">Domestik</option></select></div><div><label>Tujuan</label><input name="destination" required></div></div>
<div class="row"><div><label>Produk</label><select name="item_id"><?php foreach($prods as $p)echo '<option value="'.$p['id'].'">'.e($p['name']).'</option>';?></select></div>
<div><label>Target (qty)</label><input type="number" name="target_qty" min="1" required></div><div><label>Deadline</label><input type="date" name="deadline" required></div></div>
<div><button class="btn">Simpan</button></div></form></div><?php endif; page_foot();