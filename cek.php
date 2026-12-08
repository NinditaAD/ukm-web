<?php
// Halaman cek instalasi. Buka http://localhost/umkm/cek.php lalu HAPUS file ini sebelum dipublikasikan.
$ok=fn($b)=>$b?'<b style="color:#1d6b34">OK</b>':'<b style="color:#b3372b">GAGAL</b>';
echo '<meta charset="utf-8"><body style="font-family:system-ui;max-width:640px;margin:30px auto;line-height:1.7"><h2>Cek Instalasi</h2>';
echo 'PHP 8+ (versi '.PHP_VERSION.'): '.$ok(PHP_VERSION_ID>=80000).'<br>';
echo 'Ekstensi PDO PostgreSQL: '.$ok(extension_loaded('pdo_pgsql')).'<br>';
echo 'Ekstensi fileinfo (upload foto): '.$ok(extension_loaded('fileinfo')).'<br>';
echo 'Folder uploads bisa ditulis: '.$ok(is_writable(__DIR__.'/uploads')).'<br>';
try{
 require __DIR__.'/config/db.php';
 echo 'Koneksi database: '.$ok(true).'<br>';
 foreach(['users','items','orders','order_stage_logs','operational_issues','site_highlights','site_settings','customers','order_items'] as $t){
  try{$n=$pdo->query("SELECT COUNT(*) FROM \"$t\"")->fetchColumn();echo "Tabel $t: ".$ok(true)." ($n baris)<br>";}
  catch(Throwable $e){echo "Tabel $t: ".$ok(false)."<br>";}
 }
 try{$pdo->query("SELECT source,customer_id,total_amount FROM orders LIMIT 1");echo 'Kolom toko di orders: '.$ok(true).'<br>';}catch(Throwable $e){echo 'Kolom toko di orders: '.$ok(false).'<br>';}
}catch(Throwable $e){echo 'Koneksi database: '.$ok(false).' (cek DATABASE_URL / DB_* di config/db.php)<br>';}
echo '<p>Semua OK? Buka <a href="index.php">Beranda</a> atau <a href="login.php">Login Tim</a>.</p>';
