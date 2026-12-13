<?php require 'includes/init.php';
$heroTitle=setting('hero_title','Kerajinan Kayu & Serat Kelapa dari Sleman, Yogyakarta');
$heroSub=setting('hero_subtitle','Kelapa Aren Handy Craft mengolah kayu, serat alam, dan tempurung kelapa menjadi dekorasi dan kerajinan buatan tangan untuk pasar domestik dan ekspor.');
$aboutText=setting('about_text','Kami mengolah kayu, serat alam, dan tempurung kelapa menjadi produk kerajinan buatan tangan, dikelola Ibu Icha bersama pengrajin lokal Kasongan dan sekitarnya.');
$emailVal=setting('email',CONTACT_EMAIL);$addrVal=setting('address','Gamping, Sleman, Daerah Istimewa Yogyakarta');
try{$best=$pdo->query("SELECT i.*,COALESCE(SUM(oi.qty),0) sold FROM items i LEFT JOIN order_items oi ON oi.item_id=i.id WHERE i.item_type='finished_product' GROUP BY i.id ORDER BY i.is_featured DESC,sold DESC,i.id LIMIT 6")->fetchAll();}
catch(PDOException $e){$best=$pdo->query("SELECT * FROM items WHERE item_type='finished_product' ORDER BY is_featured DESC,id LIMIT 6")->fetchAll();}
$cnt=[];foreach($pdo->query("SELECT material_category c,COUNT(*) n,MAX(photo) p FROM items WHERE item_type='finished_product' GROUP BY material_category") as $r)$cnt[$r['c']]=$r;
$totalProd=array_sum(array_column($cnt,'n'));
$photoOf=function($p){return ($p&&file_exists(__DIR__.'/uploads/'.basename($p)))?'uploads/'.rawurlencode(basename($p)):null;};
$heroImg=null;foreach($best as $b){if($x=$photoOf($b['photo'])){$heroImg=[$x,$b['name']];break;}}
$cats=['wood'=>['Kayu','🪵','Olahan & dekorasi kayu'],'natural_fiber'=>['Serat Alam','🌾','Anyaman & tekstur serat'],'mixed'=>['Campuran','🥥','Kayu, serat & tempurung'],'other'=>['Lainnya','✨','Karya pilihan lainnya']];
$w=preg_split('/\s+/',trim($heroTitle));$half=(int)ceil(count($w)/2);$t1=implode(' ',array_slice($w,0,$half));$t2=implode(' ',array_slice($w,$half));
page_head('Beranda'); ?>
<section class="hero-split">
 <div class="hero-copy"><span class="hero-badge">🌿 Handmade dari Gamping, Sleman · Sejak 1998</span>
  <h1><?=e($t1)?><br><span class="accent"><?=e($t2)?></span></h1><p><?=e($heroSub)?></p>
  <div class="hero-actions"><a class="btn" href="catalog.php">Belanja Sekarang →</a><a class="btn out" href="#kontak">Hubungi Kami</a></div></div>
 <div class="hero-visual"><div class="hero-frame"><?php if($heroImg)echo '<img src="'.e($heroImg[0]).'" alt="'.e($heroImg[1]).'">'; else echo '<div class="ph">🥥</div>';?></div></div>
</section>
<nav class="catbar"><?php foreach($cats as $k=>$c)echo '<a href="catalog.php?cat='.$k.'"><span>'.$c[1].'</span> '.$c[0].'</a>';?><a href="catalog.php"><span>🛍️</span> Semua Produk</a></nav>
<section class="sec"><div class="sec-title"><h2> Kategori Kami<span class="accent"></span></h2></div>
 <div class="cat-row"><?php foreach($cats as $k=>$c){$img=$photoOf($cnt[$k]['p']??null);$n=(int)($cnt[$k]['n']??0);
  echo '<a class="cat-circle" href="catalog.php?cat='.$k.'"><span class="circle-thumb">'.($img?'<img src="'.e($img).'" alt="">':$c[1]).'</span><b>'.$c[0].'</b><small>'.$n.' Produk</small></a>';}?></div></section>
