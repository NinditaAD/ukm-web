<?php require '../includes/init.php';
if(!empty($_SESSION['user'])){header('Location: dashboard.php');exit;}
$err='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $ans=trim($_POST['captcha']??'');
  $valid=$_SESSION['admin_cap']??'';
  unset($_SESSION['admin_cap']); // Hanguskan kode lama setelah dicek

  if($valid==='' || strcasecmp($ans,$valid)!==0){
    $err='Kode keamanan CAPTCHA salah atau kedaluwarsa.';
  } else {
    $s=$pdo->prepare("SELECT * FROM users WHERE username=?");
    $s->execute([trim($_POST['username']??'')]);
    $u=$s->fetch();
    if($u&&$u['password']&&password_verify($_POST['password']??'',$u['password'])){
      session_regenerate_id(true);
      $_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];
      header('Location: dashboard.php');exit;
    }
    sleep(2);
    $err='Username atau password salah.';
  }
}
page_head('Login Tim','../'); ?>
<div class="box login"><h2>Login Tim</h2><?php if($err)echo '<div class="alert err">'.e($err).'</div>';?>
<form class="f" method="post"><?=csrf_field()?>
  <div><label>Username</label><input name="username" required autofocus></div>
  <div><label>Password</label><input type="password" name="password" required></div>
  <div>
    <label>Kode Keamanan (klik gambar untuk ganti kode)</label>
    <div style="display:flex;gap:10px;align-items:center;margin-bottom:6px">
      <img src="../captcha.php?t=admin&r=<?=random_int(100,999)?>" alt="CAPTCHA" style="border:1px solid #ccc;border-radius:6px;cursor:pointer" onclick="this.src='../captcha.php?t=admin&r='+Math.random()">
    </div>
    <input name="captcha" placeholder="Ketik 5 karakter di atas" maxlength="5" autocomplete="off" required>
  </div>
  <button class="btn">Masuk</button>
</form></div>
<?php page_foot();