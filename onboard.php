<?php require __DIR__.'/includes/core.php'; $u=need();
// field => [label, can skip]
$steps=$u['role']==='candidate'
?['name'=>['Name'],'age'=>['Age'],'location'=>['Location'],'nationality'=>['Nationality'],'about'=>['About You'],'qualifications'=>['Qualifications'],'experience'=>['Experience'],'salary'=>['Expected Salary'],'employment_type'=>['Employment Type'],'resume'=>['Upload Your CV'],'photo'=>['Upload Your Picture']]
:['name'=>['Name'],'company'=>['Company'],'location'=>['Location'],'industry'=>['Industry',1],'position'=>['Position'],'employment_type'=>['Employment Type',1],'salary'=>['Salary',1],'job_details'=>['Job Details'],'photo'=>['Upload Your Picture']];
$keys=array_keys($steps);$edit=isset($_GET['edit']);
$i=max(0,min(count($keys)-1,(int)($_GET['s']??0)));$f=$keys[$i];$err='';
$val=q('SELECT * FROM profiles WHERE user_id=?',[$u['id']])->fetch()[$f];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $skip=isset($_POST['skip'])&&!empty($steps[$f][1]);$v=null;
 if(!$skip){
  if($f==='resume'||$f==='photo'){
   $file=$_FILES['file']??null;
   $ok=$f==='photo'?['jpg'=>['image/jpeg'],'jpeg'=>['image/jpeg'],'png'=>['image/png'],'webp'=>['image/webp']]
    :['pdf'=>['application/pdf'],'doc'=>['application/msword'],'docx'=>['application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/zip']];
   if(!$file||$file['error']!==0||$file['size']>2*1024*1024)$err='Choose a file under 2 MB.';
   else{$x=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
    if(!in_array((new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']),$ok[$x]??[]))$err='Allowed types: '.implode(', ',array_keys($ok)).'.';
    else{$v=bin2hex(random_bytes(16)).".$x";if(!move_uploaded_file($file['tmp_name'],__DIR__."/uploads/$v"))$err='Upload failed. Check that uploads/ is writable.';}}
  }else{$v=post($f);
   if($v===''||strlen($v)>($f==='age'?3:(in_array($f,['about','qualifications','experience','job_details'])?2000:60*($f==='salary'?1:2))))$err='Enter a shorter value or fill in this field.';
   elseif($f==='age'&&(!ctype_digit($v)||$v<16||$v>99))$err='Enter an age from 16 to 99.';
   elseif($f==='employment_type'&&!in_array($v,['Full time','Half time','Casual']))$err='Choose one option.';}
 }
 if(!$err){
  if(!$skip)q("UPDATE profiles SET `$f`=? WHERE user_id=?",[$v,$u['id']]); // $f comes from the fixed list above
  if($edit){$_SESSION['msg']='Profile saved.';go('account.php');}
  if($i<count($keys)-1)go('onboard.php?s='.($i+1));
  q('UPDATE profiles SET complete=1 WHERE user_id=?',[$u['id']]);go('dashboard.php');
 }
}
$label=$steps[$f][0];top($label,true);echo '<progress max="'.count($keys).'" value="'.($i+1).'" aria-label="Step"></progress>'.($i&&!$edit?'<p><a href="onboard.php?s='.($i-1).'">Back</a></p>':''); if($err) echo '<p class="msg">'.e($err).'</p>'; ?>
<form method="post" enctype="multipart/form-data"><?=csrf()?>
<?php if($f==='resume'||$f==='photo'):?><label class="upload"><?=e($label)?><input type="file" name="file" required></label>
<?php elseif($f==='employment_type'):?><fieldset><legend><?=$label?></legend><?php foreach(['Full time','Half time','Casual'] as $t):?><label class="chip"><input type="radio" name="<?=$f?>" value="<?=$t?>" <?=$val===$t?'checked':''?>><span><?=$t?></span></label><?php endforeach?></fieldset>
<?php else:?><input name="<?=$f?>" placeholder="<?=$label?>" aria-label="<?=$label?>" value="<?=e($val)?>"><?php endif?>
<button class="btn"><?=$edit?'Save':($i===count($keys)-1?'Submit':'Next')?></button>
<?php if(!empty($steps[$f][1])&&!$edit):?><button class="link" name="skip" formnovalidate>Skip</button><?php endif?></form>
<?php bottom(true);
