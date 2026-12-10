<?php require 'includes/init.php'; shop_guard($pdo);
$next = safe_next($_GET['next'] ?? $_POST['next'] ?? 'my_orders.php');

// Jika sudah login sebagai pembeli
if (cust()) {
    header('Location: ' . $next);
    exit;
}

// Jika sudah login sebagai staff (owner / admin / produksi)
if (!empty($_SESSION['user']) && in_array($_SESSION['user']['role'] ?? '', ['owner', 'admin', 'produksi'])) {
    header('Location: admin/dashboard.php');
    exit;
}

$err = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $ans   = trim($_POST['captcha'] ?? '');
    $valid = $_SESSION['cust_cap'] ?? '';
    unset($_SESSION['cust_cap']);

    if ($valid === '' || strcasecmp($ans, $valid) !== 0) {
        $err = 'Kode keamanan CAPTCHA salah atau kedaluwarsa.';
    } else {
        $pass = $_POST['password'] ?? '';

        // 1. CEK KE TABEL USERS (Role: owner, admin, produksi)
        $su = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $su->execute([$email]);
        $usr = $su->fetch();

        if ($usr && !empty($usr['password']) && password_verify($pass, $usr['password'])) {
            session_regenerate_id(true);
            $staffSession = [
                'id'       => $usr['id'],
                'name'     => $usr['name'],
                'username' => $usr['username'],
                'role'     => $usr['role'] // 'owner', 'admin', atau 'produksi'
            ];

            $_SESSION['user']  = $staffSession;
            $_SESSION['admin'] = $staffSession;

            header('Location: admin/dashboard.php');
            exit;
        }

        // 2. CEK KE TABEL CUSTOMERS (Role: customer)
        $sc = $pdo->prepare("SELECT * FROM customers WHERE email = ? LIMIT 1");
        $sc->execute([$email]);
        $c = $sc->fetch();

        if ($c && !empty($c['password']) && password_verify($pass, $c['password'])) {
            session_regenerate_id(true);
            $_SESSION['cust'] = [
                'id'   => $c['id'],
                'name' => $c['name'],
                'role' => 'customer'
            ];

            header('Location: ' . $next);
            exit;
        }

        sleep(2);
        $err = 'Email atau password salah.';
    }
}

page_head('Masuk Akun'); ?>
<div class="shop"><div class="panel auth"><h2 style="margin-top:0">Masuk Akun</h2>
<?php if ($err) echo '<div class="alert err">' . e($err) . '</div>'; ?>
<form class="fm" method="post"><?= csrf_field() ?><input type="hidden" name="next" value="<?= e($next) ?>">
  <div><label>Email</label><input type="email" name="email" required autofocus value="<?= e($email) ?>"></div>
  <div><label>Password</label><input type="password" name="password" required></div>
  <div>
    <label>Kode Keamanan (klik gambar untuk ganti kode)</label>
    <div style="display:flex;gap:10px;align-items:center;margin-bottom:6px">
      <img src="captcha.php?t=cust&r=<?= random_int(100, 999) ?>" alt="CAPTCHA" style="border:1px solid #ccc;border-radius:6px;cursor:pointer" onclick="this.src='captcha.php?t=cust&r='+Math.random()">
    </div>
    <input name="captcha" placeholder="Ketik 5 karakter di atas" maxlength="5" autocomplete="off" required>
  </div>
  <button class="btn">Masuk</button>
</form>
<p class="muted">Belum punya akun? <a href="register.php?next=<?= urlencode($next) ?>">Daftar sekarang</a></p></div></div>
<?php page_foot();