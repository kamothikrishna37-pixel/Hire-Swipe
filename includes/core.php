<?php
$env = require __DIR__.'/../config.php';
function env($k,$d=''){global $env; $v=getenv($k); return $v!==false?$v:($env[$k]??$d);}
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true,'cookie_secure'=>!empty($_SERVER['HTTPS'])]);
try{$db=new PDO('mysql:host='.env('DB_HOST','127.0.0.1').';port='.env('DB_PORT','3306').';dbname='.env('DB_NAME','hireswipe_app').';charset=utf8mb4',env('DB_USER','root'),env('DB_PASS'),
 [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
}catch(PDOException $x){error_log($x->getMessage());http_response_code(500);exit('Cannot connect to the database. Check config.php and import hireswipe.sql.');}
function q($s,$p=[]){global $db;$t=$db->prepare($s);$t->execute($p);return $t;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function go($u){header("Location: $u");exit;}
function post($k){$v=$_POST[$k]??'';return is_string($v)?trim($v):'';}
function csrf(){$_SESSION['csrf']??=bin2hex(random_bytes(32));return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'',post('csrf'))){http_response_code(403);exit('Your session expired. Go back and reload the page.');}
$me=isset($_SESSION['uid'])?(q('SELECT u.*,p.name,p.complete FROM users u JOIN profiles p ON p.user_id=u.id WHERE u.id=?',[$_SESSION['uid']])->fetch()?:null):null;
function need($role=null){global $me;if(!$me)go('auth.php');if($role&&$me['role']!==$role){http_response_code(403);exit('Not allowed.');}return $me;}
const PREFS=['jobs'=>'Relevant job notification','match'=>'Notify me when a match is found','apply'=>'Notify me when someone applies job on my post','status'=>'Receive invitation notifications','meet'=>'Notify me for the meetings'];
function note($uid,$title,$type){if(in_array($type,json_decode((string)q('SELECT prefs FROM users WHERE id=?',[$uid])->fetchColumn(),true)?:[]))return;q('INSERT INTO notifications(user_id,title) VALUES(?,?)',[$uid,$title]);}
function logo(){return '<svg class="logo" viewBox="0 0 48 48" role="img" aria-label="HireSwipe"><rect x="5" y="9" width="23" height="31" rx="6" transform="rotate(-14 16 24)" fill="#9fe3c4"/><rect x="19" y="7" width="23" height="31" rx="6" transform="rotate(11 30 22)" fill="#ff5c39"/><path d="M24 23l5 5 9-11" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>';}
function top($title,$split=false){global $me;
 echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" href="favicon.svg"><title>'.e($title).' | HireSwipe</title><link rel="stylesheet" href="css/style.css">';
 if($split){echo '<body class="split"><main class="phone"><header><a href="index.php" class="mark">'.logo().'HireSwipe</a><p>Swipe right on your next chapter.</p></header><section>';}
 else{echo '<body class="'.($me?'app '.$me['role']:'guest').'"><nav><a href="index.php" class="brand">'.logo().'HireSwipe</a><a href="jobs.php">Jobs</a>';
  if($me){$n=q('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0',[$me['id']])->fetchColumn();
   echo '<a href="dashboard.php">Dashboard</a><a href="interviews.php">Interviews</a><a href="account.php?v=settings">Settings</a><a href="account.php">Profile</a><a href="account.php?v=alerts">Alerts'.($n?" <b>$n</b>":'').'</a>'.($me['role']==='employer'?'<a href="employer.php">Candidates</a><a href="employer.php?v=applicants">Applicants</a>':'<a href="jobs.php?v=saved">Saved</a><a href="jobs.php?v=applied">Applications</a>').'<a href="auth.php?m=logout">Log out</a>';}
  else echo '<a href="auth.php">Sign in</a>';
  echo '</nav><main>';}
 if(isset($_SESSION['msg'])){echo '<p class="msg" role="status">'.e($_SESSION['msg']).'</p>';unset($_SESSION['msg']);}
}
function bottom($split=false){echo ($split?'</section></main>':'</main><footer>HireSwipe. <a href="index.php#about">About</a> <a href="index.php#contact">Contact</a></footer>').'<script src="js/app.js"></script></body></html>';}
