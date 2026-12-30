<?php require __DIR__.'/includes/core.php';
$v=is_string($_GET['v']??'')?($_GET['v']??''):'';$one=(int)($_GET['id']??0);
$F=['title'=>'Job Title','company'=>'Company','employment_type'=>['Full time','Half time','Casual'],'experience'=>'Experience','salary'=>'Expected Salary','location'=>'Job Location','job_type'=>'Job Type','workplace'=>['On-site','Hybrid','Remote'],'description'=>'Description'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $u=need();$id=(int)post('id');$a=post('action');$job=q('SELECT * FROM jobs WHERE id=?',[$id])->fetch();$own=$job&&$job['employer_id']==$u['id'];
 if($a==='store'){need('employer');$d=[];
  foreach($F as $k=>$l){$x=substr(post($k),0,$k==='description'?3000:60);if($x===''||(is_array($l)&&!in_array($x,$l))){$_SESSION['msg']='Fill in every field.';go('jobs.php?v=new'.($id?"&id=$id":''));}$d[]=$x;}
  if($id){if(!$own)exit('Not allowed.');q('UPDATE jobs SET '.implode('=?,',array_keys($F)).'=? WHERE id=?',[...$d,$id]);}
  else{q('INSERT INTO jobs('.implode(',',array_keys($F)).',employer_id) VALUES(?,?,?,?,?,?,?,?,?,?)',[...$d,$u['id']]);
   foreach(q("SELECT user_id FROM profiles WHERE LOWER(location)=LOWER(?) AND user_id IN(SELECT id FROM users WHERE role='candidate')",[post('location')])->fetchAll() as $c)note($c['user_id'],'New job near you: '.post('title'),'jobs');}
  $_SESSION['msg']=$id?'Job updated.':'Job posted.';
 }elseif($own&&$a==='toggle')q("UPDATE jobs SET status=IF(status='open','closed','open') WHERE id=?",[$id]);
 elseif($own&&$a==='delete'){q('DELETE FROM jobs WHERE id=?',[$id]);$_SESSION['msg']='Job deleted.';}
 elseif($job&&$a==='save'&&$u['role']==='candidate'){if(!q('DELETE FROM saved_jobs WHERE user_id=? AND job_id=?',[$u['id'],$id])->rowCount())q('INSERT INTO saved_jobs VALUES(?,?)',[$u['id'],$id]);}
 elseif($job&&$a==='apply'&&$u['role']==='candidate'&&$job['status']==='open'){if(!$u['complete'])go('onboard.php');
  if(q('INSERT IGNORE INTO applications(job_id,user_id) VALUES(?,?)',[$id,$u['id']])->rowCount()){note($job['employer_id'],$u['name'].' applied for '.$job['title'],'apply');$_SESSION['msg']='Application sent.';}}
 go('jobs.php'.($v?'?v='.urlencode($v):''));
}
$uid=$me['id']??0;$emp=($me['role']??'')==='employer';
if($v==='new'){need('employer');$j=$one?q('SELECT * FROM jobs WHERE id=? AND employer_id=?',[$one,$uid])->fetch():[];if($one&&!$j)exit('Not allowed.');
 top($one?'Edit job':'Post a job');echo '<h1>Tell us who you’re hiring</h1><form method="post" class="card">'.csrf().'<input type="hidden" name="action" value="store"><input type="hidden" name="id" value="'.$one.'">';
 foreach($F as $k=>$l){$val=$j[$k]??'';if(is_array($l)){echo '<label>'.ucfirst(str_replace('_',' ',$k))."<select name=\"$k\">";foreach($l as $o)echo '<option'.($o===$val?' selected':'').">$o</option>";echo '</select></label>';}
  elseif($k==='description')echo "<label>$l<textarea name=\"$k\" required>".e($val).'</textarea></label>';else echo "<label>$l<input name=\"$k\" maxlength=\"60\" required value=\"".e($val).'"></label>';}
 echo '<button class="btn">'.($one?'Save job':'Post job').'</button></form>';bottom();exit;}
