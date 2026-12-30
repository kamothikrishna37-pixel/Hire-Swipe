<?php require __DIR__.'/includes/core.php'; $u=need();
if($_SERVER['REQUEST_METHOD']==='POST'){$on=array_keys((array)($_POST['on']??[]));q('UPDATE users SET prefs=? WHERE id=?',[json_encode(array_values(array_diff(array_keys(PREFS),$on))),$u['id']]);$_SESSION['msg']='Settings saved.';go('account.php?v=settings');}
if(($_GET['v']??'')==='alerts'){top('Alerts');
 $rows=q('SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC LIMIT 50',[$u['id']])->fetchAll();q('UPDATE notifications SET is_read=1 WHERE user_id=?',[$u['id']]);
 echo '<h1>Notifications</h1>';if(!$rows)echo '<p class="card">Nothing new yet.</p>';
 foreach($rows as $n)echo '<article class="card"><strong>'.e($n['title']).'</strong><p>'.e($n['created_at']).'</p></article>';
}elseif(($_GET['v']??'')==='settings'){top('Settings');$off=json_decode((string)$u['prefs'],true)?:[];echo '<h1>Notification Center</h1><form method="post">'.csrf();
 foreach(PREFS as $k=>$l)echo '<label class="card toggle">'.$l.'<input type="checkbox" name="on['.$k.']" '.(in_array($k,$off)?'':'checked').'></label>';echo '<button class="btn">Save settings</button></form><p><a href="forgot_password.php">Change password</a></p>';
}else{top('Profile');$p=q('SELECT * FROM profiles WHERE user_id=?',[$u['id']])->fetch();
 echo '<div class="hero"><img src="file.php?f=photo&id='.$u['id'].'" alt=""><h1>'.e($p['name']).'</h1></div><div class="card"><h2>Basic Details</h2><dl>';
 $fields=$u['role']==='candidate'?['name','age','location','nationality','about','qualifications','experience','salary','employment_type','resume','photo']:['name','company','location','industry','position','employment_type','salary','job_details','photo'];
 foreach($fields as $i=>$f){$val=in_array($f,['resume','photo'])?($p[$f]?'Uploaded':''):$p[$f];
  echo '<div><dt>'.ucfirst(str_replace('_',' ',$f)).'</dt><dd>'.e($val?:'Not added').' <a href="onboard.php?edit=1&s='.$i.'">Edit</a></dd></div>';}
 echo '</dl></div>';
}
bottom();
