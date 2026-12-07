<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>EnergíaHogar · @yield('title')</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;color:#f3eeff;font:15px/1.5 'Plus Jakarta Sans',system-ui,sans-serif;background:radial-gradient(ellipse at 50% -10%,#2b1259 0,#0b0518 45%,#07040f 80%) #07040f;display:grid;place-items:center;overflow-x:hidden;position:relative}
body::before{content:"";position:fixed;left:50%;bottom:-860px;width:1500px;height:1100px;transform:translateX(-50%);border-radius:50%;background:radial-gradient(ellipse at 50% 0,#4c1d95aa 0,#1a0b3d 38%,#07040f 70%);border-top:2px solid #e9d5ff;box-shadow:0 -6px 40px #a855f7,0 -30px 140px #7c3aed99,inset 0 30px 90px #7c3aed66;pointer-events:none}
.box{position:relative;z-index:2;width:min(420px,92vw);padding:34px 30px;border-radius:22px;background:rgba(18,9,38,.72);border:1px solid rgba(167,139,250,.28);backdrop-filter:blur(14px);box-shadow:0 20px 80px #0008}
.brand{text-align:center;font-size:2rem;font-weight:800;letter-spacing:-.02em;margin:0 0 4px}
.sub{text-align:center;color:#a59bc4;margin:0 0 22px;font-size:.88rem}
label{display:block;font-size:.75rem;color:#a59bc4;margin:12px 0 4px}
input{width:100%;padding:10px 12px;border-radius:10px;border:1px solid rgba(167,139,250,.28);background:rgba(10,5,24,.8);color:#f3eeff;font:inherit}
input:focus{outline:2px solid #a78bfa55}
.btn{width:100%;margin-top:18px;padding:11px;border:0;border-radius:999px;background:linear-gradient(90deg,#7c3aed,#c084fc);color:#fff;font:inherit;font-weight:600;cursor:pointer;box-shadow:0 0 28px #7c3aed77}
.ln{background:none;border:0;color:#c4b5fd;cursor:pointer;font:inherit;padding:0;text-decoration:underline}
.alt{text-align:center;margin-top:16px;color:#a59bc4;font-size:.85rem}.alt a{color:#c4b5fd}
.err{background:#3b0d1d;border:1px solid #7f1d3a;color:#fda4af;border-radius:10px;padding:8px 12px;margin-bottom:10px;font-size:.85rem}
.ok{background:#0d2a22;border:1px solid #14624a;color:#86efac;border-radius:10px;padding:8px 12px;margin-bottom:10px;font-size:.85rem}
.dev{background:#241447;border:1px dashed #8b5cf6;color:#ddd6fe;border-radius:10px;padding:10px 12px;margin-bottom:12px;font-size:.82rem}
.dev b{font-size:1.1rem;letter-spacing:.2em}
.code{text-align:center;font-size:1.8rem;letter-spacing:.7em;padding-left:.7em}

@keyframes up{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:none}}
@keyframes down{from{opacity:0;transform:translateY(-24px)}to{opacity:1;transform:none}}
@keyframes tw{0%,100%{opacity:.1}50%{opacity:.9}}
@keyframes pulse{0%,100%{filter:brightness(1)}50%{filter:brightness(1.45)}}
@keyframes glow{0%,100%{box-shadow:0 0 22px #7c3aed77}50%{box-shadow:0 0 46px #c084fcaa}}
@keyframes grow{from{transform:scaleX(0)}}
@keyframes sweep{0%{left:-60%}60%,100%{left:130%}}
@keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-7px)}40%,80%{transform:translateX(7px)}}
.sky{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
.st{position:absolute;border-radius:50%;background:#fff;opacity:.1;animation:tw 3s ease-in-out infinite}
input{transition:border-color .2s,box-shadow .2s}
input:focus{outline:none;border-color:#a78bfa;box-shadow:0 0 0 3px #a78bfa33}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}.rv{opacity:1!important;transform:none!important}html{scroll-behavior:auto}}

body::before{animation:pulse 6s ease-in-out infinite}
.box{animation:up .9s cubic-bezier(.2,.8,.2,1) backwards}
.box>*{animation:up .8s cubic-bezier(.2,.8,.2,1) backwards}
.box>*:nth-child(1){animation-delay:.2s}.box>*:nth-child(2){animation-delay:.3s}.box>*:nth-child(3){animation-delay:.4s}.box>*:nth-child(4){animation-delay:.5s}.box>*:nth-child(5){animation-delay:.6s}.box>*:nth-child(6){animation-delay:.7s}
.err{animation:shake .5s .2s}
.box{position:relative}
.btn{position:relative;overflow:hidden;transition:transform .2s,box-shadow .25s;animation:glow 3s ease-in-out infinite}
.btn::after{content:"";position:absolute;top:0;left:-60%;width:40%;height:100%;background:linear-gradient(90deg,transparent,#ffffff55,transparent);transform:skewX(-20deg);animation:sweep 3.2s ease-in-out infinite}
.btn:hover{transform:translateY(-2px)}.btn:active{transform:scale(.98)}
.alt a,.ln{transition:color .2s}.alt a:hover,.ln:hover{color:#fff}
</style></head><body><div class="sky"></div><div class="box">
<h1 class="brand">Energía</h1><p class="sub">@yield('sub')</p>
@if(session('status'))<div class="ok">{{ session('status') }}</div>@endif
@if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
@yield('content')
</div><script>(function(){const sk=document.querySelector('.sky');if(!sk)return;for(let i=0;i<48;i++){const s=document.createElement('i'),z=Math.random()*2+1;s.className='st';s.style.cssText=`left:${Math.random()*100}%;top:${Math.random()*100}%;width:${z}px;height:${z}px;animation-duration:${2+Math.random()*4}s;animation-delay:${Math.random()*4}s`;sk.appendChild(s)}})();</script></body></html>
