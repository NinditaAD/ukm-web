<?php
session_start();
require __DIR__.'/../config/db.php';
const STAGES = ['production'=>'Produksi','finishing'=>'Finishing','packing'=>'Packing','ready_to_ship'=>'Siap Kirim','shipped'=>'Terkirim'];
const CATS = ['wood'=>'Kayu','natural_fiber'=>'Serat Alam','mixed'=>'Campuran','other'=>'Lainnya','fiber_cement'=>'Fiber Semen'];
const ISSUE_TYPES = ['supply_delay'=>'Keterlambatan Pasokan','quality_defect'=>'Cacat Kualitas','stock_mismatch'=>'Selisih Stok','packing_bottleneck'=>'Antrean Packing','other'=>'Lainnya'];
const SEV = ['low'=>'Rendah','medium'=>'Sedang','high'=>'Tinggi'];
const ISTATUS = ['open'=>'Terbuka','in_progress'=>'Diproses','resolved'=>'Selesai'];
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function setting($k,$d=''){static $c=null;global $pdo;if($c===null){$c=[];try{foreach($pdo->query("SELECT k,v FROM site_settings") as $r)$c[$r['k']]=$r['v'];}catch(PDOException $e){}}return (($c[$k]??'')!=='')?$c[$k]:$d;}
function wa_link($t=''){return 'https://wa.me/'.preg_replace('/\D/','',setting('wa_number',WA_NUMBER)).($t!==''?'?text='.rawurlencode($t):'');}
function rupiah($n){return ($n===null||$n==='')?'Hubungi kami':'Rp '.number_format((float)$n,0,',','.');}
function csrf_field(){ if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(16)); return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function csrf_check(){ if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')) die('Token tidak valid, muat ulang halaman.');}
function flash($m=null){ if($m!==null){$_SESSION['flash']=$m;return;} $f=$_SESSION['flash']??''; unset($_SESSION['flash']); return $f;}
function require_login(array $roles=[]){
  if(empty($_SESSION['user'])){header('Location: login.php');exit;}
  if($roles && !in_array($_SESSION['user']['role'],$roles,true)){http_response_code(403);die('Akses ditolak untuk peran Anda.');}
}
function stock_status($i){
  if($i['condition_status']==='damaged')return ['Rusak','bad'];
  if($i['stock_qty']<=$i['min_stock'])return ['Stok menipis','warn'];
  return ['Tersedia','ok'];
}
function sync_status($pdo,$id){
  $pdo->prepare("UPDATE items SET condition_status = CASE WHEN condition_status='damaged' THEN 'damaged' WHEN stock_qty<=min_stock THEN 'low_stock' ELSE 'normal' END WHERE id=?")->execute([$id]);
}
function photo_html($it,$base){
  return $it['photo'] ? '<img src="'.$base.'uploads/'.e($it['photo']).'" alt="'.e($it['name']).'" loading="lazy">' : '<div class="ph">🥥</div>';
}
function page_head($title,$base='',$admin=false){
  $u=$_SESSION['user']??null;
  echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' - '.SITE_NAME.'</title><link rel="stylesheet" href="'.$base.'assets/css/style.css"></head><body>';
  echo '<header class="top"><div class="wrap bar"><a class="brand" href="'.($admin?'dashboard.php':$base.'index.php').'">🥥 '.SITE_NAME.($admin?' <small>Panel</small>':'').'</a><button class="burger" onclick="document.getElementById(\'nav\').classList.toggle(\'open\')" aria-label="Menu">☰</button><nav id="nav">';
  if($admin){
    echo '<a href="dashboard.php">Dashboard</a><a href="items.php">Stok &amp; Katalog</a><a href="orders.php">Pesanan</a><a href="issues.php">Kendala</a>';
    if($u&&in_array($u['role'],['owner','admin']))echo '<a href="highlights.php">Tampilan Beranda</a><a href="settings.php">Pengaturan Situs</a>';
    if($u&&$u['role']==='owner')echo '<a href="users.php">Akun Tim</a>';
    echo '<a href="../index.php">Lihat Situs</a><a href="logout.php">Keluar ('.e($u['name']??'').')</a>';
  } else {
    echo '<a href="'.$base.'index.php">Beranda</a><a href="'.$base.'catalog.php">Katalog</a><a href="'.$base.'track.php">Lacak Pesanan</a><a href="'.$base.'index.php#kontak">Kontak</a>'.($u?'<a href="'.$base.'admin/dashboard.php">Dashboard</a><a href="'.$base.'admin/logout.php">Keluar</a>':'<a class="navbtn" href="'.$base.'login.php">Masuk</a>').'';
  }
  echo '</nav></div></header><main class="wrap">';
  if($f=flash())echo '<div class="alert">'.e($f).'</div>';
}
function page_foot(){
  echo '</main><footer><div class="wrap">© '.date('Y').' '.SITE_NAME.' · Gamping, Sleman, Yogyakarta</div></footer></body></html>';
}
function card($it,$base=''){
  [$l,$c]=stock_status($it);
  return '<a class="card" href="'.$base.'product.php?id='.$it['id'].'"><div class="img">'.photo_html($it,$base).'</div><div class="cb"><span class="tag">'.e(CATS[$it['material_category']]).'</span><h3>'.e($it['name']).'</h3><p class="muted">'.e($it['sku']).' · '.e($it['origin_region']).'</p><p><b>'.rupiah($it['price']).'</b> <span class="b '.$c.'">'.$l.'</span></p></div></a>';
}

require_once __DIR__.'/shop.php';
