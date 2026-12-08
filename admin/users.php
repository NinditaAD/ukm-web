<?php require '../includes/init.php';require_login(['owner']);
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$a=$_POST['action'];
 try{
 if($a==='add'){$pdo->prepare("INSERT INTO users (name,username,password,role) VALUES (?,?,?,?)")->execute([trim($_POST['name']),trim($_POST['username']),password_hash($_POST['password'],PASSWORD_DEFAULT),$_POST['role']]);flash('Akun dibuat.');}
 elseif($a==='pass'&&strlen($_POST['password'])>=6){$pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($_POST['password'],PASSWORD_DEFAULT),(int)$_POST['id']]);flash('Password diganti.');}
 elseif($a==='del'&&(int)$_POST['id']!==$_SESSION['user']['id']){$pdo->prepare("DELETE FROM users WHERE id=?")->execute([(int)$_POST['id']]);flash('Akun dihapus.');}
 }catch(PDOException $e){flash('Gagal (username mungkin sudah dipakai).');}
 header('Location: users.php');exit;}
$rows=$pdo->query("SELECT * FROM users ORDER BY id")->fetchAll();
page_head('Akun Tim','../',true); ?>
<h1>Akun Tim</h1><div class="box tw"><table><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Ganti password / hapus</th></tr>
<?php foreach($rows as $u)echo '<tr><td>'.e($u['name']).'</td><td>'.e($u['username']).'</td><td>'.e($u['role']).'</td><td><form class="row" method="post">'.csrf_field().'<input type="hidden" name="id" value="'.$u['id'].'"><input type="password" name="password" placeholder="Password baru (min 6)"><button class="btn sm" name="action" value="pass">Ganti</button><button class="btn sm red" name="action" value="del" onclick="return confirm(\'Hapus?\')">Hapus</button></form></td></tr>';?></table></div>
<div class="box"><h2>Tambah Akun</h2><form class="f" method="post"><?=csrf_field()?><input type="hidden" name="action" value="add"><div class="row">
<div><label>Nama</label><input name="name" required></div><div><label>Username</label><input name="username" required></div><div><label>Password</label><input type="password" name="password" minlength="6" required></div>
<div><label>Peran</label><select name="role"><option value="admin">admin</option><option value="produksi">produksi</option><option value="owner">owner</option></select></div></div><div><button class="btn">Buat</button></div></form></div>
<?php page_foot();
