<?php require '../includes/init.php';require_login();
$low=$pdo->query("SELECT * FROM items WHERE stock_qty<=min_stock OR condition_status='low_stock' ORDER BY stock_qty")->fetchAll();
$ord=$pdo->query("SELECT o.*,i.name iname FROM orders o JOIN items i ON i.id=o.item_id WHERE current_stage<>'shipped' ORDER BY deadline")->fetchAll();
$iss=$pdo->query("SELECT x.*,o.order_code,i.name iname FROM operational_issues x LEFT JOIN orders o ON o.id=x.order_id LEFT JOIN items i ON i.id=x.item_id WHERE x.status<>'resolved' ORDER BY CASE severity WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 ELSE 4 END")->fetchAll();
$all=$pdo->query("SELECT * FROM items ORDER BY item_type,name")->fetchAll();
page_head('Dashboard','../',true); ?>
<h1>Dashboard</h1>
<div class="stats"><div class="stat"><b><?=count($low)?></b><br>Stok menipis</div><div class="stat"><b><?=count($ord)?></b><br>Pesanan aktif</div><div class="stat"><b><?=count($iss)?></b><br>Kendala terbuka</div></div>
<div class="box"><h2>📊 Ringkasan Stok</h2><?php foreach($all as $i){$p=min(100,round($i['stock_qty']/max(1,$i['min_stock']*3)*100));$lowx=$i['stock_qty']<=$i['min_stock'];
echo '<p style="margin:8px 0 2px"><b>'.e($i['name']).'</b> <span class="muted">'.$i['stock_qty'].' '.e($i['unit']).' (min '.$i['min_stock'].')</span></p><div class="bar2"><i style="width:'.$p.'%;background:'.($lowx?'#b3372b':'var(--leaf)').'"></i></div>';}?></div>
<div class="box"><h2>⚠️ Stok Menipis</h2><div class="tw"><table><tr><th>SKU</th><th>Barang</th><th>Stok</th><th>Minimum</th></tr>
<?php foreach($low as $i)echo '<tr><td>'.e($i['sku']).'</td><td>'.e($i['name']).'</td><td><b>'.$i['stock_qty'].'</b> '.e($i['unit']).'</td><td>'.$i['min_stock'].'</td></tr>'; if(!$low)echo '<tr><td colspan=4>Semua stok aman.</td></tr>';?></table></div></div>
<div class="box"><h2>📦 Pesanan Aktif</h2><div class="tw"><table><tr><th>Kode</th><th>Pembeli</th><th>Tahap</th><th>Progres</th><th>Deadline</th></tr>
<?php foreach($ord as $o){$pct=min(100,round($o['completed_qty']/max(1,$o['target_qty'])*100));
echo '<tr><td><a href="order_detail.php?id='.$o['id'].'">'.e($o['order_code']).'</a></td><td>'.e($o['buyer_name']).'<br><span class="muted">'.e($o['destination']).'</span></td><td>'.STAGES[$o['current_stage']].'</td><td>'.$o['completed_qty'].'/'.$o['target_qty'].' ('.$pct.'%)<div class="bar2"><i style="width:'.$pct.'%"></i></div></td><td>'.e($o['deadline']).'</td></tr>';}
if(!$ord)echo '<tr><td colspan=5>Tidak ada pesanan aktif.</td></tr>';?></table></div></div>
<div class="box"><h2>🛠️ Kendala Operasional</h2><div class="tw"><table><tr><th>Jenis</th><th>Tingkat</th><th>Deskripsi</th><th>Status</th></tr>
<?php foreach($iss as $x)echo '<tr><td>'.ISSUE_TYPES[$x['issue_type']].'<br><span class="muted">'.e($x['order_code']??'').' '.e($x['iname']??'').'</span></td><td><span class="b '.($x['severity']==='high'?'bad':($x['severity']==='medium'?'warn':'ok')).'">'.SEV[$x['severity']].'</span></td><td>'.e($x['description']).'</td><td>'.ISTATUS[$x['status']].'</td></tr>'; if(!$iss)echo '<tr><td colspan=4>Tidak ada kendala.</td></tr>';?></table></div></div>
<?php page_foot();

