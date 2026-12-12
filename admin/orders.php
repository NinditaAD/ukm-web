<?php require '../includes/init.php';require_login();
$canEdit=in_array($_SESSION['user']['role'],['owner','admin']);
if($canEdit&&$_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 $itemId=(int)($_POST['item_id']??0);
 if($itemId<=0){flash('Pilih produk yang valid dari daftar pencarian.');header('Location: orders.php');exit;}
 try{$pdo->prepare("INSERT INTO orders (order_code,buyer_name,market_type,destination,item_id,target_qty,deadline,created_by) VALUES (?,?,?,?,?,?,?,?)")->execute([trim($_POST['order_code']),trim($_POST['buyer_name']),$_POST['market_type'],trim($_POST['destination']),$itemId,(int)$_POST['target_qty'],$_POST['deadline'],$_SESSION['user']['id']]);flash('Pesanan ditambahkan.');}
 catch(PDOException $e){flash('Gagal: kode pesanan mungkin sudah ada.');}
 header('Location: orders.php');exit;}
$rows=$pdo->query("SELECT o.*,i.name iname FROM orders o JOIN items i ON i.id=o.item_id ORDER BY o.deadline")->fetchAll();
$prods=$pdo->query("SELECT id,name,sku FROM items WHERE item_type='finished_product' ORDER BY name")->fetchAll();
page_head('Pesanan','../',true); ?>
<h1>Manajemen Pesanan</h1><p><a class="btn sm alt" href="export.php?type=orders">⬇ Ekspor CSV (Excel)</a></p>
<div class="box tw"><table><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Tahap</th><th>Progres</th><th>Deadline</th></tr>
<?php foreach($rows as $o){$p=min(100,round($o['completed_qty']/max(1,$o['target_qty'])*100));
echo '<tr><td><a href="order_detail.php?id='.$o['id'].'">'.e($o['order_code']).'</a></td><td>'.e($o['buyer_name']).'<br><span class="muted">'.($o['market_type']==='export'?'Ekspor':'Domestik').' · '.e($o['destination']).'</span></td><td>'.e($o['iname']).'</td><td>'.STAGES[$o['current_stage']].'</td><td><b>'.$p.'/100</b><div class="bar2"><i style="width:'.$p.'%"></i></div></td><td>'.e($o['deadline']).'</td></tr>';}?></table></div>
<?php if($canEdit): ?><div class="box"><h2>Tambah Pesanan</h2><form class="f" id="add-order-form" method="post"><?=csrf_field()?>
<div class="row"><div><label>Kode</label><input name="order_code" required placeholder="ORD-2026-003"></div><div><label>Pembeli</label><input name="buyer_name" required></div>
<div><label>Pasar</label><select name="market_type"><option value="export">Ekspor</option><option value="domestic">Domestik</option></select></div><div><label>Tujuan</label><input name="destination" required></div></div>
<div class="row"><div><label>Produk (Ketik untuk mencari)</label>
<input type="text" id="prod-search" list="prod-list" placeholder="Ketik nama atau SKU produk..." autocomplete="off" required>
<input type="hidden" name="item_id" id="prod-id" required>
<datalist id="prod-list"><?php foreach($prods as $p)echo '<option data-id="'.$p['id'].'" value="'.e($p['name'].' ('.$p['sku'].')').'">';?></datalist></div>
<div><label>Target (qty)</label><input name="target_qty" min="1" type="number" required></div><div><label>Deadline</label><input name="deadline" type="date" required></div></div>
<div><button class="btn">Simpan</button></div></form></div>
<script>
(function(){
 const inp=document.getElementById('prod-search'),hid=document.getElementById('prod-id'),opts=document.querySelectorAll('#prod-list option');
 function syncId(){
  hid.value='';
  for(const o of opts){if(o.value===inp.value){hid.value=o.dataset.id;break;}}
 }
 inp.addEventListener('input',syncId);
 inp.addEventListener('change',syncId);
 document.getElementById('add-order-form').addEventListener('submit',function(e){
  syncId();
  if(!hid.value){e.preventDefault();alert('Pilih produk yang sesuai dari daftar dropdown yang muncul.');inp.focus();}
 });
})();
</script><?php endif; page_foot();