document.querySelectorAll('input[type=password]').forEach(i=>{const b=document.createElement('button');b.type='button';b.className='link';b.textContent='Show password';b.onclick=()=>{const h=i.type==='password';i.type=h?'text':'password';b.textContent=h?'Hide password':'Show password'};i.after(b)});
document.querySelectorAll('[data-confirm]').forEach(b=>b.addEventListener('click',e=>{if(!confirm(b.dataset.confirm))e.preventDefault()}));
const here=location.pathname.split('/').pop()||'index.php';
document.querySelectorAll('nav a:not(.brand)').forEach(a=>{if(a.getAttribute('href')===here+location.search)a.setAttribute('aria-current','page')});
document.querySelectorAll('article.swipe').forEach(c=>{let x=null,d=0;
c.onpointerdown=e=>{if(!e.target.closest('button')){x=e.clientX;d=0;c.setPointerCapture(e.pointerId)}};
c.onpointermove=e=>{if(x!==null){d=e.clientX-x;c.style.transform=`translateX(${d}px) rotate(${d/25}deg)`}};
c.onpointerup=()=>{if(x===null)return;x=null;if(Math.abs(d)>110)c.querySelector('form').requestSubmit(c.querySelector(d>0?'.yes':'.no'));else c.style.transform=''};
c.onpointercancel=()=>{x=null;c.style.transform=''}});
