<?php
header('Content-Type: text/html; charset=UTF-8');
$correct_password = 'KING123';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_login'])) {
    $password = $_POST['password'] ?? '';
    echo json_encode(['success' => $password === $correct_password]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>•─༏༏RS~`BDT - KING*☠༏༏•</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{width:100vw;height:100vh;overflow:hidden;background:#000;font-family:'Segoe UI',sans-serif;}
#site-frame{width:100%;height:100%;border:none;display:block;}
#overlay-wrapper{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:1000;width:225px;}
#overlay-box{position:relative;z-index:1;width:225px;background:radial-gradient(ellipse at 50% 50%,#1c1535 0%,#0d0b1a 70%,#080610 100%);border-radius:14px;padding:13px 13px 12px;cursor:grab;user-select:none;border:1.5px solid rgba(255,255,255,0.06);box-shadow:inset 0 0 30px rgba(100,0,255,0.10),inset 0 0 12px rgba(0,200,255,0.07),0 0 20px rgba(0,0,0,0.8);display:flex;flex-direction:column;align-items:center;}
#overlay-box:active{cursor:grabbing;}
.title-main{text-align:center;font-size:14px;font-weight:800;letter-spacing:1px;color:#00ffe0;text-shadow:0 0 7px #00ffe066;margin-bottom:2px;}
.title-sub{text-align:center;font-size:11px;font-weight:700;color:#ff00cc;text-shadow:0 0 5px #ff00cc66;margin-bottom:8px;letter-spacing:0.5px;}
.period-line{text-align:center;font-size:10.5px;color:#ffe600;font-weight:700;margin-bottom:5px;letter-spacing:0.4px;text-shadow:0 0 8px rgba(255,230,0,0.55);background:rgba(255,230,0,0.07);border-radius:5px;padding:2px 8px;width:94%;}
.password-input{width:78%;background:#2a2a3e;border:1.5px solid #3a3a5e;border-radius:8px;padding:7px 10px;color:#ccc;font-size:12px;outline:none;margin-bottom:7px;transition:border-color 0.2s;text-align:center;box-sizing:border-box;}
.password-input:focus{border-color:#00ffe055;}
.password-input::placeholder{color:#555;}
.error-msg{text-align:center;color:#ff4466;font-size:11px;margin-bottom:6px;font-weight:600;display:none;}
.btn-login{width:78%;background:linear-gradient(135deg,#00e5cc,#00bfff);color:#000;font-weight:800;font-size:12.5px;border:none;border-radius:8px;padding:7px 0;cursor:pointer;margin-bottom:9px;box-shadow:0 2px 8px rgba(0,200,255,0.18);}
#pred-section{display:none;width:100%;flex-direction:column;align-items:center;}
.next-signal{text-align:center;font-size:12px;font-weight:700;color:#ffe600;margin-bottom:6px;}
.next-signal span{color:#fff;}
.pred-label{text-align:center;font-size:13px;font-weight:600;color:#ccc;margin-bottom:4px;}
.pred-value{font-weight:800;font-size:14px;}
.pred-value.small{color:#00bfff;}
.pred-value.big{color:#ff4444;}
.conf-wrap{width:90%;margin-bottom:8px;}
.conf-row{display:flex;justify-content:space-between;font-size:10px;color:#aaa;margin-bottom:3px;}
.conf-pct{font-weight:700;}
.conf-bar-bg{width:100%;height:5px;background:#2a2a3e;border-radius:3px;overflow:hidden;}
.conf-bar{height:100%;border-radius:3px;transition:width 0.5s ease;}
.pred-num-wrap{position:relative;display:flex;justify-content:center;margin-bottom:8px;width:34%;}
.pred-num-box{width:100%;border-radius:7px;padding:5px 0;text-align:center;font-size:20px;font-weight:900;color:#fff;transition:background 0.4s,box-shadow 0.4s;}
.pred-num-box.green{background:linear-gradient(135deg,#1db954,#0f9b3e);box-shadow:0 0 10px rgba(0,255,80,0.3);}
.pred-num-box.red{background:linear-gradient(135deg,#e63946,#9b1b1b);box-shadow:0 0 10px rgba(255,50,50,0.3);}
.hist-label{font-size:9.5px;color:#777;text-align:center;margin-bottom:4px;letter-spacing:0.5px;}
.hist-row{display:flex;justify-content:center;gap:4px;margin-bottom:8px;width:100%;}
.hist-item{width:26px;height:26px;border-radius:5px;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;}
.hist-item.s{background:linear-gradient(135deg,#1a6b38,#0d4020);border:1px solid rgba(0,255,100,0.25);}
.hist-item.b{background:linear-gradient(135deg,#7b1a1a,#4a0f0f);border:1px solid rgba(255,60,60,0.25);}
.analyzing{color:#00ffe0;font-size:11px;font-weight:700;margin-bottom:8px;letter-spacing:0.5px;text-align:center;}
.btn-telegram{width:100%;background:linear-gradient(135deg,#1a8cff,#0055cc);color:#fff;font-weight:700;font-size:12px;border:none;border-radius:8px;padding:8px 0;cursor:pointer;text-decoration:none;display:block;text-align:center;box-shadow:0 2px 8px rgba(0,100,255,0.18);box-sizing:border-box;}
@keyframes shake{0%,100%{transform:translateX(0);}25%{transform:translateX(-5px);}75%{transform:translateX(5px);}}
</style>
</head>
<body>

<iframe id="site-frame" src="https://hgnice.cc/#/register?invitationCode=456211530649"></iframe>

<div id="overlay-wrapper">
  <canvas id="neon-canvas" style="position:absolute;inset:-3px;border-radius:17px;pointer-events:none;z-index:2;width:calc(100% + 6px);height:calc(100% + 6px);"></canvas>
  <div id="overlay-box">
    <div class="title-main">•─༏༏RS~`BDT - KING*☠༏༏•</div>
    <div class="title-sub">WINGO VIP MOD</div>

    <div id="login-section" style="width:100%;display:flex;flex-direction:column;align-items:center;">
      <input class="password-input" type="password" id="pw-input" placeholder="Enter Password" autocomplete="off"/>
      <div class="error-msg" id="error-msg">Wrong Password!</div>
      <button class="btn-login" onclick="doLogin()">Login</button>
    </div>

    <div id="pred-section" style="display:none;width:100%;flex-direction:column;align-items:center;">
      <div class="period-line" id="period-display">-</div>
      <div class="next-signal">Next Signal: <span id="countdown">30s</span></div>
      <div id="analyzing-msg" class="analyzing" style="display:none;">🔍 Analyzing Pattern...</div>
      <div id="pred-content">
        <div class="pred-label">Prediction: <span class="pred-value small" id="pred-label">SMALL</span></div>
        <div class="conf-wrap">
          <div class="conf-row"><span>Confidence</span><span class="conf-pct" id="conf-pct" style="color:#00ff88;">75%</span></div>
          <div class="conf-bar-bg"><div class="conf-bar" id="conf-bar" style="width:75%;background:linear-gradient(90deg,#00cc66,#00ff88);"></div></div>
        </div>
        <div class="pred-num-wrap" style="position:relative;display:flex;justify-content:center;margin-bottom:8px;width:100%;">
          <canvas id="num-canvas" style="position:absolute;inset:-3px;border-radius:10px;pointer-events:none;z-index:2;width:calc(100% + 6px);height:calc(100% + 6px);"></canvas>
          <div class="pred-num-box green" id="pred-box" style="width:34%;">1</div>
        </div>
        <div class="hist-label">RECENT RESULTS</div>
        <div class="hist-row" id="hist-row"></div>
      </div>
    </div>

    <a class="btn-telegram" href="https://t.me/+LGlQYmHCkxkwNjg1" target="_blank">📢 Join Telegram Channel</a>
  </div>
</div>

<script>
const HISTORY_API = 'https://draw.ar-lottery01.com/WinGo/WinGo_30S/GetHistoryIssuePage.json';
let currentWin = -1;
let lastPeriod = null;
let historyData = [];

// -------- LOGIN --------
function doLogin() {
  const pw = document.getElementById('pw-input').value.trim();
  if (!pw) { shake(); return; }
  const fd = new FormData();
  fd.append('ajax_login','1');
  fd.append('password', pw);
  fetch('index.php',{method:'POST',body:fd})
    .then(r=>r.json())
    .then(d=>{ if(d.success) showPrediction(); else { shake(); showError(); } })
    .catch(()=>shake());
}
document.getElementById('pw-input').addEventListener('keydown',e=>{ if(e.key==='Enter') doLogin(); });
function shake(){
  const inp=document.getElementById('pw-input');
  inp.style.animation='shake 0.3s ease';
  inp.style.borderColor='#ff4466';
  setTimeout(()=>{ inp.style.animation='none'; inp.style.borderColor='#3a3a5e'; },1500);
}
function showError(){
  const e=document.getElementById('error-msg');
  e.style.display='block';
  setTimeout(()=>e.style.display='none',2000);
}

// -------- HISTORY & PREDICTION --------
async function fetchHistory(){
  try{
    const res=await fetch(HISTORY_API+'?ts='+Date.now());
    if(!res.ok) return [];
    const data=await res.json();
    const list=data?.data?.list;
    if(!Array.isArray(list)||list.length===0) return [];
    return list.slice(0,15).map(item=>{
      const rawNum=Number(item.number??item.num??item.openCode??0);
      const num=isNaN(rawNum)?0:rawNum%10;
      return {num, sb: num>=5?'BIG':'SMALL'};
    });
  }catch(_){return [];}
}

async function fetchNextPeriod(){
  try{
    const res=await fetch(HISTORY_API+'?ts='+Date.now());
    if(!res.ok) return null;
    const data=await res.json();
    const list=data?.data?.list;
    if(!Array.isArray(list)||list.length===0) return null;
    const latest=list[0];
    const issueNum=latest.issueNumber||latest.issue||latest.period;
    if(!issueNum) return null;
    return (BigInt(issueNum)+1n).toString();
  }catch(_){return null;}
}

function analyzeAndPredict(history){
  if(history.length===0){
    const sb=Math.random()<0.5?'SMALL':'BIG';
    const num=sb==='SMALL'?Math.floor(Math.random()*5):Math.floor(Math.random()*5)+5;
    return {sb,num,confidence:50};
  }
  const recent=history.slice(0,Math.min(10,history.length));
  let streakLen=1;
  const lastSB=recent[0].sb;
  for(let i=1;i<recent.length;i++){
    if(recent[i].sb===lastSB) streakLen++;
    else break;
  }
  const bigCount=recent.filter(r=>r.sb==='BIG').length;
  const smallCount=recent.length-bigCount;
  let score=0;
  if(streakLen>=3) score+=lastSB==='BIG'?-35:35;
  else if(streakLen===2) score+=lastSB==='BIG'?-15:15;
  else score+=lastSB==='BIG'?8:-8;
  const freqBias=bigCount-smallCount;
  if(Math.abs(freqBias)>=3) score+=freqBias>0?-20:20;
  if(recent.length>=4){
    const altScore=recent.slice(0,4).reduce((acc,r,i)=>{
      const expected=i%2===0?recent[0].sb:(recent[0].sb==='BIG'?'SMALL':'BIG');
      return acc+(r.sb===expected?1:-1);
    },0);
    if(altScore>=3){
      const nextExpected=recent[0].sb==='BIG'?'SMALL':'BIG';
      score+=nextExpected==='BIG'?12:-12;
    }
  }
  const sb=score>0?'BIG':'SMALL';
  const confidence=Math.round(Math.min(92,Math.max(55,55+Math.abs(score))));
  const sameHistory=recent.filter(r=>r.sb===sb).map(r=>r.num);
  let num;
  if(sameHistory.length>=2){
    const lastSame=sameHistory[0];
    const pool=sb==='SMALL'?[0,1,2,3,4]:[5,6,7,8,9];
    const filtered=pool.filter(n=>n!==lastSame);
    num=filtered[Math.floor(Math.random()*filtered.length)];
  } else {
    num=sb==='SMALL'?Math.floor(Math.random()*5):Math.floor(Math.random()*5)+5;
  }
  return {sb,num,confidence};
}

function updateConfBar(conf){
  const bar=document.getElementById('conf-bar');
  const pct=document.getElementById('conf-pct');
  bar.style.width=conf+'%';
  if(conf>=75){bar.style.background='linear-gradient(90deg,#00cc66,#00ff88)';pct.style.color='#00ff88';}
  else if(conf>=60){bar.style.background='linear-gradient(90deg,#cc9900,#ffe600)';pct.style.color='#ffe600';}
  else{bar.style.background='linear-gradient(90deg,#cc4400,#ff8844)';pct.style.color='#ff8844';}
  pct.textContent=conf+'%';
}

function renderHistory(hist){
  const row=document.getElementById('hist-row');
  row.innerHTML='';
  hist.slice(0,6).forEach((h,i)=>{
    const div=document.createElement('div');
    div.className='hist-item '+(h.sb==='SMALL'?'s':'b');
    div.style.opacity=String(1-i*0.12);
    div.textContent=h.num;
    row.appendChild(div);
  });
}

function setPrediction(result){
  const isSmall=result.sb==='SMALL';
  const lbl=document.getElementById('pred-label');
  const box=document.getElementById('pred-box');
  lbl.textContent=result.sb;
  lbl.className='pred-value '+(isSmall?'small':'big');
  box.textContent=result.num;
  box.className='pred-num-box '+(isSmall?'green':'red');
  updateConfBar(result.confidence);
  if(window.setNumColor) window.setNumColor(isSmall);
}

async function tick(){
  const now=new Date();
  const totalSec=now.getHours()*3600+now.getMinutes()*60+now.getSeconds();
  const winIdx=Math.floor(totalSec/30);
  const remaining=30-(totalSec%30);
  document.getElementById('countdown').textContent=remaining+'s';

  if(winIdx!==currentWin){
    currentWin=winIdx;
    document.getElementById('analyzing-msg').style.display='block';
    document.getElementById('pred-content').style.display='none';

    const [hist,realPeriod]=await Promise.all([fetchHistory(),fetchNextPeriod()]);
    if(hist.length>0){ historyData=hist; renderHistory(hist); }
    if(realPeriod){ lastPeriod=realPeriod; document.getElementById('period-display').textContent=realPeriod; }
    else if(lastPeriod){ lastPeriod=(BigInt(lastPeriod)+1n).toString(); document.getElementById('period-display').textContent=lastPeriod; }

    const result=analyzeAndPredict(historyData);
    setPrediction(result);

    document.getElementById('analyzing-msg').style.display='none';
    document.getElementById('pred-content').style.display='block';
  }
}

function showPrediction(){
  document.getElementById('login-section').style.display='none';
  document.getElementById('pred-section').style.display='flex';
  tick();
  setInterval(tick,1000);
}

// -------- NEON CANVAS --------
(function(){
  const canvas=document.getElementById('neon-canvas');
  const ctx=canvas.getContext('2d');
  const colors=['#00ffe0','#ff00cc','#ffe600','#00bfff','#cc44ff'];
  let frame=0;
  function resize(){ canvas.width=canvas.offsetWidth; canvas.height=canvas.offsetHeight; }
  new ResizeObserver(resize).observe(canvas); resize();
  function draw(){
    const w=canvas.width,h=canvas.height;
    ctx.clearRect(0,0,w,h); frame++;
    const t=frame*0.02;
    [[0,0],[1,0],[1,1],[0,1]].forEach(([cx,cy],i)=>{
      const x=cx*w,y=cy*h,r=28+Math.sin(t+i*1.2)*10;
      const c=Math.floor((t+i)%colors.length);
      const g=ctx.createRadialGradient(x,y,2,x,y,r);
      g.addColorStop(0,colors[c]+'cc'); g.addColorStop(1,'transparent');
      ctx.fillStyle=g; ctx.beginPath(); ctx.arc(x,y,r,0,Math.PI*2); ctx.fill();
    });
    const perim=2*(w+h),pos=((t*0.3)%1)*perim;
    let dx=0,dy=0;
    if(pos<w){dx=pos;dy=0;}else if(pos<w+h){dx=w;dy=pos-w;}else if(pos<2*w+h){dx=w-(pos-w-h);dy=h;}else{dx=0;dy=h-(pos-2*w-h);}
    const gw=ctx.createRadialGradient(dx,dy,1,dx,dy,16);
    const c2=colors[Math.floor(t*2)%colors.length];
    gw.addColorStop(0,c2+'ff');gw.addColorStop(0.5,c2+'88');gw.addColorStop(1,'transparent');
    ctx.fillStyle=gw;ctx.beginPath();ctx.arc(dx,dy,16,0,Math.PI*2);ctx.fill();
    requestAnimationFrame(draw);
  }
  draw();
})();

// -------- NUMBER GLOW CANVAS --------
(function(){
  const canvas=document.getElementById('num-canvas');
  const ctx=canvas.getContext('2d');
  let isSmall=true;
  window.setNumColor=function(s){isSmall=s;};
  function resize(){canvas.width=canvas.offsetWidth;canvas.height=canvas.offsetHeight;}
  new ResizeObserver(resize).observe(canvas); resize();
  let frame=0;
  function draw(){
    frame++;
    const t=frame*0.05,w=canvas.width,h=canvas.height;
    ctx.clearRect(0,0,w,h);
    const alpha=0.3+0.3*Math.abs(Math.sin(t));
    const color=isSmall?`rgba(0,200,100,${alpha})`:`rgba(255,60,60,${alpha})`;
    const r=Math.min(w,h)/2+8+Math.sin(t*1.5)*6;
    const g=ctx.createRadialGradient(w/2,h/2,1,w/2,h/2,r);
    g.addColorStop(0,color);g.addColorStop(1,'transparent');
    ctx.fillStyle=g;ctx.beginPath();ctx.arc(w/2,h/2,r,0,Math.PI*2);ctx.fill();
    requestAnimationFrame(draw);
  }
  draw();
})();

// -------- DRAG --------
(function(){
  const wrapper=document.getElementById('overlay-wrapper');
  let dragging=false,startX=0,startY=0,origL=0,origT=0;
  wrapper.addEventListener('pointerdown',e=>{
    if(['INPUT','BUTTON','A'].includes(e.target.tagName)) return;
    e.preventDefault(); dragging=true;
    startX=e.clientX;startY=e.clientY;
    const r=wrapper.getBoundingClientRect();origL=r.left;origT=r.top;
    wrapper.style.cursor='grabbing';
    window.addEventListener('pointermove',move);window.addEventListener('pointerup',up);
  });
  function move(e){
    if(!dragging)return;
    const l=Math.max(0,Math.min(window.innerWidth-wrapper.offsetWidth,origL+e.clientX-startX));
    const t=Math.max(0,Math.min(window.innerHeight-wrapper.offsetHeight,origT+e.clientY-startY));
    wrapper.style.left=l+'px';wrapper.style.top=t+'px';wrapper.style.transform='none';
  }
  function up(){dragging=false;wrapper.style.cursor='grab';window.removeEventListener('pointermove',move);window.removeEventListener('pointerup',up);}
})();
</script>
</body>
</html>