<?php require '../includes/init.php';require_login(['owner','admin']);
function ok_link($u){$u=trim($u);if($u==='')return null;
 return (preg_match('#^(https?://|mailto:)\S+$#i',$u)||preg_match('#^[a-zA-Z0-9_./\#?=&-]+$#',$u))?$u:null;}
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 foreach(($_POST['id']??[]) as $k=>$id){$id=(int)$id;
  if(!empty($_POST['del'][$k])){if($id)$pdo->prepare("DELETE FROM site_highlights WHERE id=?")->execute([$id]);continue;}
  $t=trim($_POST['title'][$k]);if($t==='')continue;
  $row=[$t,trim($_POST['description'][$k]),ok_link($_POST['link_url'][$k]),(int)$_POST['sort_order'][$k]];
  if($id)$pdo->prepare("UPDATE site_highlights SET title=?,description=?,link_url=?,sort_order=? WHERE id=?")->execute([...$row,$id]);
  else $pdo->prepare("INSERT INTO site_highlights (title,description,link_url,sort_order) VALUES (?,?,?,?)")->execute($row);}
 flash('Tampilan beranda disimpan.');header('Location: highlights.php');exit;}
try{$rows=$pdo->query("SELECT * FROM site_highlights ORDER BY sort_order,id")->fetchAll();}catch(PDOException $e){die('Tabel site_highlights belum ada. Import alter_highlights.sql di phpMyAdmin.');}
$rows[]=['id'=>0,'title'=>'','description'=>'','link_url'=>'','sort_order'=>count($rows)+1];
page_head('Tampilan Beranda','../',true); ?>
<h1>Tampilan Beranda</h1><p class="muted">Ubah judul &amp; teks kotak di beranda. Link boleh kosong (kotak tidak bisa diklik). Contoh link: <code>catalog.php</code>, <code>index.php#kontak</code>, atau <code>https://...</code>. Baris paling bawah untuk menambah kotak baru.</p>
<form method="post" class="f"><?=csrf_field()?>
<?php foreach($rows as $k=>$r): ?><div class="box"><input type="hidden" name="id[<?=$k?>]" value="<?=$r['id']?>">
<div class="row"><div><label>Judul</label><input name="title[<?=$k?>]" maxlength="80" value="<?=e($r['title'])?>"></div>
<div><label>Teks</label><input name="description[<?=$k?>]" maxlength="160" value="<?=e($r['description'])?>"></div></div>
<div class="row"><div><label>Link (opsional)</label><input name="link_url[<?=$k?>]" value="<?=e($r['link_url'])?>"></div>
<div><label>Urutan</label><input type="number" name="sort_order[<?=$k?>]" value="<?=$r['sort_order']?>"></div>
<?php if($r['id'])echo '<label><input type="checkbox" name="del['.$k.']" value="1" style="width:auto"> Hapus</label>';?></div></div>
<?php endforeach; ?><div><button class="btn">Simpan</button> <a class="btn out" href="../index.php" target="_blank">Lihat Beranda</a></div></form>
<?php page_foot();
