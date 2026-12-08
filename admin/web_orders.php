<?php require '../includes/init.php';require_login();shop_guard($pdo);
$f=($_GET['f']??'new')==='all'?'all':'new';
$sql="SELECT o.*,c.name cname,c.email cemail,(SELECT STRING_AGG(i.name || ' × ' || oi.qty::text, '<br>') FROM order_items oi JOIN items i ON i.id=oi.item_id WHERE oi.order_id=o.id) lines_txt FROM orders o LEFT JOIN customers c ON c.id=o.customer_id WHERE o.source='web'".($f==='new'?" AND o.current_stage='production' AND o.completed_qty=0":"")." ORDER BY o.id DESC";
$rows=$pdo->query($sql)->fetchAll();
page_head('Pesanan Web','../',true); ?>
<h1>Pesanan dari Web</h1>
<p><a class="btn sm <?=$f==='new'?'':'out'?>" href="?f=new">Baru (belum diproses)</a> <a class="btn sm <?=$f==='all'?'':'out'?>" href="?f=all">Semua</a></p>
<div class="box tw"><table><tr><th>Kode</th><th>Pembeli</th><th>Produk</th><th>Tujuan / Butuh</th><th>Tahap</th><th></th></tr>
<?php foreach($rows as $o){
 $new=$o['current_stage']==='production'&&(int)$o['completed_qty']===0;
 $lines=implode('<br>',array_map('htmlspecialchars',explode('<br>',(string)$o['lines_txt'])));
 echo '<tr><td><b>'.e($o['order_code']).'</b>'.($new?' <span class="b bad">Baru</span>':'').'<br><span class="muted">'.e(substr($o['created_at'],0,16)).'</span></td>'
 .'<td>'.e($o['cname']??$o['buyer_name']).'<br><span class="muted">'.e($o['customer_phone']).'<br>'.e($o['cemail']??'').'</span><br><a href="https://wa.me/'.e(wa_phone((string)$o['customer_phone'])).'" target="_blank" rel="noopener">Hubungi WA</a></td>'
 .'<td>'.$lines.'<br><b>'.rupiah($o['total_amount']).'</b></td>'
 .'<td>'.($o['market_type']==='export'?'Ekspor':'Domestik').' · '.e($o['destination']).'<br><span class="muted">'.e($o['deadline']).'</span><br><span class="muted">'.nl2br(e($o['shipping_address'])).'</span></td>'
 .'<td>'.STAGES[$o['current_stage']].'<br>'.$o['completed_qty'].'/'.$o['target_qty'].'</td>'
 .'<td><a class="btn sm" href="order_detail.php?id='.$o['id'].'">Proses</a></td></tr>';}
 if(!$rows)echo '<tr><td colspan="6">Tidak ada pesanan web.</td></tr>';?></table></div>
<?php page_foot();
