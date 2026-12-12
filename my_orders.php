<?php require 'includes/init.php';
cust_require('my_orders.php');shop_guard($pdo);
$c=cust();$id=(int)($_GET['id']??0);$o=null;
if($id){$s=$pdo->prepare("SELECT * FROM orders WHERE id=? AND customer_id=?");$s->execute([$id,$c['id']]);$o=$s->fetch();}

// --- PROSES KONFIRMASI PEMBAYARAN OLEH PEMBELI ---
if($o && $_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='confirm_payment'){
 csrf_check();
 $info=trim($_POST['payment_info']??'');
 if($info===''){
  flash('Mohon isi detail pengirim dan nomor referensi transfer.');
 }else{
  $pdo->prepare("UPDATE orders SET payment_status='pending_verification', payment_info=? WHERE id=? AND customer_id=?")
      ->execute([$info,$id,$c['id']]);
  $pdo->prepare("INSERT INTO order_stage_logs (order_id,stage,processed_qty,notes,updated_by) VALUES (?,?,0,?,NULL)")
      ->execute([$id,$o['current_stage'],'Pembeli mengirim konfirmasi pembayaran: '.$info]);
  flash('Konfirmasi pembayaran terkirim! Admin akan memverifikasi mutasi rekening.');
  header('Location: my_orders.php?id='.$id);exit;
 }
}

