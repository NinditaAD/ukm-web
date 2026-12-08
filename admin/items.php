<?php require '../includes/init.php';require_login();
$role=$_SESSION['user']['role'];$canEdit=in_array($role,['owner','admin']);
function upload_photo(){
 if(empty($_FILES['photo']['name'])||$_FILES['photo']['error']!==UPLOAD_ERR_OK)return null;
 if($_FILES['photo']['size']>2*1024*1024)return false;
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['photo']['tmp_name']);
 $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;if(!$ext)return false;
 $n=bin2hex(random_bytes(8)).'.'.$ext;return move_uploaded_file($_FILES['photo']['tmp_name'],__DIR__.'/../uploads/'.$n)?$n:false;
}
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$a=$_POST['action']??'';
 if($a==='move'){
  $q=max(0,(int)$_POST['qty']);$d=$_POST['dir']==='out'?-$q:$q;
  $pdo->prepare("UPDATE items SET stock_qty=GREATEST(0,stock_qty+?) WHERE id=?")->execute([$d,(int)$_POST['id']]);sync_status($pdo,(int)$_POST['id']);flash('Stok diperbarui.');
 } elseif($canEdit&&$a==='save'){
  $id=(int)($_POST['id']??0);$ph=upload_photo();
  if($ph===false){flash('Foto gagal: gunakan JPG/PNG/WEBP maks 2 MB.');header('Location: items.php');exit;}
  $f=[trim($_POST['sku']),trim($_POST['name']),$_POST['item_type'],$_POST['material_category'],trim($_POST['origin_region']),trim($_POST['unit']),($_POST['price']!==''?(float)$_POST['price']:null),$_POST['description'],isset($_POST['is_featured'])?1:0,(int)$_POST['min_stock'],$_POST['condition_status']];
  try{
  if($id){$pdo->prepare("UPDATE items SET sku=?,name=?,item_type=?,material_category=?,origin_region=?,unit=?,price=?,description=?,is_featured=?,min_stock=?,condition_status=? WHERE id=?")->execute([...$f,$id]);
   if($ph)$pdo->prepare("UPDATE items SET photo=? WHERE id=?")->execute([$ph,$id]);}
  else{$st=$pdo->prepare("INSERT INTO items (sku,name,item_type,material_category,origin_region,unit,price,description,is_featured,min_stock,condition_status,stock_qty,photo) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) RETURNING id");$st->execute([...$f,(int)$_POST['stock_qty'],$ph]);$id=(int)$st->fetchColumn();}
  sync_status($pdo,$id);flash('Barang disimpan.');
  }catch(PDOException $e){flash('Gagal menyimpan (SKU mungkin sudah dipakai).');}
 } elseif($canEdit&&$a==='delete'){
  try{$pdo->prepare("DELETE FROM items WHERE id=?")->execute([(int)$_POST['id']]);flash('Barang dihapus.');}catch(PDOException $e){flash('Barang dipakai di pesanan, tidak bisa dihapus.');}
 }
 header('Location: items.php');exit;}
