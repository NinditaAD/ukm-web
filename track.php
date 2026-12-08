<?php require 'includes/init.php';
$o=null;$err='';$code=trim($_POST['code']??'');$buyer=trim($_POST['buyer']??'');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $s=$pdo->prepare("SELECT o.*,i.name iname FROM orders o JOIN items i ON i.id=o.item_id WHERE o.order_code=? AND LOWER(o.buyer_name)=LOWER(?)");$s->execute([$code,$buyer]);$o=$s->fetch();
 if(!$o)$err='Pesanan tidak ditemukan. Periksa kode pesanan dan nama pembeli.';}
page_head('Lacak Pesanan'); ?>
<h1>Lacak Pesanan</h1><p class="muted">Pembeli dapat memantau progres pesanan tanpa login. Masukkan kode pesanan dan nama pembeli seperti pada PO.</p>
<div class="box"><?php if($err)echo '<div class="alert err">'.e($err).'</div>';?>
<form class="row" method="post"><div><label>Kode pesanan</label><input name="code" required placeholder="ORD-2026-001" value="<?=e($code)?>"></div><div><label>Nama pembeli</label><input name="buyer" required placeholder="Global Home Living" value="<?=e($buyer)?>"></div><button class="btn">Lacak</button></form></div>
<?php if($o){$keys=array_keys(STAGES);$cur=array_search($o['current_stage'],$keys);$p=min(100,round($o['completed_qty']/max(1,$o['target_qty'])*100));?>
<div class="box"><h2><?=e($o['order_code'])?></h2><p><?=e($o['iname'])?> · tujuan <?=e($o['destination'])?> · estimasi <?=e($o['deadline'])?></p>
<div class="steps"><?php foreach($keys as $n=>$k)echo '<div class="'.($n<$cur?'done':($n==$cur?'cur':'')).'">'.STAGES[$k].'</div>';?></div>
<p>Progres: <b><?=$o['completed_qty']?></b> dari <?=$o['target_qty']?> pcs (<?=$p?>%)</p><div class="bar2"><i style="width:<?=$p?>%"></i></div>
<p class="muted">Terakhir diperbarui: <?=e($o['updated_at'])?></p></div><?php } page_foot();
