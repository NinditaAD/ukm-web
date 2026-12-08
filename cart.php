<?php require 'includes/init.php';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 $a=$_POST['action']??'';$id=(int)($_POST['item_id']??0);
 if($a==='add'||$a==='set'){
  $q=max(1,min(100000,(int)($_POST['qty']??1)));
  $s=$pdo->prepare("SELECT id FROM items WHERE id=? AND item_type='finished_product' AND condition_status<>'damaged'");$s->execute([$id]);
  if($s->fetch()){$_SESSION['cart'][$id]=min(100000,$a==='add'?($_SESSION['cart'][$id]??0)+$q:$q);flash($a==='add'?'Produk ditambahkan ke keranjang.':'Jumlah diperbarui.');}
 }elseif($a==='remove'){unset($_SESSION['cart'][$id]);flash('Produk dihapus dari keranjang.');}
 header('Location: '.(($_POST['go']??'')==='checkout'?'checkout.php':'cart.php'));exit;}
[$lines,$total,$unp]=cart_lines($pdo);
page_head('Keranjang'); ?>
<div class="shop"><h1>Keranjang Belanja</h1>
<?php if(!$lines): ?><div class="panel empty"><p>Keranjang masih kosong.</p><a class="btn" href="catalog.php">Lihat Katalog</a></div>
<?php else: ?>
<div class="co-grid"><div class="panel">
<?php foreach($lines as $l){$it=$l['item'];?>
<div class="cart-line"><a class="cl-img" href="product.php?id=<?=$it['id']?>"><?=photo_html($it,'')?></a>
<div><a href="product.php?id=<?=$it['id']?>"><b><?=e($it['name'])?></b></a>
<div class="muted"><?=e($it['sku'])?> · <?=rupiah($it['price'])?> / <?=e($it['unit'])?></div>
<?php if($l['qty']>$it['stock_qty'])echo '<span class="pill warn">Melebihi stok: dikerjakan sebagai pre-order</span>';?>
<form method="post" class="qty-form"><?=csrf_field()?><input type="hidden" name="action" value="set"><input type="hidden" name="item_id" value="<?=$it['id']?>"><input type="number" name="qty" min="1" max="100000" value="<?=$l['qty']?>"><button class="btn sm out">Ubah</button></form></div>
<div class="cl-side"><b><?=rupiah($l['sub'])?></b>
<form method="post"><?=csrf_field()?><input type="hidden" name="action" value="remove"><input type="hidden" name="item_id" value="<?=$it['id']?>"><button class="btn sm red" style="margin-top:8px">Hapus</button></form></div></div>
<?php } ?></div>
<div class="panel"><h3 style="margin-top:0">Ringkasan</h3>
<div class="sum-row"><span>Produk</span><span><?=count($lines)?> jenis, <?=array_sum(array_column($lines,'qty'))?> pcs</span></div>
<div class="sum-row total"><span>Total</span><span><?=rupiah($total)?></span></div>
<?php if($unp)echo '<p class="muted">Ada produk tanpa harga tetap; harga final dikonfirmasi admin setelah pesanan masuk.</p>';?>
<a class="btn" style="display:block;text-align:center" href="checkout.php">Checkout</a>
<?php if(!cust())echo '<p class="muted">Anda akan diminta masuk atau daftar akun pembeli saat checkout.</p>';?>
<p><a href="catalog.php">← Lanjut belanja</a></p></div></div>
<?php endif; ?></div>
<?php page_foot();
