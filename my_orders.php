<?php require 'includes/init.php';
cust_require('my_orders.php');shop_guard($pdo);
$c=cust();$id=(int)($_GET['id']??0);$o=null;
if($id){$s=$pdo->prepare("SELECT * FROM orders WHERE id=? AND customer_id=?");$s->execute([$id,$c['id']]);$o=$s->fetch();}
page_head('Pesanan Saya'); echo '<div class="shop">';
if($o){
 $s=$pdo->prepare("SELECT oi.*,i.name,i.sku,i.unit FROM order_items oi JOIN items i ON i.id=oi.item_id WHERE oi.order_id=?");$s->execute([$id]);$its=$s->fetchAll();
 $keys=array_keys(STAGES);$cur=array_search($o['current_stage'],$keys);
 $msg="Halo, saya sudah membuat pesanan {$o['order_code']} atas nama {$c['name']}. Mohon konfirmasi harga dan estimasi pengiriman."; ?>
<p><a href="my_orders.php">← Semua pesanan</a></p>
<?php if(!empty($_GET['new']))echo '<div class="ok-banner"><b>Pesanan berhasil dibuat!</b> Simpan kode <b>'.e($o['order_code']).'</b>. Admin akan menghubungi Anda untuk konfirmasi.</div>';?>
<h1><?=e($o['order_code'])?></h1>
<div class="panel"><div class="shop-steps"><?php foreach($keys as $n=>$k)echo '<div class="'.($n<$cur?'done':($n==$cur?'cur':'')).'">'.STAGES[$k].'</div>';?></div>
<p>Progres: <b><?=$o['completed_qty']?></b> dari <?=$o['target_qty']?> pcs · Dibutuhkan: <?=e($o['deadline'])?> · Tujuan: <?=e($o['destination'])?></p>
<div class="tw"><table><tr><th>Produk</th><th>Jumlah</th><th>Harga</th></tr>
<?php foreach($its as $i)echo '<tr><td>'.e($i['name']).'<br><span class="muted">'.e($i['sku']).'</span></td><td>'.$i['qty'].' '.e($i['unit']).'</td><td>'.rupiah($i['unit_price']).'</td></tr>';?></table></div>
<p><b>Total: <?=rupiah($o['total_amount'])?></b></p>
<p class="muted">Alamat:<br><?=nl2br(e($o['shipping_address']))?></p>
<a class="btn wa" target="_blank" rel="noopener" href="<?=e(wa_link($msg))?>">Konfirmasi via WhatsApp</a></div>
<?php } else {
 $s=$pdo->prepare("SELECT * FROM orders WHERE customer_id=? ORDER BY id DESC");$s->execute([$c['id']]);$rows=$s->fetchAll();
 echo '<h1>Pesanan Saya</h1>';
 if(!$rows)echo '<div class="panel empty"><p>Belum ada pesanan.</p><a class="btn" href="catalog.php">Belanja Sekarang</a></div>';
 else{echo '<div class="panel tw"><table><tr><th>Kode</th><th>Tahap</th><th>Jumlah</th><th>Total</th><th></th></tr>';
  foreach($rows as $r)echo '<tr><td><b>'.e($r['order_code']).'</b><br><span class="muted">'.e(substr($r['created_at'],0,10)).'</span></td><td>'.STAGES[$r['current_stage']].'</td><td>'.$r['completed_qty'].'/'.$r['target_qty'].'</td><td>'.rupiah($r['total_amount']).'</td><td><a class="btn sm out" href="my_orders.php?id='.$r['id'].'">Detail</a></td></tr>';
  echo '</table></div>';}
}
echo '</div>'; page_foot();
