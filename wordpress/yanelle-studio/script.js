/* Yanelle Studio. Runs once per page load, and again whenever Elementor redraws one of the widgets. */
(()=>{
const $=s=>document.querySelector('.ys '+s), $$=s=>[...document.querySelectorAll('.ys '+s)];
const clamp=(x,a=0,b=1)=>Math.min(b,Math.max(a,x)), mix=(a,b,t)=>a+(b-a)*t, ease=t=>t*t*(3-2*t);
const still=matchMedia('(prefers-reduced-motion:reduce)').matches, small=innerWidth<=760;
const topOf=el=>el.getBoundingClientRect().top+scrollY;

const toY=y=>scrollTo({top:y,behavior:'instant'});     // some themes switch on smooth scrolling, which fights the walk
let stop=null;
function start(){
stop?.abort(); stop=new AbortController();
const on=(name,fn,opt={})=>addEventListener(name,fn,{...opt,signal:stop.signal});
const head=$('header:not(.plain *)'), dive=$('#dive');
let STOPS=[], unit=1, onScroll=()=>head?.classList.toggle('solid',!dive||scrollY>10), snapTo=()=>{};
if(dive) walkThrough();
navigation();
if($('#form')&&!$('#form').dataset.on) enquiry();
$$('[data-year]').forEach(e=>e.textContent=new Date().getFullYear());
on('scroll',()=>onScroll(),{passive:true}); onScroll();
if(location.hash.length>1) jump(location.hash.slice(1),true);
on('hashchange',()=>jump(location.hash.slice(1),true));

function walkThrough(){
const stage=$('#stage'), split=$('#split'), handle=$('#handle');
const cv=$('#view'), cx=cv.getContext('2d'), pill=$('#pill'), dot=$('.map i'), intro=$('#intro'), tint=$('#tint'), shade=$('#shade');

/* PICTURES. A light copy of the hero draws first, the sharp one replaces it. */
const pic={};
const PICS=JSON.parse(cv.dataset.pics);                 // name: [light copy, large, phone]
async function get(name,size){
  const src=PICS[name][size]; if(!src) return;
  const im=new Image(); im.src=src;
  try{ await im.decode(); pic[name]=self.createImageBitmap?await createImageBitmap(im):im; }catch(e){ if(im.naturalWidth) pic[name]=im; }
  wake();
}
async function load(){
  await Promise.all([get('photo',0),get('sketch',0)]);
  const q=small?2:1;
  await Promise.all([get('photo',q),get('sketch',q)]);
  for(const n of['living','cedar','dining','concrete','suite']) await get(n,q);
}

/* CAMERA STOPS over the house photo: x, y (0-1 across the picture) and zoom. */
const V={home:[.5,.5,1],left0:[.29,.42,1.95],left1:[.255,.42,2.05],right0:[.70,.38,1.95],right1:[.745,.37,2.05],out0:[.80,.42,2.2],out1:[.86,.42,2.2]};
const DOOR=[.468,.469,.5535,.5585];                      // the glass doors in the photo: left, top, right, bottom
const ROOM_ZOOM=1.24;                                    // spare width for moving left and right inside a room

/* THE WALK, in screens of scrolling */
const P=[['home',.4],['toLeft',1.5],['left',1],['toRight',1.8],['right',1],['enter',2.2],['living',1.1],['wall1',1.4],['dining',1.1],['floor',1.4],['suite',1.1],['wall2',1.4],['back',1.4],['end',.35]];
let total=0; const at={}; P.forEach(p=>{ at[p[0]]=total; p[2]=total; total+=p[1]; });
STOPS=[['left',.5],['right',.5],['living',.5],['dining',.5],['suite',.5],['back',.9]].map(([n,f])=>at[n]+f*P.find(p=>p[0]===n)[1]);
const SPOT=[[.27,.42],[.73,.37],[.51,.51],[.64,.51],[.70,.33],[.5,.5]];   // dot on the little house map
const panels=$$('.room');

let W=0,H=0,U=0,goal=0,splitUser=.73,raf=0,last=0;
function measure(){
  const w=stage.clientWidth, first=!W; W=w; H=stage.clientHeight; unit=H*(W<760?.8:1);
  dive.style.height=total*unit+H+'px';
  const d=Math.min(devicePixelRatio||1,2); cv.width=Math.round(W*d); cv.height=Math.round(H*d);
  if(first&&W<760) splitUser=.6;
  onScroll(); wake();
}
onScroll=function(){
  goal=clamp((scrollY-topOf(dive))/unit,0,total);
  if(still){ goal=[0,...STOPS].reduce((a,b)=>Math.abs(b-goal)<Math.abs(a-goal)?b:a); U=goal; }
  if(head) head.classList.toggle('solid',scrollY>topOf(dive)+dive.offsetHeight-70);
  if(!raf) raf=requestAnimationFrame(tick);
};
function tick(now){
  raf=0; const dt=Math.min(.05,(now-last)/1000||.016); last=now;
  const d=goal-U; U=Math.abs(d)<.0005?goal:U+d*(1-Math.exp(-dt*8)); draw();
  if(U!==goal) raf=requestAnimationFrame(tick);
}
function wake(){ if(!raf) raf=requestAnimationFrame(tick); }

/* where a picture of shape 16:9 lands on screen for a camera [x,y,zoom] */
const RATIO=1312/736;
function quad([x,y,z]){
  if(W<H) z=1+(z-1)*.32;                                 // upright phones already see a narrow slice
  const w=Math.max(W,H*RATIO)*z, h=w/RATIO;
  return {x:Math.min(0,Math.max(W-w,W/2-x*w)), y:Math.min(0,Math.max(H-h,H/2-y*h)), w, h};
}
const view=(a,b,t)=>[mix(a[0],b[0],t),mix(a[1],b[1],t),a[2]*(b[2]/a[2])**t];
const roomQuad=pan=>{ const w=Math.max(W,H*16/9)*(W<H?1.04:ROOM_ZOOM), h=w*9/16; return {x:-(w-W)*pan,y:-(h-H)*.5,w,h}; };
function put(img,q){ if(img) cx.drawImage(img,q.x,q.y,q.w,q.h); }
function cover(img,q){                                   // fill a box without stretching
  if(!img) return; const s=Math.max(q.w/img.width,q.h/img.height), sw=q.w/s, sh=q.h/s;
  cx.drawImage(img,(img.width-sw)/2,(img.height-sh)/2,sw,sh,q.x,q.y,q.w,q.h);
}
function clip(x,y,w,h,fn){ if(w<=0||h<=0) return; cx.save(); cx.beginPath(); cx.rect(x,y,w,h); cx.clip(); fn(); cx.restore(); }

/* pass through a wall (sideways) or a floor (upwards): the wall is close, so it moves faster than either room */
function pass(p,tex,before,after,up){
  const L=up?H:W, th=L*(up?.42:W<H?.9:.46), e=L-(L+th)*p, f=e+th;    // near and far edge of the wall
  const box=(a,b,fn)=>up?clip(0,H-b,W,b-a,fn):clip(a,0,b-a,H,fn);
  box(0,Math.min(L,e),before); box(Math.max(0,f),L,after);
  box(Math.max(0,e),Math.min(L,f),()=>{
    cover(tex,up?{x:0,y:H-f,w:W,h:th}:{x:e,y:0,w:th,h:H});
    const g=up?cx.createLinearGradient(0,H-e,0,H-f):cx.createLinearGradient(e,0,f,0), s=Math.min(.07,26/th);
    [[0,'#1d1f21'],[s,'#2b2e31'],[s+.002,'rgba(10,12,14,.62)'],[.24,'rgba(10,12,14,.08)'],[.76,'rgba(10,12,14,.08)'],[1-s-.002,'rgba(10,12,14,.62)'],[1-s,'#2b2e31'],[1,'#1d1f21']].forEach(c=>g.addColorStop(...c));
    cx.fillStyle=g; cx.fillRect(0,0,W,H);
  });
  const sh=Math.min(120,L*.12), shade=(a,b)=>{ const g=up?cx.createLinearGradient(0,H-a,0,H-b):cx.createLinearGradient(a,0,b,0); g.addColorStop(0,'rgba(8,10,12,.55)'); g.addColorStop(1,'rgba(8,10,12,0)'); cx.fillStyle=g; const lo=Math.min(a,b); up?cx.fillRect(0,H-lo-sh,W,sh):cx.fillRect(lo,0,sh,H); };
  shade(e,e-sh); shade(f,f+sh);
}
const room=(n,pan)=>()=>{ const q=roomQuad(pan); cx.fillStyle='#1b1d1f'; cx.fillRect(0,0,W,H); cover(pic[n],q); };

function draw(){
  let i=P.length-1; while(i&&U<P[i][2]) i--;
  const name=P[i][0], t=clamp((U-P[i][2])/P[i][1]), s=ease(t), d=cv.width/W;
  cx.setTransform(d,0,0,d,0,0); cx.imageSmoothingQuality='high'; cx.fillStyle='#14171a'; cx.fillRect(0,0,W,H);
  let v=null;
  if(name==='home'||name==='end') v=V.home;
  if(name==='toLeft') v=view(V.home,V.left0,s);
  if(name==='left') v=view(V.left0,V.left1,t);
  if(name==='toRight') v=view(V.left1,V.right0,s);
  if(name==='right') v=view(V.right0,V.right1,t);
  if(name==='back') v=view(V.out1,V.home,s);
  if(v) put(pic.photo,quad(v));

  /* the drawing is wiped off the house as the camera starts to move */
  const sp=splitUser*(1-ease(clamp((U-.15)/1.15)));
  if(v&&sp>.001&&U<1.4) clip(0,0,sp*W,H,()=>put(pic.sketch,quad(v)));

  if(name==='enter'){                                    // the glass doors grow until they are the living room
    const a=quad(V.right1), b=roomQuad(.2), dw=DOOR[2]-DOOR[0], dh=DOOR[3]-DOOR[1];
    const w1=b.w/dw, w=a.w*(w1/a.w)**s, k=w/a.w, h1=b.h/dh, h=a.h*(h1/a.h)**s;
    const cx0=a.x+a.w*(DOOR[0]+DOOR[2])/2, cy0=a.y+a.h*(DOOR[1]+DOOR[3])/2, m=ease(clamp(t*1.7));
    let x=mix(cx0,b.x+b.w/2,m)-w*(DOOR[0]+DOOR[2])/2, y=mix(cy0,b.y+b.h/2,m)-h*(DOOR[1]+DOOR[3])/2;
    x=Math.min(0,Math.max(W-w,x)); y=Math.min(0,Math.max(H-h,y));
    put(pic.photo,{x,y,w,h});
    const o=ease(clamp((t-.3)/.32)); cx.globalAlpha=o;
    clip(x+w*DOOR[0],y+h*DOOR[1],w*dw,h*dh,()=>cover(pic.living,{x:x+w*DOOR[0],y:y+h*DOOR[1],w:w*dw,h:h*dh}));
    cx.lineWidth=w*.0017; cx.strokeStyle='#1f2123'; cx.strokeRect(x+w*DOOR[0]-w*.0008,y+h*DOOR[1]-w*.0008,w*dw+w*.0016,h*dh+w*.0016);
    cx.globalAlpha=1;
  }
  if(name==='living') room('living',mix(.2,.8,t))();
  if(name==='wall1') pass(s,pic.cedar,room('living',mix(.8,1,s)),room('dining',mix(0,.2,s)));
  if(name==='dining') room('dining',mix(.2,.8,t))();
  if(name==='floor') pass(s,pic.concrete,room('dining',mix(.8,1,s)),room('suite',mix(0,.2,s)),true);
  if(name==='suite') room('suite',mix(.2,.8,t))();
  if(name==='wall2') pass(s,pic.concrete,room('suite',mix(.8,1,s)),()=>put(pic.photo,quad(view(V.out0,V.out1,s))));

  const io=clamp(1-(U-.2)/.35);
  split.style.transform=`translateX(${sp*W}px)`;
  for(const el of[split,intro]){ el.style.opacity=io; el.style.visibility=io>.02?'visible':'hidden'; }
  handle.setAttribute('aria-valuenow',Math.round(splitUser*100));

  let near=-1, deep=0;
  panels.forEach((p,j)=>{
    const c=STOPS[j], end=j===panels.length-1, r=.5;
    const o=ease(clamp((U-c+r+.32)/.32))*(end?1:1-ease(clamp((U-c-r)/.32)));
    p.style.opacity=o; p.style.visibility=o>.02?'visible':'hidden'; p.inert=o<.5;
    if(!still){ const k=U<c-r?c-r-U:!end&&U>c+r?c+r-U:0, up=(j===3&&k<0)||(j===4&&k>0), left=j===0?-1:1;
      p.style.transform=up?`translateY(${-k*H*.35}px)`:`translateX(${k*left*W*.3}px)`; }
    deep=Math.max(deep,o); if(U>c-1.1) near=j;
  });
  shade.style.setProperty('--deep',deep); shade.style.setProperty('--hero',Math.max(io,panels.length&&U>STOPS[5]-1?deep*.6:0));
  tint.style.opacity=clamp(1.6-Math.abs(U-STOPS[4])*1.6)*.6;
  const nx=near+1, on=near>=0&&nx<panels.length;
  pill.classList.toggle('on',on);
  if(on){ pill.dataset.go=nx; pill.querySelector('b').textContent=panels[nx].dataset.name; }
  let a=0; while(a<STOPS.length-2&&U>STOPS[a+1]) a++;
  const f=clamp((U-STOPS[a])/(STOPS[a+1]-STOPS[a])); dot.style.transform=`translate(${mix(SPOT[a][0],SPOT[a+1][0],f)*75}px,${mix(SPOT[a][1],SPOT[a+1][1],f)*42}px)`;
}

/* sketch / photo */
let drag=null;
stage.addEventListener('pointerdown',e=>{ if(U>.3||e.button||e.target.closest('.card')) return; drag={x:e.clientX,s:splitUser}; if(e.pointerType==='mouse') e.preventDefault(); },{signal:stop.signal});
on('pointermove',e=>{ if(!drag) return; splitUser=clamp(drag.s+(e.clientX-drag.x)/W,.04,.96); wake(); });
['pointerup','pointercancel'].forEach(n=>on(n,()=>drag=null));
handle.addEventListener('keydown',e=>{ const v={ArrowLeft:-.05,ArrowRight:.05}[e.key]; if(!v) return; e.preventDefault(); splitUser=clamp(splitUser+v,.04,.96); wake(); },{signal:stop.signal});

/* find your sky */
const SKY=[['40px,56px','#9cc4ff'],['120px,14px','#ffffff'],['200px,56px','#ffb050']];
function sky(i){ const [o,c]=SKY[i], {title:t,text:p}=$$('[data-sky]')[i].dataset; $('#skyT').textContent=t; $('#skyP').textContent=p; $('#orb').style.transform=`translate(${o})`; tint.style.backgroundColor=c; $$('[data-sky]').forEach((b,j)=>b.setAttribute('aria-pressed',i===j)); }
$$('[data-sky]').forEach((b,i)=>b.onclick=()=>sky(i)); sky(2);

snapTo=()=>{ onScroll(); U=goal; wake(); };
let rw=0; on('resize',()=>{ if(innerWidth!==rw||stage.clientHeight!==H){ rw=innerWidth; measure(); } });
measure(); load();
}

function navigation(){
['wheel','touchstart','keydown'].forEach(e=>on(e,()=>cancelAnimationFrame(glide),{passive:true}));
on('click',e=>{
  const g=e.target.closest('.ys [data-go]'); if(g) return go(+g.dataset.go);
  const a=e.target.closest('.ys a[href^="#"]'); if(!a) return; e.preventDefault(); menu(false); jump(a.getAttribute('href').slice(1),true);
});
if($('#burger')) $('#burger').onclick=()=>menu($('#menu').hidden);
on('keydown',e=>{ if(e.key==='Escape'&&$('#menu')&&!$('#menu').hidden){ menu(false); $('#burger').focus(); } });
}
function jump(id,snap){
  cancelAnimationFrame(glide);
  if(id==='sky'&&dive) toY(yOf(4)); else if(id==='home'||id==='top') toY(0);
  else { const el=document.getElementById(id); if(!el) return; toY(topOf(el)-(id==='projects'||id==='questions'?0:60)); el.tabIndex=-1; el.focus({preventScroll:true}); }
  if(snap) snapTo();
}
function menu(open){ if(!$('#menu')) return; $('#menu').hidden=!open; $('#burger').setAttribute('aria-expanded',open); document.documentElement.style.overflow=open?'hidden':''; if(open) head.classList.remove('solid'); else onScroll(); }
function yOf(i){ return topOf(dive)+STOPS[i]*unit; }
function go(i){
  const a=scrollY,b=yOf(i),t0=performance.now(),ms=2600; cancelAnimationFrame(glide);
  if(still) return toY(b);
  const f=n=>{ const p=clamp((n-t0)/ms); toY(mix(a,b,p<.5?2*p*p:1-(2-2*p)**2/2)); if(p<1) glide=requestAnimationFrame(f); }; glide=requestAnimationFrame(f);
}
}
let glide=0;

/* ENQUIRY. Settings > Yanelle Studio decides whether the site sends the message or the visitor's email app does. */
function enquiry(){
const {send:SEND_TO,email:EMAIL}=$('#form').dataset; $('#form').dataset.on=1;
$('#form').addEventListener('input',e=>{ if(e.target.checkValidity()) e.target.removeAttribute('aria-invalid'); });
$('#form').addEventListener('submit',async e=>{
  e.preventDefault(); const f=e.target, m=$('#msg'), all=[...f.elements], bad=all.filter(x=>x.willValidate&&!x.checkValidity());
  all.forEach(x=>x.removeAttribute('aria-invalid'));
  if(bad.length){ bad.forEach(x=>x.setAttribute('aria-invalid',true)); bad[0].focus(); m.textContent='Please add your name and a valid email address.'; return; }
  const v=i=>$('#f-'+i).value.trim(), data={name:v('name'),email:v('mail'),business:v('where'),project:f.kind?.value||'',message:v('note'),company_fax:$('#f-fax')?.value||''};
  if(SEND_TO){
    m.textContent='Sending…';
    try{ const r=await fetch(SEND_TO,{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json'},body:JSON.stringify(data)}); if(!r.ok) throw 0; f.reset(); m.textContent='Thank you. Your enquiry has been sent.'; }
    catch(_){ m.textContent=`That did not send. Please email me at ${EMAIL}.`; }
    return;
  }
  delete data.company_fax;
  const text=Object.entries(data).filter(([,x])=>x).map(([k,x])=>k[0].toUpperCase()+k.slice(1)+': '+x).join('\n');
  let ok=true; try{ await navigator.clipboard.writeText(text); }catch(_){ ok=false; }
  m.textContent=ok?`Your message is copied. Paste it into an email to ${EMAIL}, or `:`Send this to ${EMAIL}, or `;
  const a=document.createElement('a'); a.href=`mailto:${EMAIL}?subject=${encodeURIComponent('Website enquiry from '+data.name)}&body=${encodeURIComponent(text)}`; a.textContent='open it in your email app'; m.append(a,ok?'.':'.\n'+text);
});
}

start();
/* In the editor a widget is replaced after every change, so start again once things settle. */
let wait=0;
addEventListener('elementor/frontend/init',()=>['header','walk','contact','footer','projects'].forEach(w=>elementorFrontend.hooks.addAction(`frontend/element_ready/yanelle-${w}.default`,()=>{
  if(!elementorFrontend.isEditMode()) return; clearTimeout(wait); wait=setTimeout(start,60);
})));
})();
