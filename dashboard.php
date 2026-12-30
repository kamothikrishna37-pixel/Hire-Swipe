<?php require __DIR__.'/includes/core.php'; $u=need(); if(!$u['complete'])go('onboard.php');
$id=$u['id'];$n=fn($s)=>q($s,[$id])->fetchColumn();
$stats=$u['role']==='employer'?[
'Open jobs'=>["SELECT COUNT(*) FROM jobs WHERE employer_id=? AND status='open'",'jobs.php'],
'Applicants'=>['SELECT COUNT(*) FROM applications a JOIN jobs j ON j.id=a.job_id WHERE j.employer_id=?','employer.php?v=applicants'],
'Liked candidates'=>['SELECT COUNT(*) FROM swipes WHERE employer_id=? AND liked=1','employer.php'],
'Interviews'=>["SELECT COUNT(*) FROM applications a JOIN jobs j ON j.id=a.job_id WHERE j.employer_id=? AND a.status='interview'",'interviews.php']]
:['Applications'=>['SELECT COUNT(*) FROM applications WHERE user_id=?','jobs.php?v=applied'],
'Saved jobs'=>['SELECT COUNT(*) FROM saved_jobs WHERE user_id=?','jobs.php?v=saved'],
'Interviews'=>["SELECT COUNT(*) FROM applications WHERE user_id=? AND status='interview'",'interviews.php'],
'Employer likes'=>['SELECT COUNT(*) FROM swipes WHERE candidate_id=? AND liked=1','account.php?v=alerts']];
$p=q('SELECT * FROM profiles WHERE user_id=?',[$id])->fetch();
$f=$u['role']==='employer'?['name','company','location','industry','position','employment_type','salary','job_details','photo']:['name','age','location','nationality','about','qualifications','experience','salary','employment_type','resume','photo'];
$pc=round(100*count(array_filter($f,fn($k)=>$p[$k]!==null&&$p[$k]!==''))/count($f));
top('Dashboard'); echo '<h1>Hello, '.e($u['name']).'</h1><div class="grid">';
foreach($stats as $label=>[$sql,$url])echo '<a class="card stat" href="'.$url.'"><b>'.$n($sql).'</b>'.$label.'</a>';
echo '</div><div class="card"><p>Profile '.$pc.'% complete</p><progress max="100" value="'.$pc.'"></progress><p><a href="account.php">Edit profile</a></p></div>';
bottom();