<section class="sec promo-pair">
 <div class="promo-card light"><span class="mini-tag">Pasar Internasional</span><h3>Siap Kirim untuk <span class="accent">Ekspor</span></h3><p>Berpengalaman mengirim ke Eropa dan Jepang dengan packing aman untuk kargo.</p><a class="btn sm" href="catalog.php">Lihat Produk →</a></div>
 <div class="promo-card dark"><span class="mini-tag">Grosir &amp; Retail</span><h3>Untuk Hotel, Kafe &amp; <span class="gold">Interior</span></h3><p>Dekorasi bahan alami untuk kebutuhan usaha maupun rumah, bisa dipesan langsung.</p><a class="btn sm gold" href="#kontak">Tanya Sekarang →</a></div>
</section>
<section class="sec about-grid">
 <div class="about-img"><?php if($heroImg)echo '<img src="'.e($heroImg[0]).'" alt="">'; else echo '<div class="ph">🥥</div>';?>
  <div class="about-pts"><div><b>Handmade</b><small>Pengrajin lokal</small></div><div><b>Alami</b><small>Bahan pilihan</small></div><div><b>Terpercaya</b><small>Sejak 1998</small></div></div></div>
 <div><small class="eyebrow">Tentang Kami</small><h2>Karya Alam, <span class="gold">Dibuat dengan Hati</span></h2><p class="muted"><?=nl2br(e($aboutText))?></p>
  <div class="about-metrics"><div><b>1998</b><span>Berdiri</span></div><div><b><?=$totalProd?>+</b><span>Produk</span></div><div><b>Eropa &amp; Jepang</b><span>Ekspor</span></div></div>
  <p class="sig">Ibu Icha — Pemilik, Kelapa Aren Handy Craft</p></div>
</section>
<section class="sec"><div class="sec-head"><div><small class="eyebrow">Pilihan Kami</small><h2>Produk <span class="accent">Unggulan</span></h2></div><a class="btn sm out" href="catalog.php">Lihat Semua →</a></div>
 <div class="pgrid"><?php foreach($best as $i)echo shop_card($i);?></div></section>
<section class="sec" id="lokasi">
 <div class="sec-head">
  <div><small class="eyebrow">Workshop &amp; Galeri</small><h2>Lokasi <span class="accent">Kami</span></h2></div>
  <a class="btn sm out" href="https://www.google.com/maps/search/?api=1&amp;query=<?=rawurlencode('Kelapa Aren Handy Craft, '.$addrVal)?>" target="_blank" rel="noopener">📍 Buka di Google Maps →</a>
 </div>
 <p class="muted" style="margin-top:-6px;margin-bottom:14px;"><?=e($addrVal)?></p>
 <div style="border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;box-shadow:0 4px 14px rgba(0,0,0,0.04);">
  <iframe
   title="Peta Lokasi Kelapa Aren Handy Craft"
   src="https://maps.google.com/maps?q=<?=rawurlencode('Kelapa Aren Handy Craft, '.$addrVal)?>&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
   width="100%"
   height="360"
   style="border:0;display:block;"
   loading="lazy"
   referrerpolicy="no-referrer-when-downgrade"></iframe>
 </div>
</section>
<section class="sec" id="kontak"><div class="cta-banner"><div><h2>Kontak &amp; Pemesanan</h2><p>Pesan lewat keranjang di web, atau hubungi langsung. · <?=e($addrVal)?></p></div>
 <div class="cta-btns"><a class="btn wa" href="<?=e(wa_link())?>" target="_blank" rel="noopener">WhatsApp</a><a class="btn gold" href="mailto:<?=e($emailVal)?>">Email</a></div></div></section>
<?php page_foot();
