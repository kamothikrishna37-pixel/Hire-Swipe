<?php require __DIR__.'/includes/core.php'; $u=need();$emp=$u['role']==='employer';
$rows=q("SELECT a.*,j.title,j.company,p.name FROM applications a JOIN jobs j ON j.id=a.job_id JOIN profiles p ON p.user_id=a.user_id WHERE a.status='interview' AND ".($emp?'j.employer_id':'a.user_id').'=? ORDER BY a.interview_at',[$u['id']])->fetchAll();
top('Interviews');echo '<h1>Interviews</h1>';
if(!$rows)echo '<p class="card">No interviews scheduled.'.($emp?' <a href="employer.php?v=applicants">Choose an applicant</a>':'').'</p>';
foreach($rows as $r)echo '<article class="card"><h2>'.e($emp?$r['name']:$r['company']).'</h2><p>'.e($r['title']).'</p><p>'.e($r['interview_at']?date('d M Y, H:i',strtotime($r['interview_at'])):'Time to be confirmed').'</p>'.($r['meeting_link']?'<a class="btn" target="_blank" rel="noopener" href="'.e($r['meeting_link']).'">Join video call</a>':'').'</article>';
bottom();
