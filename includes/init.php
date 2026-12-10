<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/lang.php';
require __DIR__.'/../config/db.php';
const STAGES = ['production'=>'Produksi','finishing'=>'Finishing','packing'=>'Packing','ready_to_ship'=>'Siap Kirim','shipped'=>'Terkirim'];
const CATS = ['wood'=>'Kayu','natural_fiber'=>'Serat Alam','mixed'=>'Campuran','other'=>'Lainnya','fiber_cement'=>'Fiber Semen'];
const ISSUE_TYPES = ['supply_delay'=>'Keterlambatan Pasokan','quality_defect'=>'Cacat Kualitas','stock_mismatch'=>'Selisih Stok','packing_bottleneck'=>'Antrean Packing','other'=>'Lainnya'];
const SEV = ['low'=>'Rendah','medium'=>'Sedang','high'=>'Tinggi'];
const ISTATUS = ['open'=>'Terbuka','in_progress'=>'Diproses','resolved'=>'Selesai'];
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function setting($k,$d=''){static $c=null;global $pdo;if($c===null){$c=[];try{foreach($pdo->query("SELECT k,v FROM site_settings") as $r)$c[$r['k']]=$r['v'];}catch(PDOException $e){}}return (($c[$k]??'')!=='')?$c[$k]:$d;}
function wa_link($t=''){return 'https://wa.me/'.preg_replace('/\D/','',setting('wa_number',WA_NUMBER)).($t!==''?'?text='.rawurlencode($t):'');}
function rupiah($n){return ($n===null||$n==='')?((($_SESSION['lang']??'id')==='en')?'Contact us':'Hubungi kami'):'Rp '.number_format((float)$n,0,',','.');}
function csrf_field(){ if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(16)); return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function csrf_check(){ if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')) die('Token tidak valid, muat ulang halaman.');}
function flash($m=null){ if($m!==null){$_SESSION['flash']=$m;return;} $f=$_SESSION['flash']??''; unset($_SESSION['flash']); return $f;}
function require_login(array $roles=[]){
  if(empty($_SESSION['user'])){header('Location: ../login.php');exit;}
  if($roles && !in_array($_SESSION['user']['role'],$roles,true)){http_response_code(403);die('Akses ditolak untuk peran Anda.');}
}
function stock_status($i){
  $en = ($_SESSION['lang'] ?? 'id') === 'en';
  if($i['condition_status']==='damaged')return [$en?'Damaged':'Rusak','bad'];
  if($i['stock_qty']<=$i['min_stock'])return [$en?'Low stock':'Stok menipis','warn'];
  return [$en?'In stock':'Tersedia','ok'];
}
function sync_status($pdo,$id){
  $pdo->prepare("UPDATE items SET condition_status = CASE WHEN condition_status='damaged' THEN 'damaged' WHEN stock_qty<=min_stock THEN 'low_stock' ELSE 'normal' END WHERE id=?")->execute([$id]);
}
function photo_html($it,$base){
  return $it['photo'] ? '<img src="'.$base.'uploads/'.e($it['photo']).'" alt="'.e($it['name']).'" loading="lazy">' : '<div class="ph">🥥</div>';
}
function lang_switcher_html(){
  $qs_id = $_GET; $qs_id['lang'] = 'id';
  $qs_en = $_GET; $qs_en['lang'] = 'en';
  $l = $_SESSION['lang'] ?? 'id';
  return '<span class="lang-sw" style="margin-left:8px;font-size:.85rem;border:1px solid #cbd5e1;border-radius:6px;padding:3px 8px;display:inline-flex;gap:6px;align-items:center">'
       . '<a href="?'.e(http_build_query($qs_id)).'" style="font-weight:'.($l==='id'?'700':'400').';text-decoration:none">ID</a>'
       . '<span style="opacity:.4">|</span>'
       . '<a href="?'.e(http_build_query($qs_en)).'" style="font-weight:'.($l==='en'?'700':'400').';text-decoration:none">EN</a>'
       . '</span>';
}
function page_head($title,$base='',$admin=false){
  $u=$_SESSION['user']??null;
  $lang=$_SESSION['lang']??'id';
  echo '<!DOCTYPE html><html lang="'.e($lang).'"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' - '.SITE_NAME.'</title><link rel="stylesheet" href="'.$base.'assets/css/style.css"></head><body>';
  echo '<header class="top"><div class="wrap bar"><a class="brand" href="'.($admin?'dashboard.php':$base.'index.php').'">🥥 '.SITE_NAME.($admin?' <small>Panel</small>':'').'</a><button class="burger" onclick="document.getElementById(\'nav\').classList.toggle(\'open\')" aria-label="Menu">☰</button><nav id="nav">';
  if($admin){
    echo '<a href="dashboard.php">Dashboard</a><a href="items.php">Stok &amp; Katalog</a><a href="orders.php">Pesanan</a><a href="issues.php">Kendala</a>';
    if($u&&in_array($u['role'],['owner','admin']))echo '<a href="highlights.php">Tampilan Beranda</a><a href="settings.php">Pengaturan Situs</a>';
    if($u&&$u['role']==='owner')echo '<a href="users.php">Akun Tim</a>';
    echo '<a href="../index.php">Lihat Situs</a><a href="logout.php">Keluar ('.e($u['name']??'').')</a>';
  } else {
    echo '<a href="'.$base.'index.php">'.t('nav_home').'</a>'
       . '<a href="'.$base.'catalog.php">'.t('nav_catalog').'</a>'
       . '<a href="'.$base.'track.php">'.t('nav_track').'</a>'
       . '<a href="'.$base.'index.php#kontak">'.t('nav_contact').'</a>'
       . ($u?'<a href="'.$base.'admin/dashboard.php">Dashboard</a><a href="'.$base.'admin/logout.php">'.t('nav_logout').'</a>':'<a class="navbtn" href="'.$base.'login.php">'.t('nav_login').'</a>');
  }
  echo '</nav></div></header><main class="wrap">';
  if($f=flash())echo '<div class="alert">'.e($f).'</div>';
}
function page_foot(){
  $lang = $_SESSION['lang'] ?? 'id';
  echo '</main><footer><div class="wrap">© '.date('Y').' '.SITE_NAME.' · Gamping, Sleman, Yogyakarta</div></footer>';
  if ($lang === 'en') {
    echo '<style>iframe.skiptranslate,.goog-te-banner-frame,.VIpgJd-ZVi9od-ORHb-OEVmcd,.goog-te-gadget-icon,#goog-gt-tt{display:none!important;visibility:hidden!important;height:0!important}html,body{top:0!important;margin-top:0!important;position:static!important}</style>
    <div id="google_translate_element" style="display:none"></div>
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const exactDict = {
          "Beranda": "Home", "Katalog": "Catalog", "Katalog Produk": "Product Catalog",
          "Lacak Pesanan": "Track Order", "Kontak": "Contact", "Hubungi Kami": "Contact Us",
          "Hubungi kami": "Contact us", "Masuk": "Login", "Masuk Akun": "Account Login",
          "Keranjang": "Cart", "Keranjang Belanja": "Shopping Cart",
          "Pesanan Saya": "My Orders", "Keluar": "Logout", "Daftar": "Register",
          "Daftar Akun": "Create Account", "Daftar sekarang": "Register now",
          "Belum punya akun?": "Don\'t have an account?", "Sudah punya akun?": "Already have an account?",
          "Belanja Sekarang →": "Shop Now →", "Belanja Sekarang": "Shop Now",
          "Lihat Produk →": "View Products →", "Lihat Produk": "View Products",
          "Tanya Sekarang →": "Inquire Now →", "Tanya Sekarang": "Inquire Now",
          "Lihat Semua Katalog": "View All Catalog", "Lihat Semua": "View All",
          "Produk Unggulan": "Featured Products", "Produk Pilihan": "Featured Products",
          "Kategori Material": "Material Categories", "Pasar Internasional": "International Market",
          "Siap Kirim untuk Ekspor": "Ready to Ship for Export",
          "Grosir & Retail": "Wholesale & Retail",
          "Untuk Hotel, Kafe & Interior": "For Hotels, Cafes & Interiors",
          "Tentang Kami": "About Us", "Kontak & Pemesanan": "Contact & Ordering",
          "Alamat Workshop": "Workshop Address", "Jam Operasional": "Operating Hours",
          "Tambah ke Keranjang": "Add to Cart", "Buat Pesanan": "Place Order",
          "Lanjut ke Checkout": "Proceed to Checkout", "Tersedia": "In Stock",
          "Stok menipis": "Low Stock", "Rusak": "Damaged", "Kayu": "Wood",
          "Serat Alam": "Natural Fiber", "Campuran": "Mixed Material",
          "Fiber Semen": "Fiber Cement", "Lainnya": "Others",
          "Semua Kategori": "All Categories", "Semua": "All", "Cari": "Search",
          "Filter": "Filter", "Reset": "Reset", "Kode Pesanan": "Order Code", "Capaian Produksi": "Production Output",
          "Cek Status": "Check Status", "Detail Produk": "Product Details",
          "Deskripsi": "Description", "Spesifikasi": "Specifications",
          "Ukuran": "Dimensions", "Stok": "Stock", "Asal Bahan": "Material Origin",
          "Kategori": "Category", "Jumlah": "Quantity", "Subtotal": "Subtotal",
          "Total": "Total", "Kembali ke Katalog": "Back to Catalog",
          "Pesan via WhatsApp": "Order via WhatsApp", "Chat WhatsApp": "Chat on WhatsApp"
        };

        const phrasePairs = [
          ["Handmade dari Gamping, Sleman · Sejak 1998", "Handmade in Gamping, Sleman · Since 1998"],
          ["Kerajinan Kayu & Serat Kelapa dari Sleman, Yogyakarta", "Wood & Coconut Fiber Handicrafts from Sleman, Yogyakarta"],
          ["pengrajin sejak 1998 di Gamping, Sleman. Melayani pemesanan ekspor dan domestik.", "artisans since 1998 in Gamping, Sleman. Serving domestic and export orders."],
          ["Berpengalaman mengirim ke Eropa dan Jepang dengan packing aman untuk kargo.", "Experienced in shipping to Europe and Japan with cargo-safe packaging."],
          ["Dekorasi bahan alami untuk kebutuhan usaha maupun rumah, bisa dipesan langsung.", "Natural material decorations for commercial spaces or homes, available for direct order."],
          ["Karya Alam, Dibuat dengan Hati", "Nature\'s Craft, Made with Heart"],
          ["Ketik 5 karakter di atas", "Type the 5 characters above"],
          ["Kode Keamanan (klik gambar untuk ganti kode)", "Security Code (click image to refresh)"],
          ["Cari nama produk atau SKU...", "Search product name or SKU..."],
          ["Masukkan kode pesanan Anda", "Enter your order code"]
        ];

        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
        let node;
        while ((node = walker.nextNode())) {
          const raw = node.nodeValue;
          const trimmed = raw.trim();
          if (!trimmed) continue;

          if (exactDict[trimmed]) {
            node.nodeValue = raw.replace(trimmed, exactDict[trimmed]);
            continue;
          }

          // Terjemahkan pola angka dinamis seperti "499 Produk" -> "499 Products"
          if (/^\d+\s+Produk$/i.test(trimmed)) {
            node.nodeValue = raw.replace(/Produk/i, "Products");
            continue;
          }

          let updated = raw;
          for (const [idStr, enStr] of phrasePairs) {
            if (updated.includes(idStr)) {
              updated = updated.replace(idStr, enStr);
            }
          }
          const normalized = trimmed.replace(/\s+/g, " ");
          for (const [idStr, enStr] of phrasePairs) {
            if (normalized === idStr) {
              updated = enStr;
              break;
            }
          }
          if (updated !== raw) node.nodeValue = updated;
        }
      });

      // Fallback otomatis untuk paragraf database (deskripsi produk & profil)
      document.cookie = "googtrans=/id/en; path=/";
      function googleTranslateElementInit() {
        new google.translate.TranslateElement({pageLanguage: "id", includedLanguages: "en", autoDisplay: false}, "google_translate_element");
      }
    </script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>';
  } else {
    echo '<script>document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";</script>';
  }
  echo '</body></html>';
}
function card($it,$base=''){
  [$l,$c]=stock_status($it);
  $catLabel = CATS[$it['material_category']] ?? 'Lainnya';
  if (($_SESSION['lang'] ?? 'id') === 'en') {
    $enCats = ['Kayu'=>'Wood','Serat Alam'=>'Natural Fiber','Campuran'=>'Mixed','Lainnya'=>'Other','Fiber Semen'=>'Fiber Cement'];
    $catLabel = $enCats[$catLabel] ?? $catLabel;
  }
  return '<a class="card" href="'.$base.'product.php?id='.$it['id'].'"><div class="img">'.photo_html($it,$base).'</div><div class="cb"><span class="tag">'.e($catLabel).'</span><h3>'.e($it['name']).'</h3><p class="muted">'.e($it['sku']).' · '.e($it['origin_region']).'</p><p><b>'.rupiah($it['price']).'</b> <span class="b '.$c.'">'.$l.'</span></p></div></a>';
}

require_once __DIR__.'/shop.php';