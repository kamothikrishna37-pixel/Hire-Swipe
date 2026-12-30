<?php require __DIR__.'/includes/core.php';
$m=$_GET['m']??'login';$role=($_GET['role']??'')==='employer'?'employer':'candidate';$err='';
if($m==='logout'){$_SESSION=[];session_destroy();go('index.php');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=strtolower(post('email'));$pw=(string)($_POST['password']??'');
 if($m==='register'){
  if(!filter_var($email,FILTER_VALIDATE_EMAIL))$err='Enter a valid email address.';
  elseif(!preg_match('/^\+?[0-9 ()-]{7,20}$/',post('phone')))$err='Enter a valid phone number.';
  elseif(strlen($pw)<8)$err='Use at least 8 characters for your password.';
  elseif($pw!==($_POST['confirm']??''))$err='The passwords do not match.';
  elseif(q('SELECT 1 FROM users WHERE email=?',[$email])->fetch())$err='That email is already registered. Sign in instead.';
  else{q('INSERT INTO users(role,email,phone,password_hash) VALUES(?,?,?,?)',[$role,$email,post('phone'),password_hash($pw,PASSWORD_DEFAULT)]);
   $id=$db->lastInsertId();q('INSERT INTO profiles(user_id) VALUES(?)',[$id]);session_regenerate_id(true);$_SESSION['uid']=$id;go('onboard.php');}
 }else{
  $u=q('SELECT id,password_hash FROM users WHERE email=?',[$email])->fetch();
  if($u&&password_verify($pw,$u['password_hash'])){session_regenerate_id(true);$_SESSION['uid']=$u['id'];go('dashboard.php');}
  sleep(1);$err='Email or password is incorrect.';
 }
}
top($m==='register'?'Sign up':'Sign in',true); if($err) echo '<p class="msg">'.e($err).'</p>'; ?>
<form method="post"><?=csrf()?>
<input type="email" name="email" placeholder="Email" aria-label="Email" required value="<?=e(post('email'))?>">
<?php if($m==='register'):?><input name="phone" placeholder="Phone Number" aria-label="Phone number" required value="<?=e(post('phone'))?>"><?php endif?>
<input type="password" name="password" placeholder="Password" aria-label="Password" required>
<?php if($m==='register'):?><input type="password" name="confirm" placeholder="Confirm Password" aria-label="Confirm password" required><button class="btn">Sign up</button><p>Already have an account? <a href="auth.php">Sign in</a></p>
<?php else:?><button class="btn">Sign in</button><p><a href="forgot_password.php">Forgot password?</a></p><p>Don’t have an account? <a href="index.php">Sign up</a></p><?php endif?></form>
<?php bottom(true);
