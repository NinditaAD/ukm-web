<?php
/* Modul toko: akun pembeli, keranjang, checkout.
   Dimuat dari BARIS TERAKHIR includes/init.php. Modul ini otomatis menyisipkan
   shop.css, link Keranjang/Akun di menu, dan fallback foto produk, sehingga
   file lama (index, catalog, admin, dll.) tidak perlu dibongkar. */
function shop_base(){return basename(dirname($_SERVER['SCRIPT_FILENAME']??''))==='admin'?'../':'';}
function cust(){return $_SESSION['cust']??null;}
function cart_count(){return array_sum($_SESSION['cart']??[]);}
function safe_next($n){return in_array($n,['checkout.php','cart.php','my_orders.php'],true)?$n:'my_orders.php';}
function cust_require($next){if(!cust()){header('Location: login.php?next='.urlencode($next));exit;}}
function shop_guard($pdo){
  try{$pdo->query("SELECT 1 FROM customers LIMIT 1");$pdo->query("SELECT 1 FROM order_items LIMIT 1");}
  catch(PDOException $e){http_response_code(500);die('Fitur toko belum aktif: import alter_shop.sql di phpMyAdmin (pilih database pjbl_ketahanan_umkm dulu).');}
}
function wa_phone($p){$d=preg_replace('/\D/','',$p);if(strpos($d,'0')===0)return '62'.substr($d,1);if(strpos($d,'62')===0)return $d;return '62'.$d;}
function cart_lines($pdo){
  $cart=$_SESSION['cart']??[];if(!$cart)return [[],0,false];
  $ids=array_map('intval',array_keys($cart));
  $st=$pdo->prepare("SELECT * FROM items WHERE item_type='finished_product' AND id IN (".implode(',',array_fill(0,count($ids),'?')).")");
  $st->execute($ids);$lines=[];$total=0;$unp=false;
  foreach($st->fetchAll() as $it){
    $q=(int)$cart[$it['id']];$sub=$it['price']!==null?(float)$it['price']*$q:null;
    if($sub===null)$unp=true;else $total+=$sub;
    $lines[]=['item'=>$it,'qty'=>$q,'sub'=>$sub];
  }
  $keep=[];foreach($lines as $l)$keep[$l['item']['id']]=$l['qty'];$_SESSION['cart']=$keep; // buang produk yang sudah dihapus
  return [$lines,$total,$unp];
}
function shop_card($it){
  [$l,$c]=stock_status($it);$bad=$it['condition_status']==='damaged';
  return '<div class="pcard"><a class="pimg img" href="product.php?id='.$it['id'].'">'.photo_html($it,'').'<span class="b '.$c.' pbadge">'.$l.'</span></a><div class="pbody"><span class="tag">'.e(CATS[$it['material_category']] ?? 'Fiber Semen').'</span><a class="pname" href="product.php?id='.$it['id'].'">'.e($it['name']).'</a><div class="pprice">'.rupiah($it['price']).'</div><form method="post" action="cart.php">'.csrf_field().'<input type="hidden" name="action" value="add"><input type="hidden" name="item_id" value="'.$it['id'].'"><input type="hidden" name="qty" value="1"><button class="btn sm padd"'.($bad?' disabled':'').'>ðŸ›’ '.e(t('nav_cart') === 'Cart' ? 'Add to Cart' : 'Tambah ke Keranjang').'</button></form></div></div>';
}
function shop_inject($html){
  if(stripos($html,'</head>')===false)return $html;
  $b=shop_base();
  $html=preg_replace_callback('#</head>#i',fn()=>'<link rel="stylesheet" href="'.$b.'assets/css/shop.css"></head>',$html,1);
  if($b===''){
    $c=cust();$n=cart_count();
    $links='<a href="cart.php">ðŸ›’ '.e(t('nav_cart')).($n?' <span class="cart-badge">'.$n.'</span>':'').'</a>';
    $links.=$c?'<a href="my_orders.php">'.e(t('nav_orders')).'</a><a href="customer_logout.php">'.e(t('nav_logout')).' ('.htmlspecialchars(explode(' ',$c['name'])[0],ENT_QUOTES,'UTF-8').')</a>':'';
    // Tambahkan tombol switcher ID | EN tepat di samping Keranjang / Akun
    if (function_exists('lang_switcher_html')) {
      $links .= lang_switcher_html();
    }
  }else{
    global $pdo;$n=0;
    if(!empty($_SESSION['user'])){try{$n=(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE source='web' AND current_stage='production' AND completed_qty=0")->fetchColumn();}catch(Throwable $e){}}
    $links='<a href="web_orders.php">Pesanan Web'.($n?' <span class="cart-badge">'.$n.'</span>':'').'</a>';
  }
  if($b===''&&cust()&&empty($_SESSION['user'])){
    $html=str_replace(['<a class="navbtn" href="login.php">Masuk</a>','<a class="navbtn" href="login.php">Login</a>'],'',$html);
  }
  $html=preg_replace_callback('#</nav>#i',fn()=>$links.'</nav>',$html,1);
  $js=<<<'JS'
<script>(function(){function fix(i){var d=document.createElement('div');d.className='ph';d.textContent='ðŸ¥¥';i.replaceWith(d);}
document.querySelectorAll('.img img,.hero-frame img,.cl-img img').forEach(function(i){if(i.complete&&i.naturalWidth===0)fix(i);else i.addEventListener('error',function(){fix(i);});});})();</script>
JS;
  return preg_replace_callback('#</body>#i',fn()=>$js.'</body>',$html,1);
}
if(PHP_SAPI!=='cli')ob_start('shop_inject');