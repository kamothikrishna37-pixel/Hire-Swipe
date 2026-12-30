<?php require __DIR__.'/includes/core.php'; $u=need();
$f=($_GET['f']??'')==='resume'?'resume':'photo';$id=(int)($_GET['id']??0);
$ok=$id==$u['id'];
if(!$ok&&$u['role']==='employer')$ok=$f==='photo'
 ?(bool)q("SELECT 1 FROM users WHERE id=? AND role='candidate'",[$id])->fetch()
 :(bool)q('SELECT 1 FROM applications a JOIN jobs j ON j.id=a.job_id WHERE a.user_id=? AND j.employer_id=?',[$id,$u['id']])->fetch();
$name=$ok?q("SELECT `$f` FROM profiles WHERE user_id=?",[$id])->fetchColumn():null;
if(!$name||!is_file($path=__DIR__."/uploads/".basename($name))){http_response_code(404);exit('Not found.');}
header('Content-Type: '.(new finfo(FILEINFO_MIME_TYPE))->file($path));header('X-Content-Type-Options: nosniff');
if($f==='resume')header('Content-Disposition: attachment; filename="cv.'.pathinfo($path,PATHINFO_EXTENSION).'"');
readfile($path);
