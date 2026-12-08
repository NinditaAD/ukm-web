<?php require '../includes/init.php';require_login();
$t=($_GET['type']??'items')==='orders'?'orders':'items';
$q=$t==='orders'?"SELECT order_code,buyer_name,market_type,destination,target_qty,completed_qty,current_stage,deadline FROM orders ORDER BY deadline":"SELECT sku,name,item_type,material_category,origin_region,unit,price,stock_qty,min_stock,condition_status FROM items ORDER BY name";
header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="'.$t.'_'.date('Ymd').'.csv"');
$o=fopen('php://output','w');fwrite($o,"\xEF\xBB\xBF");$rows=$pdo->query($q)->fetchAll();
if($rows){fputcsv($o,array_keys($rows[0]),',','"','');foreach($rows as $r)fputcsv($o,$r,',','"','');}
