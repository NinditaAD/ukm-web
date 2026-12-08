<?php require '../includes/init.php';require_login(['owner','admin']);
$keys=['hero_title'=>'Judul utama beranda','hero_subtitle'=>'Sub-judul beranda','about_text'=>'Tentang kami','wa_number'=>'Nomor WhatsApp (format 628xxx)','email'=>'Email pemesanan','address'=>'Alamat'];
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 try{foreach($keys as $k=>$l)$pdo->prepare("INSERT INTO site_settings (k,v) VALUES (?,?) ON CONFLICT (k) DO UPDATE SET v=EXCLUDED.v")->execute([$k,trim($_POST[$k]??'')]);flash('Pengaturan disimpan.');}
 catch(PDOException $e){flash('Tabel site_settings belum ada. Import alter_settings.sql.');}
 header('Location: settings.php');exit;}
page_head('Pengaturan Situs','../',true);?>
<h1>Pengaturan Situs</h1><p class="muted">Teks beranda dan kontak WhatsApp/Email diubah di sini, tanpa edit kode.</p>
<div class="box"><form class="f" method="post"><?=csrf_field()?>
<?php foreach($keys as $k=>$l){echo '<div><label>'.e($l).'</label>'.($k==='about_text'?'<textarea name="'.$k.'" rows="3">'.e(setting($k)).'</textarea>':'<input name="'.$k.'" value="'.e(setting($k)).'">').'</div>';}?>
<div><button class="btn">Simpan</button> <a class="btn out" href="../index.php">Lihat Beranda</a></div></form></div>
<?php page_foot();
