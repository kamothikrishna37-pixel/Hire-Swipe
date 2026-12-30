<?php require __DIR__.'/includes/core.php';$link='';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){$msg='If that email is registered, a reset link has been sent.';
 $u=q('SELECT id,email FROM users WHERE email=?',[strtolower(post('email'))])->fetch();
 if($u){$t=bin2hex(random_bytes(32));q('REPLACE INTO password_resets VALUES(?,?,DATE_ADD(NOW(),INTERVAL 1 HOUR))',[$u['id'],hash('sha256',$t)]);
  $url=rtrim(env('APP_URL'),'/').'/reset_password.php?token='.$t;
  if(env('DEV')==='1'&&in_array($_SERVER['REMOTE_ADDR'],['127.0.0.1','::1']))$link=$url;else @mail($u['email'],'Reset your HireSwipe password',$url);}}
top('Forgot password',true);if($msg)echo '<p class="msg">'.$msg.'</p>';if($link)echo '<p class="msg">Local test mode: <a href="'.e($link).'">open reset link</a></p>';
echo '<form method="post">'.csrf().'<input type="email" name="email" placeholder="Email" aria-label="Email" required><button class="btn">Send reset link</button><p><a href="auth.php">Back to sign in</a></p></form>';bottom(true);