page_head('Pesanan Saya'); echo '<div class="shop">';
if($o){
 $s=$pdo->prepare("SELECT oi.*,i.name,i.sku,i.unit FROM order_items oi JOIN items i ON i.id=oi.item_id WHERE oi.order_id=?");$s->execute([$id]);$its=$s->fetchAll();
 $keys=array_keys(STAGES);$cur=array_search($o['current_stage'],$keys);
 $ship=(float)($o['shipping_cost']??0);
 $grand=(float)$o['total_amount']+$ship;
 $pstat=$o['payment_status']??'unpaid';
 $isExport=($o['market_type']??'')==='export';
 $msg="Halo Admin Kelapa Aren Handy Craft, saya sudah membuat pesanan {$o['order_code']} atas nama {$c['name']} (Total: ".rupiah($grand)."). Berikut konfirmasi pembayaran/pesanan saya.";
?>
<p><a href="my_orders.php">← Semua pesanan</a></p>
<?php if(!empty($_GET['new']))echo '<div class="ok-banner"><b>Pesanan berhasil dibuat!</b> Simpan kode <b>'.e($o['order_code']).'</b>. Silakan lakukan pembayaran sesuai instruksi invoice di bawah ini.</div>';?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
 <h1 style="margin:0"><?=e($o['order_code'])?></h1>
 <?php if($pstat==='paid'): ?>
  <span class="pill" style="background:#dcfce7;color:#166534;font-weight:600;">✅ Lunas (Verified)</span>
 <?php elseif($pstat==='pending_verification'): ?>
  <span class="pill warn" style="background:#fef3c7;color:#92400e;font-weight:600;">⏳ Menunggu Verifikasi Pembayaran</span>
 <?php else: ?>
  <span class="pill" style="background:#fee2e2;color:#b91c1c;font-weight:600;">💳 Belum Dibayar</span>
 <?php endif; ?>
</div>

<div class="panel" style="margin-top:12px;">
 <div class="shop-steps"><?php foreach($keys as $n=>$k)echo '<div class="'.($n<$cur?'done':($n==$cur?'cur':'')).'">'.STAGES[$k].'</div>';?></div>
 <p>Progres: <b><?=$o['completed_qty']?></b> dari <?=$o['target_qty']?> pcs · Dibutuhkan: <?=e($o['deadline'])?> · Tujuan: <b><?=e($o['destination'])?></b> (<?=$isExport?'Ekspor':'Domestik'?>)</p>
 <div class="tw"><table><tr><th>Produk</th><th>Jumlah</th><th>Harga</th></tr>
 <?php foreach($its as $i)echo '<tr><td>'.e($i['name']).'<br><span class="muted">'.e($i['sku']).'</span></td><td>'.$i['qty'].' '.e($i['unit']).'</td><td>'.rupiah($i['unit_price']).'</td></tr>';?>
 </table></div>

 <div style="margin-top:12px;border-top:1px solid #e5e7eb;padding-top:10px;">
  <div class="sum-row"><span>Subtotal Produk</span><span><?=rupiah($o['total_amount'])?></span></div>
  <div class="sum-row"><span>Ongkos Kirim <?=$isExport?'Internasional (Ekspor)':''?></span><span><?=$ship>0?rupiah($ship):'<span class="muted">Dikonfirmasi admin (atau sesuai kesepakatan)</span>'?></span></div>
  <div class="sum-row total" style="font-size:1.1rem;"><span>Total Tagihan</span><span><?=rupiah($grand)?></span></div>
 </div>

 <p class="muted" style="margin-top:12px;">Alamat Pengiriman:<br><?=nl2br(e($o['shipping_address']))?></p>
</div>

<!-- KOTAK INSTRUKSI PEMBAYARAN & KONFIRMASI -->
<div class="panel" style="margin-top:14px;border-left:4px solid #15803d;">
 <h3 style="margin-top:0">💳 Instruksi Pembayaran Resmi</h3>
 <?php if($isExport): ?>
  <p>Untuk keamanan transaksi nominal besar &amp; pengiriman luar negeri (<b>Ekspor</b>), pembayaran dilakukan melalui <b>International Wire Transfer (SWIFT)</b> atau <b>Wise (TransferWise)</b> ke rekening resmi kami:</p>
  <div style="background:#f8fafc;padding:12px;border-radius:8px;border:1px solid #e2e8f0;font-size:0.95rem;line-height:1.6;">
   <b>Bank Name:</b> Bank Mandiri / Bank Central Asia (BCA) — Indonesia<br>
   <b>Account Name:</b> Kelapa Aren Handy Craft<br>
   <b>Account Number:</b> 137-00-XXXXXXX-X <i>(Sesuaikan di setting)</i><br>
   <b>SWIFT / BIC Code:</b> <code>BMRIIDJA</code> (Mandiri) / <code>CENAIDJA</code> (BCA)<br>
   <b>Berita Transfer (Reference):</b> <code><?=e($o['order_code'])?></code><br>
   <span class="muted" style="font-size:0.85rem;">💡 Tip untuk pembeli luar negeri: Anda dapat mentransfer via <b>Wise</b> langsung ke rekening IDR di atas untuk kurs terbaik dan proses cepat.</span>
  </div>
 <?php else: ?>
  <p>Silakan lakukan transfer bank ke rekening resmi berikut dengan mencantumkan kode pesanan <b><?=e($o['order_code'])?></b> pada berita transfer:</p>
  <div style="background:#f8fafc;padding:12px;border-radius:8px;border:1px solid #e2e8f0;font-size:0.95rem;line-height:1.6;">
   <b>Bank:</b> Bank Mandiri / BCA<br>
   <b>Atas Nama:</b> Kelapa Aren Handy Craft<br>
   <b>No. Rekening:</b> 137-00-XXXXXXX-X<br>
   <b>Nominal Transfer:</b> <b><?=rupiah($grand)?></b>
  </div>
 <?php endif; ?>

 <?php if($pstat!=='paid'): ?>
  <form method="post" class="fm" style="margin-top:14px;padding-top:12px;border-top:1px solid #e5e7eb;">
   <?=csrf_field()?>
   <input type="hidden" name="action" value="confirm_payment">
   <label><b>Konfirmasi Sudah Transfer</b> (Isi Nama Pengirim, Bank/Wise, &amp; No. Referensi Transaksi):</label>
   <textarea name="payment_info" rows="2" required placeholder="Contoh: Transfer via Wise a.n. John Doe, Ref #W12345678, nominal Rp <?=number_format($grand,0,',','.')?>"><?=e($o['payment_info']??'')?></textarea>
   <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px;">
    <button class="btn">Kirim Konfirmasi Pembayaran</button>
    <a class="btn wa" target="_blank" rel="noopener" href="<?=e(wa_link($msg))?>">Kirim Bukti Resi via WhatsApp</a>
   </div>
  </form>
 <?php else: ?>
  <p style="margin-top:12px;color:#166534;"><b>Pembayaran telah dikonfirmasi lunas oleh admin.</b> Catatan transfer: <?=e($o['payment_info']??'-')?></p>
 <?php endif; ?>
</div>

<?php } else {
 $s=$pdo->prepare("SELECT * FROM orders WHERE customer_id=? ORDER BY id DESC");$s->execute([$c['id']]);$rows=$s->fetchAll();
 echo '<h1>Pesanan Saya</h1>';
 if(!$rows)echo '<div class="panel empty"><p>Belum ada pesanan.</p><a class="btn" href="catalog.php">Belanja Sekarang</a></div>';
 else{echo '<div class="panel tw"><table><tr><th>Kode</th><th>Tahap</th><th>Pembayaran</th><th>Total</th><th></th></tr>';
  foreach($rows as $r){
   $ps=$r['payment_status']??'unpaid';
   $badge=$ps==='paid'?'<span class="pill" style="background:#dcfce7;color:#166534;">Lunas</span>':($ps==='pending_verification'?'<span class="pill warn">Verifikasi</span>':'<span class="pill" style="background:#fee2e2;color:#b91c1c;">Belum Bayar</span>');
   $tot=(float)$r['total_amount']+(float)($r['shipping_cost']??0);
   echo '<tr><td><b>'.e($r['order_code']).'</b><br><span class="muted">'.e(substr($r['created_at'],0,10)).'</span></td><td>'.STAGES[$r['current_stage']].'</td><td>'.$badge.'</td><td>'.rupiah($tot).'</td><td><a class="btn sm out" href="my_orders.php?id='.$r['id'].'">Detail &amp; Bayar</a></td></tr>';
  }
  echo '</table></div>';}
}
echo '</div>'; page_foot();