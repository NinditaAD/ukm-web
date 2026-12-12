<?php require 'includes/init.php';
cust_require('checkout.php');shop_guard($pdo);
$cs=$pdo->prepare("SELECT * FROM customers WHERE id=?");$cs->execute([cust()['id']]);$cu=$cs->fetch();
if(!$cu){unset($_SESSION['cust']);header('Location: login.php?next=checkout.php');exit;}
[$lines,$total,$unp]=cart_lines($pdo);
if(!$lines){flash('Keranjang masih kosong.');header('Location: catalog.php');exit;}
$err='';$v=['recipient'=>$cu['name'],'phone'=>$cu['phone'],'destination'=>'','address'=>(string)$cu['address'],'market'=>'domestic','deadline'=>date('Y-m-d',strtotime('+30 days')),'note'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 foreach($v as $k=>$_)$v[$k]=trim($_POST[$k]??'');
 $dl=DateTime::createFromFormat('Y-m-d',$v['deadline']);
 if($v['recipient']===''||$v['phone']===''||$v['destination']===''||$v['address']==='')$err='Lengkapi nama penerima, telepon, kota/negara tujuan, dan alamat.';
 elseif(!in_array($v['market'],['domestic','export'],true))$err='Jenis pasar tidak valid.';
 elseif(!$dl||$dl->format('Y-m-d')!==$v['deadline']||$v['deadline']<date('Y-m-d'))$err='Tanggal kebutuhan tidak valid.';
 else{
  foreach($lines as $l){
   if($l['item']['condition_status']==='damaged'){$err='Ada produk yang sedang tidak tersedia. Hapus dari keranjang.';}
   elseif((int)$l['item']['stock_qty']<$l['qty']){$err='Stok "'.$l['item']['name'].'" tidak mencukupi (sisa: '.(int)$l['item']['stock_qty'].').';}
  }
  if(!$err){
   $first=$lines[0]['item'];$qty=array_sum(array_column($lines,'qty'));$addr="Penerima: ".$v['recipient']."\n".$v['address'];
   try{
    $pdo->beginTransaction();$oid=0;
    for($t=0;$t<5&&!$oid;$t++){
     $code='WEB-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(2)));
     $pdo->exec('SAVEPOINT sp_order');
     try{$st=$pdo->prepare("INSERT INTO orders (order_code,buyer_name,market_type,destination,item_id,target_qty,completed_qty,current_stage,deadline,created_by,customer_id,customer_phone,shipping_address,customer_note,source,total_amount) VALUES (?,?,?,?,?,?,0,'production',?,NULL,?,?,?,?,'web',?) RETURNING id");
      $st->execute([$code,$cu['name'],$v['market'],mb_substr($v['destination'],0,120),$first['id'],$qty,$v['deadline'],$cu['id'],$v['phone'],$addr,$v['note'],$total]);$oid=(int)$st->fetchColumn();$pdo->exec('RELEASE SAVEPOINT sp_order');}
     catch(PDOException $e){$pdo->exec('ROLLBACK TO SAVEPOINT sp_order');if($e->getCode()!=='23505')throw $e;}
    }
    if(!$oid)throw new RuntimeException('kode pesanan');
    foreach($lines as $l){
     $pdo->prepare("INSERT INTO order_items (order_id,item_id,qty,unit_price) VALUES (?,?,?,?)")->execute([$oid,$l['item']['id'],$l['qty'],$l['item']['price']]);
     $pdo->prepare("UPDATE items SET stock_qty = GREATEST(0, stock_qty - ?) WHERE id = ?")->execute([$l['qty'],$l['item']['id']]);
    }
    $pdo->prepare("INSERT INTO order_stage_logs (order_id,stage,processed_qty,notes,updated_by) VALUES (?,?,?,?,NULL)")->execute([$oid,'production',0,'Pesanan diterima dari web, menunggu konfirmasi admin']);
    $pdo->prepare("UPDATE customers SET phone=?,address=? WHERE id=?")->execute([$v['phone'],$v['address'],$cu['id']]);
    $pdo->commit();$_SESSION['cart']=[];
    header('Location: my_orders.php?id='.$oid.'&new=1');exit;
   }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$err='Pesanan gagal disimpan, silakan coba lagi.';}
  }
 }}
page_head('Checkout'); ?>
<div class="shop"><h1>Checkout</h1>
<?php if($err)echo '<div class="alert err">'.e($err).'</div>';?>
<div class="co-grid"><div class="panel"><h3 style="margin-top:0">Data Pengiriman</h3>
<form class="fm" method="post"><?=csrf_field()?>
<div class="two"><div><label>Nama penerima</label><input name="recipient" required value="<?=e($v['recipient'])?>"></div><div><label>Telepon / WhatsApp</label><input name="phone" required value="<?=e($v['phone'])?>"></div></div>
<div class="two"><div><label>Jenis pasar</label><select name="market"><option value="domestic"<?=$v['market']==='domestic'?' selected':''?>>Domestik</option><option value="export"<?=$v['market']==='export'?' selected':''?>>Ekspor</option></select></div><div><label>Kota / negara tujuan</label><input name="destination" required placeholder="mis. Jakarta / Jepang" value="<?=e($v['destination'])?>"></div></div>
<div><label>Alamat lengkap</label><textarea name="address" rows="3" required><?=e($v['address'])?></textarea></div>
<div><label>Dibutuhkan paling lambat</label><input type="date" name="deadline" min="<?=date('Y-m-d')?>" value="<?=e($v['deadline'])?>" required></div>
<div><label>Catatan (opsional)</label><textarea name="note" rows="2" placeholder="Ukuran, warna, kemasan khusus..."><?=e($v['note'])?></textarea></div>
<button class="btn">Buat Pesanan</button></form></div>
<div class="panel"><h3 style="margin-top:0">Pesanan Anda</h3>
<?php foreach($lines as $l)echo '<div class="sum-row"><span>'.e($l['item']['name']).' × '.$l['qty'].'</span><span>'.rupiah($l['sub']).'</span></div>';?>
<div class="sum-row total"><span>Total</span><span><?=rupiah($total)?></span></div>
<p class="muted">Pembayaran dilakukan setelah pesanan dibuat melalui halaman Pesanan Saya (mendukung Transfer Bank &amp; Wise untuk Ekspor).</p>
<a href="cart.php">← Kembali ke keranjang</a></div></div></div>
<?php page_foot();