$s=is_string($_GET['q']??'')?trim($_GET['q']??''):'';$t=is_string($_GET['type']??'')?($_GET['type']??''):'';$w=['1=1'];$p=[$uid,$uid];
if($one){$w[]='j.id=?';$p[]=$one;if(!$emp){$w[]="(j.status='open' OR a.id IS NOT NULL)";}}
if($emp){$w[]='j.employer_id=?';$p[]=$uid;}elseif($v==='applied'){need();$w[]='a.id IS NOT NULL';}elseif(!$one){$w[]="j.status='open'";if($v==='saved'){need();$w[]='s.job_id IS NOT NULL';}}
if($s!==''){$w[]='(j.title LIKE ? OR j.company LIKE ? OR j.location LIKE ?)';array_push($p,"%$s%","%$s%","%$s%");}
if($t!==''){$w[]='j.employment_type=?';$p[]=$t;}
$from='FROM jobs j LEFT JOIN applications a ON a.job_id=j.id AND a.user_id=? LEFT JOIN saved_jobs s ON s.job_id=j.id AND s.user_id=? WHERE '.implode(' AND ',$w);
$page=max(1,(int)($_GET['p']??1));$total=q("SELECT COUNT(*) $from",$p)->fetchColumn();
$rows=q("SELECT j.*,a.status applied,s.job_id saved $from ORDER BY j.id DESC LIMIT 10 OFFSET ".(($page-1)*10),$p)->fetchAll();
top('Jobs');
if(!$one){echo '<form class="search"><input type="hidden" name="v" value="'.e($v).'"><input name="q" value="'.e($s).'" placeholder="Search title, company or location" aria-label="Search"><select name="type" aria-label="Employment type"><option value="">Any type</option>';foreach($F['employment_type'] as $o)echo '<option'.($t===$o?' selected':'').">$o</option>";echo '</select><button class="btn">Search</button></form>';}
if($emp)echo '<a class="btn" href="jobs.php?v=new">Post a job</a>';
if(!$rows)echo '<p class="card">No jobs found. <a href="jobs.php">See all jobs</a></p>';
foreach($rows as $j):?><article class="card"><h2><a href="jobs.php?id=<?=$j['id']?>"><?=e($j['title'])?></a></h2><p><strong><?=e($j['company'])?></strong>, <?=e($j['location'])?></p>
<p><span class="tag"><?=e($j['employment_type'])?></span> <span class="tag"><?=e($j['workplace'])?></span></p>
<?php if($one)echo '<p>'.nl2br(e($j['description'])).'</p><p>Experience: '.e($j['experience']).'</p><p>Salary: '.e($j['salary']).'</p><p>Job type: '.e($j['job_type']).'</p>';?>
<form method="post" action="jobs.php?v=<?=e(urlencode($v))?>"><?=csrf()?><input type="hidden" name="id" value="<?=$j['id']?>">
<?php if($emp):?><span class="tag"><?=e($j['status'])?></span> <a class="btn" href="jobs.php?v=new&id=<?=$j['id']?>">Edit</a> <button class="btn" name="action" value="toggle"><?=$j['status']==='open'?'Close':'Reopen'?></button> <button class="link" name="action" value="delete" data-confirm="Delete this job and its applications?">Delete</button>
<?php elseif(!$me):?><a class="btn" href="auth.php">Sign in to apply</a>
<?php else: if($j['applied'])echo '<span class="tag">'.e($j['applied']).'</span>';else echo '<button class="btn" name="action" value="apply">Apply</button>';?> <button class="link" name="action" value="save"><?=$j['saved']?'Remove from saved':'Save job'?></button><?php endif?></form></article><?php endforeach;
if($total>10)for($n=1;$n<=ceil($total/10);$n++)echo '<a class="tag" href="?'.e(http_build_query(['v'=>$v,'q'=>$s,'type'=>$t,'p'=>$n])).'">'.$n.'</a> ';
bottom();
