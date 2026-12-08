<?php require 'includes/init.php';
$q=trim($_GET['q']??'');$c=$_GET['cat']??'';
$sql="SELECT * FROM items WHERE item_type='finished_product'";$p=[];
if($q!==''){$sql.=" AND (name ILIKE ? OR sku ILIKE ?)";$p[]="%$q%";$p[]="%$q%";}
if(isset(CATS[$c])){$sql.=" AND material_category=?";$p[]=$c;}
$st=$pdo->prepare($sql.' ORDER BY name');$st->execute($p);$rows=$st->fetchAll();
page_head('Katalog'); ?>
<h1>Katalog Produk</h1>
<div class="chips"><a class="chip<?=$c===''?' on':''?>" href="catalog.php">Semua</a><?php foreach(CATS as $k=>$v)echo '<a class="chip'.($c===$k?' on':'').'" href="catalog.php?cat='.$k.'">'.$v.'</a>';?></div>
<form class="row box" method="get"><div><label>Cari nama / SKU</label><input name="q" value="<?=e($q)?>" placeholder="mis. dekorasi"></div>
<div><label>Kategori bahan</label><select name="cat"><option value="">Semua</option><?php foreach(CATS as $k=>$v)echo '<option value="'.$k.'"'.($c===$k?' selected':'').'>'.$v.'</option>';?></select></div>
<button class="btn">Cari</button></form>
<?php if(!$rows)echo '<div class="box"><p>Produk tidak ditemukan.</p></div>'; ?>
<div class="pgrid"><?php foreach($rows as $i)echo shop_card($i); ?></div>
<?php page_foot();