$t=$_GET['type']??'';$sql="SELECT * FROM items".(in_array($t,['raw_material','finished_product'])?" WHERE item_type=".$pdo->quote($t):'')." ORDER BY item_type,name";
$rows=$pdo->query($sql)->fetchAll();
$ed=null;if($canEdit&&isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM items WHERE id=?");$s->execute([(int)$_GET['edit']]);$ed=$s->fetch();}
$v=fn($k,$d='')=>e($ed[$k]??$d);
page_head('Stok & Katalog','../',true); ?>
<h1>Manajemen Stok &amp; Katalog</h1><p><a class="btn sm alt" href="export.php?type=items">⬇ Ekspor CSV (Excel)</a></p>
<p><a class="btn sm out" href="items.php">Semua</a> <a class="btn sm out" href="?type=raw_material">Bahan baku</a> <a class="btn sm out" href="?type=finished_product">Barang jadi</a></p>
<div class="box tw"><table><tr><th>Barang</th><th>Jenis</th><th>Stok</th><th>Status</th><th>Stok masuk/keluar</th><th></th></tr>
<?php foreach($rows as $i){[$l,$c]=stock_status($i);
echo '<tr><td><b>'.e($i['name']).'</b><br><span class="muted">'.e($i['sku']).' · '.e($i['origin_region']).'</span></td><td>'.($i['item_type']==='raw_material'?'Bahan baku':'Barang jadi').'</td><td>'.$i['stock_qty'].' '.e($i['unit']).'<br><span class="muted">min '.$i['min_stock'].'</span></td><td><span class="b '.$c.'">'.$l.'</span></td><td><form class="row" method="post">'.csrf_field().'<input type="hidden" name="action" value="move"><input type="hidden" name="id" value="'.$i['id'].'"><select name="dir"><option value="in">Masuk</option><option value="out">Keluar</option></select><input type="number" name="qty" min="1" required style="max-width:90px"><button class="btn sm">OK</button></form></td><td>';
if($canEdit)echo '<a class="btn sm out" href="?edit='.$i['id'].'#form">Edit</a> <form method="post" style="display:inline" onsubmit="return confirm(\'Hapus barang ini?\')">'.csrf_field().'<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="'.$i['id'].'"><button class="btn sm red">Hapus</button></form>';
echo '</td></tr>';}?></table></div>
<?php if($canEdit): ?>
<div class="box" id="form"><h2><?=$ed?'Edit':'Tambah'?> Barang</h2>
<form class="f" method="post" enctype="multipart/form-data"><?=csrf_field()?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=$ed['id']??0?>">
<div class="row"><div><label>SKU</label><input name="sku" required value="<?=$v('sku')?>"></div><div><label>Nama</label><input name="name" required value="<?=$v('name')?>"></div></div>
<div class="row"><div><label>Jenis</label><select name="item_type"><?php foreach(['raw_material'=>'Bahan baku','finished_product'=>'Barang jadi'] as $k=>$n)echo "<option value=$k".(($ed['item_type']??'')===$k?' selected':'').">$n</option>";?></select></div>
<div><label>Kategori bahan</label><select name="material_category"><?php foreach(CATS as $k=>$n)echo "<option value=$k".(($ed['material_category']??'')===$k?' selected':'').">$n</option>";?></select></div>
<div><label>Daerah asal</label><input name="origin_region" value="<?=$v('origin_region','Internal')?>"></div><div><label>Satuan</label><input name="unit" value="<?=$v('unit','pcs')?>"></div></div>
<div class="row"><div><label>Harga (Rp, kosong = hubungi kami)</label><input type="number" name="price" step="1" value="<?=$v('price')?>"></div>
<?php if(!$ed)echo '<div><label>Stok awal</label><input type="number" name="stock_qty" value="0" min="0"></div>';?>
<div><label>Stok minimum</label><input type="number" name="min_stock" min="0" value="<?=$v('min_stock',50)?>"></div>
<div><label>Kondisi</label><select name="condition_status"><option value="normal">Normal</option><option value="damaged"<?=($ed['condition_status']??'')==='damaged'?' selected':''?>>Rusak</option></select></div></div>
<div><label>Deskripsi</label><textarea name="description" rows="3"><?=$v('description')?></textarea></div>
<div class="row"><div><label>Foto (JPG/PNG/WEBP, maks 2 MB)</label><input type="file" name="photo" accept="image/*"></div><label><input type="checkbox" name="is_featured" style="width:auto"<?=!empty($ed['is_featured'])?' checked':''?>> Produk unggulan</label></div>
<div><button class="btn">Simpan</button> <?php if($ed)echo '<a class="btn out" href="items.php">Batal</a>';?></div></form></div>
<?php endif; page_foot();
