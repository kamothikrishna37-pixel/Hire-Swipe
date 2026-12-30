<?php require __DIR__.'/includes/core.php';$t=is_string($_GET['token']??'')?($_GET['token']??''):'';$err='';
$id=q('SELECT user_id FROM password_resets WHERE token_hash=? AND expires_at>NOW()',[hash('sha256',$t)])->fetchColumn();
if($id&&$_SERVER['REQUEST_METHOD']==='POST'){$pw=(string)($_POST['password']??'');
 if(strlen($pw)<8||$pw!==($_POST['confirm']??''))$err='Enter matching passwords of at least 8 characters.';
 else{q('UPDATE users SET password_hash=? WHERE id=?',[password_hash($pw,PASSWORD_DEFAULT),$id]);q('DELETE FROM password_resets WHERE user_id=?',[$id]);$_SESSION['msg']='Password changed.';go('auth.php');}}
top('Reset password',true);if($err)echo '<p class="msg">'.$err.'</p>';
if(!$id)echo '<p class="msg">This link is invalid or has expired.</p><a href="forgot_password.php">Request a new link</a>';
else echo '<form method="post">'.csrf().'<input type="password" name="password" placeholder="New password" aria-label="New password" required><input type="password" name="confirm" placeholder="Confirm password" aria-label="Confirm password" required><button class="btn">Change password</button></form>';
bottom(true);
