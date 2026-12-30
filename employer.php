<?php require __DIR__.'/includes/core.php'; $u=need('employer');$v=$_GET['v']??'';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(post('app')){
  $a=q('SELECT a.*,j.title FROM applications a JOIN jobs j ON j.id=a.job_id WHERE a.id=? AND j.employer_id=?',[(int)post('app'),$u['id']])->fetch();
  $st=post('status');$at=post('at')?str_replace('T',' ',post('at')):null;
  if($at&&!preg_match('/^\d{4}-\d\d-\d\d \d\d:\d\d(:\d\d)?$/',$at))exit('Invalid date.');$link=post('link');
  if(!$a||!in_array($st,['applied','shortlisted','interview','rejected','hired']))exit('Not allowed.');
  if($link!==''&&!preg_match('#^https://#i',$link)){$_SESSION['msg']='The meeting link must start with https://';go('employer.php?v=applicants');}
  q('UPDATE applications SET status=?,meeting_link=?,interview_at=? WHERE id=?',[$st,$link?:null,$at,$a['id']]);
  note($a['user_id'],"Your application for {$a['title']} is now: $st",$st==='interview'?'meet':'status');$_SESSION['msg']='Application updated.';go('employer.php?v=applicants');
 }
 if(post('reset')){q('DELETE FROM swipes WHERE employer_id=? AND liked=0',[$u['id']]);go('employer.php');}
 $c=(int)post('candidate');$like=post('liked')==='1'?1:0;
 if(q("SELECT 1 FROM users WHERE id=? AND role='candidate'",[$c])->fetch()){
  q('REPLACE INTO swipes VALUES(?,?,?)',[$u['id'],$c,$like]);if($like)note($c,'An employer is interested in your profile','match');}
 go('employer.php');
}
if($v==='applicants'){top('Applicants');echo '<h1>Applicants</h1>';
 $rows=q('SELECT a.*,j.title,p.name,p.experience,p.qualifications,p.resume FROM applications a JOIN jobs j ON j.id=a.job_id JOIN profiles p ON p.user_id=a.user_id WHERE j.employer_id=? ORDER BY a.id DESC',[$u['id']])->fetchAll();
 if(!$rows)echo '<p class="card">No applications yet. <a href="jobs.php?v=new">Post a job</a></p>';
 foreach($rows as $a){echo '<article class="card"><h2>'.e($a['name']).'</h2><p>'.e($a['title']).'</p><p>'.e($a['qualifications']).'</p><p>'.e($a['experience']).'</p><a href="file.php?f=resume&id='.$a['user_id'].'">Download CV</a><form method="post">'.csrf().'<input type="hidden" name="app" value="'.$a['id'].'"><select name="status" aria-label="Status">';
  foreach(['applied','shortlisted','interview','rejected','hired'] as $s)echo '<option'.($s===$a['status']?' selected':'').">$s</option>";
  echo '</select><label>Interview date and time<input type="datetime-local" name="at" value="'.e(str_replace(' ','T',substr((string)$a['interview_at'],0,16))).'"></label><input name="link" type="url" placeholder="Interview video link (https)" value="'.e($a['meeting_link']).'"><button class="btn">Update</button></form></article>';}
}else{top('Candidates');$s=is_string($_GET['q']??'')?($_GET['q']??''):'';
 echo '<form class="search"><input name="q" value="'.e($s).'" placeholder="Search name, location or qualification" aria-label="Search"><button class="btn">Search</button></form>';
 $c=q("SELECT p.* FROM profiles p JOIN users x ON x.id=p.user_id WHERE x.role='candidate' AND p.complete=1 AND CONCAT_WS(' ',p.name,p.location,p.qualifications) LIKE ? AND p.user_id NOT IN(SELECT candidate_id FROM swipes WHERE employer_id=?) LIMIT 1",["%$s%",$u['id']])->fetch();
 if(!$c)echo '<p class="card">You have seen every matching candidate.</p><form method="post">'.csrf().'<button class="btn" name="reset" value="1">Review passed candidates again</button></form>';
 else{echo '<article class="card swipe"><img draggable="false" src="file.php?f=photo&id='.$c['user_id'].'" alt=""><h2>'.e($c['name']).', '.e($c['age']).'</h2><p>'.e($c['location']).'</p><p>'.e($c['about']).'</p><p>'.e($c['qualifications']).'</p><p>'.e($c['experience']).'</p><p>'.e($c['employment_type']).', '.e($c['salary']).'</p><form method="post">'.csrf().'<input type="hidden" name="candidate" value="'.$c['user_id'].'"><button class="round no" name="liked" value="0" aria-label="Pass">✕</button><button class="round yes" name="liked" value="1" aria-label="Interested">✓</button></form></article>';}
}
bottom();
