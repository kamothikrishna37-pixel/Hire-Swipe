<?php require __DIR__.'/includes/core.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(post('name')&&filter_var(post('email'),FILTER_VALIDATE_EMAIL)&&post('body')){q('INSERT INTO messages(name,email,body) VALUES(?,?,?)',[substr(post('name'),0,110),post('email'),substr(post('body'),0,3000)]);$_SESSION['msg']='Message sent.';}
 else $_SESSION['msg']='Enter your name, a valid email and a message.';
 go('index.php#contact');}
if($me&&!$me['complete'])go('onboard.php');
top('Find work, find people'); ?>
<?php $deck=q("SELECT title,company,location,employment_type FROM jobs WHERE status='open' ORDER BY id DESC LIMIT 3")->fetchAll();?>
<header class="lead"><div><h1>Your next job is one swipe away</h1><p>Build a profile, apply in a tap and meet employers on video.</p>
<a class="btn" href="auth.php?m=register&role=candidate">Looking for Work</a> <a class="btn alt" href="auth.php?m=register&role=employer">Looking for an Employee</a></div>
<div class="deck"><?php foreach(array_reverse($deck) as $d)echo '<div><span class="tag">'.e($d['employment_type']).'</span><h3>'.e($d['title']).'</h3><p>'.e($d['company']).', '.e($d['location']).'</p></div>';if(!$deck)echo '<div><h3>New roles land here</h3></div>';?></div></header>
<form class="search" action="jobs.php"><input name="q" placeholder="Search title, company or location" aria-label="Search jobs"><button class="btn">Search</button></form>
<h2>Latest jobs</h2><div class="grid"><?php $rows=q("SELECT * FROM jobs WHERE status='open' ORDER BY id DESC LIMIT 6")->fetchAll();
foreach($rows as $j)echo '<a class="card" href="jobs.php?id='.$j['id'].'"><h3>'.e($j['title']).'</h3><p>'.e($j['company']).', '.e($j['location']).'</p><span class="tag">'.e($j['employment_type']).'</span></a>';
if(!$rows)echo '<p class="card">No jobs posted yet.</p>';?></div>
<section id="about"><h2>About HireSwipe</h2><p>Candidates build a profile and apply for jobs. Employers post jobs, swipe through candidates and arrange interviews.</p></section>
<section id="contact" class="card"><h2>Contact us</h2><form method="post"><?=csrf()?><input name="name" placeholder="Name" aria-label="Name" required><input type="email" name="email" placeholder="Email" aria-label="Email" required><textarea name="body" placeholder="Message" aria-label="Message" required></textarea><button class="btn">Send message</button></form></section>
<?php bottom();
