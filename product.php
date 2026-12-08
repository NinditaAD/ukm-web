<?php require 'includes/init.php';
$st=$pdo->prepare("SELECT * FROM items WHERE id=? AND item_type='finished_product'");$st->execute([(int)($_GET['id']??0)]);$i=$st->fetch();
if(!$i){http_response_code(404);page_head('Tidak ditemukan');echo '<p>Produk tidak ditemukan. <a href="catalog.php">Kembali ke katalog</a></p>';page_foot();exit;}
[$l,$c]=stock_status($i);$bad=$i['condition_status']==='damaged';
$msg="Halo, saya tertarik dengan produk {$i['name']} (SKU {$i['sku']}). Mohon info harga, MOQ, dan pengiriman.";
page_head($i['name']); ?>
<p><a href="catalog.php">← Katalog</a></p>
<div class="det"><div class="card"><div class="img"><?=photo_html($i,'')?></div></div>
<div><span class="tag"><?=e(CATS[$i['material_category']])?></span><h1><?=e($i['name'])?></h1>
<p class="muted">SKU: <?=e($i['sku'])?> · Asal: <?=e($i['origin_region'])?> · Satuan: <?=e($i['unit'])?></p>
<p><b style="font-size:1.4rem"><?=rupiah($i['price'])?></b> <span class="b <?=$c?>"><?=$l?></span></p>
<p><?=nl2br(e($i['description']?:'Deskripsi belum tersedia.'))?></p>
<div class="shop"><form method="post" action="cart.php" class="qty-add"><?=csrf_field()?><input type="hidden" name="action" value="add"><input type="hidden" name="item_id" value="<?=$i['id']?>">
<input type="number" name="qty" min="1" max="100000" value="1" aria-label="Jumlah"<?=$bad?' disabled':''?>>
<button class="btn"<?=$bad?' disabled':''?>>🛒 Tambah ke Keranjang</button>
<button class="btn alt" name="go" value="checkout"<?=$bad?' disabled':''?>>Beli Sekarang</button></form></div>
<div><?php if($i['material_category']!=='other')echo '<span class="tag">'.e(CATS[$i['material_category']] ?? 'Fiber Semen').'</span>';?><h1><?=e($i['name'])?></h1>
<p><b style="font-size:1.4rem"><?=rupiah($i['price'])?></b><?=$i['price']!==null?' <span class="muted">/ '.e($i['unit']).'</span>':''?> <span class="b <?=$c?>"><?=$l?></span></p>
<?php if($i['size_text']): ?><p class="muted" style="margin-top:-6px">📐 Ukuran: <b><?=e($i['size_text'])?></b></p><?php endif; ?>
<?php if($i['description'])echo '<p>'.nl2br(e($i['description'])).'</p>';?>
<?php page_foot();
