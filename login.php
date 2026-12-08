<?php require 'includes/init.php';shop_guard($pdo);
$next=safe_next($_GET['next']??$_POST['next']??'my_orders.php');
if(cust()){header('Location: '.$next);exit;}
$err='';$email='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $email=strtolower(trim($_POST['email']??''));
  $ans=trim($_POST['captcha']??'');
  $valid=$_SESSION['cust_cap']??'';
  unset($_SESSION['cust_cap']);

  if($valid==='' || strcasecmp($ans,$valid)!==0){
    $err='Kode keamanan CAPTCHA salah atau kedaluwarsa.';
  } else {
    $s=$pdo->prepare("SELECT * FROM customers WHERE email=?");
    $s->execute([$email]);
    $c=$s->fetch();
    if($c&&$c['password']&&password_verify($_POST['password']??'',$c['password'])){
      session_regenerate_id(true);
      $_SESSION['cust']=['id'=>$c['id'],'name'=>$c['name']];
      header('Location: '.$next);exit;
    }
    sleep(2);
    $err='Email atau password salah.';
  }
}
page_head('Masuk Pembeli'); ?>
<div class="shop"><div class="panel auth"><h2 style="margin-top:0">Masuk Akun Pembeli</h2>
<?php if($err)echo '<div class="alert err">'.e($err).'</div>';?>
<form class="fm" method="post"><?=csrf_field()?><input type="hidden" name="next" value="<?=e($next)?>">
  <div><label>Email</label><input type="email" name="email" required autofocus value="<?=e($email)?>"></div>
  <div><label>Password</label><input type="password" name="password" required></div>
  <div>
    <label>Kode Keamanan (klik gambar untuk ganti kode)</label>
    <div style="display:flex;gap:10px;align-items:center;margin-bottom:6px">
      <img src="captcha.php?t=cust&r=<?=random_int(100,999)?>" alt="CAPTCHA" style="border:1px solid #ccc;border-radius:6px;cursor:pointer" onclick="this.src='captcha.php?t=cust&r='+Math.random()">
    </div>
    <input name="captcha" placeholder="Ketik 5 karakter di atas" maxlength="5" autocomplete="off" required>
  </div>
  <button class="btn">Masuk</button>
</form>
<p class="muted">Belum punya akun? <a href="register.php?next=<?=urlencode($next)?>">Daftar sekarang</a></p></div></div>
<?php page_foot();