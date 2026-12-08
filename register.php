<?php require 'includes/init.php';shop_guard($pdo);
$next=safe_next($_GET['next']??$_POST['next']??'my_orders.php');
if(cust()){header('Location: '.$next);exit;}
$err='';$v=['name'=>'','email'=>'','phone'=>''];

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  foreach($v as $k=>$_)$v[$k]=trim($_POST[$k]??'');
  $v['email']=strtolower($v['email']);
  $pw=$_POST['password']??'';
  $ans=trim($_POST['captcha']??'');
  $valid=$_SESSION['reg_cap']??'';
  unset($_SESSION['reg_cap']);

  if($valid==='' || strcasecmp($ans,$valid)!==0)$err='Kode keamanan CAPTCHA salah atau kedaluwarsa.';
  elseif($v['name']===''||$v['phone']==='')$err='Nama dan nomor telepon wajib diisi.';
  elseif(!filter_var($v['email'],FILTER_VALIDATE_EMAIL))$err='Format email tidak valid.';
  elseif(strlen($pw)<6)$err='Password minimal 6 karakter.';
  elseif($pw!==($_POST['password2']??''))$err='Konfirmasi password tidak sama.';
  else{
    try{
      $st=$pdo->prepare("INSERT INTO customers (name,email,phone,password) VALUES (?,?,?,?) RETURNING id");
      $st->execute([$v['name'],$v['email'],$v['phone'],password_hash($pw,PASSWORD_DEFAULT)]);
      session_regenerate_id(true);
      $_SESSION['cust']=['id'=>(int)$st->fetchColumn(),'name'=>$v['name']];
      flash('Akun berhasil dibuat. Selamat datang!');
      header('Location: '.$next);exit;
    } catch(PDOException $e){
      $err='Email sudah terdaftar. Silakan masuk.';
    }
  }
}
page_head('Daftar Pembeli'); ?>
<div class="shop"><div class="panel auth"><h2 style="margin-top:0">Daftar Akun Pembeli</h2>
<?php if($err)echo '<div class="alert err">'.e($err).'</div>';?>
<form class="fm" method="post"><?=csrf_field()?><input type="hidden" name="next" value="<?=e($next)?>">
  <div><label>Nama lengkap / perusahaan</label><input name="name" required value="<?=e($v['name'])?>"></div>
  <div><label>Email</label><input type="email" name="email" required value="<?=e($v['email'])?>"></div>
  <div><label>No. telepon / WhatsApp</label><input name="phone" required value="<?=e($v['phone'])?>"></div>
  <div class="two"><div><label>Password (min 6)</label><input type="password" name="password" minlength="6" required></div><div><label>Ulangi password</label><input type="password" name="password2" required></div></div>
  <div>
    <label>Kode Keamanan (klik gambar untuk ganti kode)</label>
    <div style="display:flex;gap:10px;align-items:center;margin-bottom:6px">
      <img src="captcha.php?t=reg&r=<?=random_int(100,999)?>" alt="CAPTCHA" style="border:1px solid #ccc;border-radius:6px;cursor:pointer" onclick="this.src='captcha.php?t=reg&r='+Math.random()">
    </div>
    <input name="captcha" placeholder="Ketik 5 karakter di atas" maxlength="5" autocomplete="off" required>
  </div>
  <button class="btn">Daftar</button>
</form>
<p class="muted">Sudah punya akun? <a href="login.php?next=<?=urlencode($next)?>">Masuk</a></p></div></div>
<?php page_foot();