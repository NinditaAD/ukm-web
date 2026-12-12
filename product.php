<?php require 'includes/init.php';

$id = (int)($_GET['id'] ?? 0);
$st =$pdo->prepare("SELECT * FROM items WHERE id=? AND item_type='finished_product'");
$st->execute([$id]);
$i =$st->fetch();

if (!$i) {
    http_response_code(404);
    page_head('Tidak ditemukan');
    echo '<p>Produk tidak ditemukan. <a href="catalog.php">Kembali ke katalog</a></p>';
    page_foot();
    exit;
}

// --- PROSES SIMPAN ULASAN BARU ---
$rev_err = '';
$rev_ok = '';$uid = cust()['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_review') {
    csrf_check();
    if (!$uid) {$rev_err = 'Silakan login terlebih dahulu untuk menulis ulasan.';
    } else {
        $rating = (int)($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        if ($rating < 1 || $rating > 5) {$rev_err = 'Pilih rating bintang 1 sampai 5.';
        } else {
            $ins =$pdo->prepare("INSERT INTO product_reviews (item_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
            $ins->execute([$i['id'],$uid, $rating,$comment]);
            header("Location: product.php?id=" . $i['id'] . "&reviewed=1#ulasan");
            exit;
        }
    }
}
if (isset($_GET['reviewed'])) {$rev_ok = 'Terima kasih! Ulasan kamu berhasil ditambahkan.';
}

// --- LOGIKA STOK HABIS & STATUS BARANG ---
[$l, $c] = stock_status($i);
$stok = (int)($i['stock_qty'] ?? 0);
$out_of_stock =$stok <= 0;
$bad = ($i['condition_status'] === 'damaged') \vert{}\vert{}$out_of_stock;

// --- AMBIL DATA ULASAN & RATA-RATA RATING ---
$statSt =$pdo->prepare("SELECT COALESCE(AVG(rating),0) AS avg_r, COUNT(*) AS total_r FROM product_reviews WHERE item_id=?");
$statSt->execute([$i['id']]);
$revStat =$statSt->fetch();

$listSt =$pdo->prepare("
    SELECT r.*, COALESCE(u.name, 'Pelanggan') AS reviewer_name
    FROM product_reviews r
    LEFT JOIN customers u ON u.id = r.user_id
    WHERE r.item_id = ?
    ORDER BY r.created_at DESC
");
$listSt->execute([$i['id']]);
$reviews =$listSt->fetchAll();

page_head($i['name']);
?>
<p><a href="catalog.php">← Katalog</a></p>

<div class="det">
  <div class="card">
    <div class="img" style="<?=$out_of_stock ? 'opacity:0.65;' : ''?>"><?=photo_html($i, '')?></div>
  </div>
  <div>
    <?php if ($i['material_category'] !== 'other'): ?>
      <span class="tag"><?=e(CATS[$i['material_category']] ?? 'Fiber Semen')?></span>
    <?php endif; ?>
    <h1><?=e($i['name'])?></h1>
    <p class="muted">SKU: <?=e($i['sku'])?> · Asal: <?=e($i['origin_region'])?> · Satuan: <?=e($i['unit'])?></p>
    <p>
      <b style="font-size:1.4rem"><?=rupiah($i['price'])?></b>
      <?=$i['price'] !== null ? ' <span class="muted">/ ' . e($i['unit']) . '</span>' : ''?>
      <?php if ($out_of_stock): ?>
        <span class="b" style="background:#fee2e2;color:#b91c1c;">Stok Habis</span>
      <?php else: ?>
        <span class="b <?=$c?>"><?=$l?> (Sisa: <?=$stok?>)</span>
      <?php endif; ?>
    </p>
    <?php if (!empty($i['size_text'])): ?>
      <p class="muted" style="margin-top:-6px">📐 Ukuran: <b><?=e($i['size_text'])?></b></p>
    <?php endif; ?>
    <p><?=nl2br(e($i['description'] ?: 'Deskripsi belum tersedia.'))?></p>

    <div class="shop">
      <form method="post" action="cart.php" class="qty-add">
        <?=csrf_field()?>
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="item_id" value="<?=$i['id']?>">
        <input type="number" name="qty" min="1" max="<?=max(1, $stok)?>" value="1" aria-label="Jumlah"<?=$bad ? ' disabled' : ''?>>
        <button class="btn"<?=$bad ? ' disabled' : ''?>>
          <?=$out_of_stock ? 'Stok Habis' : '🛒 Tambah ke Keranjang'?>
        </button>
        <button class="btn alt" name="go" value="checkout"<?=$bad ? ' disabled' : ''?>>Beli Sekarang</button>
      </form>
    </div>
  </div>
</div>

<hr style="margin:2rem 0;border:none;border-top:1px solid #e5e7eb;">

<!-- BAGIAN ULASAN PRODUK -->
<section id="ulasan" style="max-width:760px;">
  <h2>⭐ Ulasan Produk (<?=number_format((float)$revStat['avg_r'], 1)?> / 5.0 · <?=$revStat['total_r']?> ulasan)</h2>

  <?php if ($rev_ok): ?>
    <p style="padding:10px 14px;background:#dcfce7;color:#166534;border-radius:8px;"><?=e($rev_ok)?></p>
  <?php endif; ?>
  <?php if ($rev_err): ?>
    <p style="padding:10px 14px;background:#fee2e2;color:#b91c1c;border-radius:8px;"><?=e($rev_err)?></p>
  <?php endif; ?>

  <?php if ($uid): ?>
    <form method="post" action="product.php?id=<?=$i['id']?>#ulasan" style="margin-bottom:1.5rem;padding:1rem;border:1px solid #e5e7eb;border-radius:10px;">
      <?=csrf_field()?>
      <input type="hidden" name="action" value="add_review">
      <label style="display:block;margin-bottom:6px;font-weight:600;">Beri Rating:</label>
      <select name="rating" required style="padding:6px 10px;border-radius:6px;border:1px solid #ccc;margin-bottom:10px;">
        <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Bagus)</option>
        <option value="4">⭐⭐⭐⭐ (4 - Bagus)</option>
        <option value="3">⭐⭐⭐ (3 - Cukup)</option>
        <option value="2">⭐⭐ (2 - Kurang)</option>
        <option value="1">⭐ (1 - Buruk)</option>
      </select>
      <label style="display:block;margin-bottom:6px;font-weight:600;">Komentar:</label>
      <textarea name="comment" rows="3" placeholder="Bagikan pengalaman kamu tentang produk ini..." style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;margin-bottom:10px;"></textarea>
      <button type="submit" class="btn">Kirim Ulasan</button>
    </form>
  <?php else: ?>
    <p class="muted" style="margin-bottom:1.5rem;">Ingin menulis ulasan? <a href="customer_login.php">Login pelanggan</a> terlebih dahulu.</p>
  <?php endif; ?>

  <?php if (!$reviews): ?>
    <p class="muted">Belum ada ulasan untuk produk ini.</p>
  <?php else: ?>
    <?php foreach ($reviews as$r): ?>
      <div style="padding:12px 0;border-bottom:1px solid #f1f5f9;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <b><?=e($r['reviewer_name'])?></b>
          <span class="muted" style="font-size:0.85rem;"><?=date('d M Y', strtotime($r['created_at']))?></span>
        </div>
        <div style="color:#f59e0b;margin:2px 0;"><?=str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5 - (int)$r['rating'])?></div>
        <?php if (!empty($r['comment'])): ?>
          <p style="margin:4px 0 0;"><?=nl2br(e($r['comment']))?></p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</section>

<?php page_foot(); ?>