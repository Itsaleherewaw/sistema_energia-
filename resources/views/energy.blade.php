@php
$n = fn($v,$d=2) => $v === null ? '—' : number_format($v,$d,',','.');
$days = (int)$p['days'];
$names = $appliances->map(fn($a)=>\Illuminate\Support\Str::before($a->name,' ('))->values();
$monthly = $appliances->map(fn($a)=>round($a->monthlyKwh($days),2))->values();
$xmax = max($p['b'],$fn['adj']->hours,$sc['x'] ?? 0,1)*1.25;
$fx = collect(range(0,20))->map(fn($i)=>['x'=>round($i/20*$xmax,3),'y'=>round(($fn['f'])($i/20*$xmax),3)]);
$bisE = collect($bis['rows'])->pluck('ea')->all(); $newE = collect($new['rows'])->pluck('ea')->all();
$len = max(count($bisE),count($newE),1);
$conv = ['labels'=>range(1,$len),'bis'=>array_pad($bisE,$len,null),'new'=>array_pad($newE,$len,null)];
@endphp
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>EnergíaHogar · Modelo numérico</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#0b0b0f;--side:#0f0f14;--card:#14141b;--bd:#23232d;--tx:#f2f2f5;--mu:#8b8b99;--or:#c084fc;--gr:#10b981;--pu:#8b5cf6;--bl:#3b82f6;--pk:#ec4899;--cy:#22d3ee}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--tx);font:14px/1.5 Inter,system-ui,sans-serif}
aside{position:fixed;inset:0 auto 0 0;width:230px;background:linear-gradient(#0f0f14 60%,#2a1a05);border-right:1px solid var(--bd);padding:16px 12px;display:flex;flex-direction:column;gap:4px}
.logo{display:flex;gap:10px;align-items:center;margin-bottom:18px}.logo i{width:34px;height:34px;border-radius:9px;background:var(--or);display:grid;place-items:center;font-style:normal}
.logo b{display:block}.logo small{color:var(--mu);font-size:.7rem}
aside h6{margin:14px 8px 4px;color:var(--mu);font-size:.65rem;letter-spacing:.08em}
aside a{color:#c9c9d3;text-decoration:none;padding:8px 10px;border-radius:8px;font-size:.85rem}
aside a.on{background:#2a1f08;border:1px solid #6b4a0c;color:var(--or)}aside a:hover{background:#1b1b24}
.me{margin-top:auto;border:1px solid var(--bd);border-radius:10px;padding:10px;display:flex;gap:9px;align-items:center;background:#14141b}
.me i{width:30px;height:30px;border-radius:8px;background:var(--pu);display:grid;place-items:center;font-style:normal;font-size:.7rem}
.wrap{margin-left:230px}
header{display:flex;justify-content:space-between;align-items:center;padding:12px 24px;border-bottom:1px solid var(--bd);flex-wrap:wrap;gap:8px}
header h2{margin:0;font-size:1rem}header small{color:var(--mu)}
.pill{border:1px solid var(--bd);background:#14141b;border-radius:999px;padding:4px 11px;font-size:.75rem;margin-left:6px}.pill.or{color:var(--or);border-color:#6b4a0c}
main{padding:18px 24px 30px;max-width:1250px;margin:auto}
.hero{border:1px solid var(--bd);border-radius:14px;padding:24px;background:radial-gradient(circle at 90% 0,#2a1a4a55,transparent 50%),#101016;margin-bottom:22px}
.tag{display:inline-block;border:1px solid var(--bd);border-radius:999px;padding:3px 10px;font-size:.72rem;color:#c9c9d3}
.hero h1{margin:10px 0 6px;font-size:1.8rem;max-width:560px;line-height:1.2}.hero p{color:var(--mu);max-width:560px;margin:0}
.sec{display:flex;justify-content:space-between;align-items:center;margin:20px 0 10px}.sec h3{margin:0;font-size:.95rem}.sec span{color:var(--mu);font-size:.75rem}
.g4{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px}
.g3{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:14px}
.c{background:var(--card);border:1px solid var(--bd);border-radius:12px;padding:14px;position:relative;overflow:hidden}
.c::before{content:"";position:absolute;inset:0;background:radial-gradient(circle at 100% 0,var(--gl,#fff0),transparent 55%);opacity:.28;pointer-events:none}
.k b{font-size:1.5rem;display:block;margin:4px 0}.k small{color:var(--mu)}.k .t{font-weight:600}
.btn{display:block;width:100%;margin-top:10px;background:#1d1d27;border:1px solid var(--bd);color:var(--tx);border-radius:8px;padding:8px;cursor:pointer;font:inherit;font-weight:600}
.btn:hover{border-color:var(--or)}
.c h4{margin:0}.c .s{color:var(--mu);font-size:.72rem;margin-bottom:8px}
.b{float:right;font-size:.7rem;padding:2px 8px;border-radius:6px;border:1px solid}.b.or{color:var(--or);border-color:#6b4a0c;background:#2a1f08}.b.gr{color:var(--gr);border-color:#065f46;background:#06281d}
canvas{max-height:230px}
.donut{position:relative;max-width:190px;margin:auto}.donut div{position:absolute;inset:0;display:grid;place-content:center;text-align:center}.donut b{font-size:1.7rem}
.dbox{background:linear-gradient(145deg,#5b21b6,#2e1065);border-color:#7c3aed}
.w{overflow-x:auto}table{border-collapse:collapse;width:100%;font-size:.82rem}
th{color:var(--mu);font-size:.68rem;letter-spacing:.06em;text-transform:uppercase;text-align:right;padding:8px;border-bottom:1px solid var(--bd)}
td{padding:7px 8px;border-bottom:1px solid #1c1c25;text-align:right;white-space:nowrap}th:first-child,td:first-child{text-align:left}
td input{width:68px;background:#0e0e14;border:1px solid var(--bd);color:var(--tx);border-radius:6px;padding:4px 6px;text-align:right}
input[type=radio]{accent-color:var(--or)}
.pb{display:inline-block;height:6px;border-radius:4px;background:var(--or);vertical-align:middle;margin-right:6px}
.ok{color:var(--gr)}.er{color:#f87171}
.params{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px}
.params label{font-size:.7rem;color:var(--mu);display:block}
.params input{width:100%;background:#0e0e14;border:1px solid var(--bd);color:var(--tx);border-radius:7px;padding:6px 8px}
code{background:#1d1d27;padding:1px 6px;border-radius:5px;color:var(--or)}
.save{background:var(--or);color:#111;border:0;border-radius:8px;padding:9px 16px;font-weight:700;cursor:pointer;margin-top:12px}
footer{text-align:center;color:var(--mu);font-size:.75rem;padding:20px;border-top:1px solid var(--bd)}
@media(max-width:900px){aside{display:none}.wrap{margin:0}}

:root{--bg:#07040f;--card:rgba(24,12,48,.62);--bd:rgba(167,139,250,.2);--tx:#f3eeff;--mu:#a59bc4;--hd:rgba(167,139,250,.08)}
body{background:radial-gradient(ellipse at 50% -10%,#2b1259 0,#0b0518 45%,#07040f 80%) fixed #07040f}
.wrap{margin-left:0}
nav.top{position:sticky;top:12px;z-index:30;max-width:1150px;margin:12px auto 0;display:flex;align-items:center;justify-content:space-between;gap:14px;padding:8px 16px;border-radius:999px;background:rgba(18,9,38,.78);border:1px solid var(--bd);backdrop-filter:blur(12px)}
nav.top .brand{font-weight:600;letter-spacing:.08em;color:var(--tx);text-decoration:none}
nav.top .links{display:flex;gap:6px}nav.top .links a{color:#cfc6ea;text-decoration:none;font-size:.82rem;padding:6px 11px;border-radius:999px}
nav.top .links a:hover{background:rgba(167,139,250,.15);color:#fff}
nav.top .right{display:flex;align-items:center;gap:8px}
.out{background:#fff;color:#1b0b3a;border:0;border-radius:999px;padding:6px 14px;font-weight:600;cursor:pointer}
.pill.or{color:#d8b4fe;border-color:#5b3a9a;background:#2a1250}
.hero{position:relative;text-align:center;overflow:hidden;border-radius:26px;padding:64px 20px 120px;border:1px solid rgba(167,139,250,.28);background:radial-gradient(ellipse at 50% 125%,#8b5cf6 0,#3b0f7a 26%,transparent 62%),radial-gradient(circle at 50% 30%,#1a0b3d 0,#07040f 72%)}
.hero::before{content:"";position:absolute;left:50%;top:-52%;width:640px;height:640px;transform:translateX(-50%);border-radius:50%;background:radial-gradient(circle at 50% 100%,#c4b5fd 0,#7c3aed 24%,#2e1065 54%,#0b0420 76%);box-shadow:0 0 120px #7c3aed88;opacity:.75}
.hero>*{position:relative;z-index:1}
.hero h1{margin:16px auto 4px;max-width:none;font-size:3.2rem;font-weight:300;letter-spacing:.4em;padding-left:.4em}
.hero h2{margin:0 0 10px;font-weight:500;font-size:1.15rem}
.hero p{margin:0 auto 22px;color:#cfc6ea}
.cta{display:inline-block;padding:10px 22px;border-radius:999px;background:linear-gradient(90deg,#7c3aed,#c084fc);color:#fff;text-decoration:none;font-weight:600;box-shadow:0 0 28px #7c3aed77}
.c{backdrop-filter:blur(6px)}
.params input,td input{background:rgba(10,5,24,.8)}
td{border-bottom-color:rgba(167,139,250,.12)}
code{background:rgba(167,139,250,.14)}
.b.or{color:#d8b4fe;border-color:#5b3a9a;background:#2a1250}
@media(max-width:900px){nav.top .links{display:none}nav.top{border-radius:18px}.hero h1{font-size:2.1rem}}

body{font-family:'Plus Jakarta Sans',system-ui,sans-serif}
h1,h2,h3,h4{font-weight:700;letter-spacing:-.01em}
.k b{font-weight:800}
.hero{padding:70px 20px 250px}
.hero h1{max-width:780px;font-size:3.1rem;font-weight:800;letter-spacing:-.025em;line-height:1.1;padding-left:0;margin:18px auto 12px;text-transform:none}
.hero .ul{text-decoration:underline wavy #c084fc;text-decoration-thickness:2px;text-underline-offset:9px}
.hero h2{background:linear-gradient(180deg,#fff 10%,#7d6aa8);-webkit-background-clip:text;background-clip:text;color:transparent;font-size:1.5rem;font-weight:700;margin:0 0 12px}
.hero::before{left:50%;top:auto;bottom:-860px;width:1500px;height:1100px;transform:translateX(-50%);border-radius:50%;background:radial-gradient(ellipse at 50% 0,#4c1d95aa 0,#1a0b3d 38%,#07040f 70%);border-top:2px solid #e9d5ff;box-shadow:0 -6px 40px #a855f7,0 -30px 140px #7c3aed99,inset 0 30px 90px #7c3aed66;opacity:1}
@media(max-width:900px){.hero h1{font-size:2rem}.hero h2{font-size:1.15rem}.hero{padding-bottom:200px}}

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

html{scroll-behavior:smooth}
.wrap{position:relative;z-index:1}
nav.top{animation:down .8s cubic-bezier(.2,.8,.2,1) backwards}
nav.top .links a{transition:background .25s,color .25s}
nav.top .links a.act{background:rgba(167,139,250,.24);color:#fff}
.out{transition:transform .2s,box-shadow .2s}.out:hover{transform:translateY(-1px);box-shadow:0 0 22px #c4b5fd88}
.hero>*{animation:up .9s cubic-bezier(.2,.8,.2,1) backwards}
.hero>*:nth-child(1){animation-delay:.15s}.hero>*:nth-child(2){animation-delay:.3s}.hero>*:nth-child(3){animation-delay:.45s}.hero>*:nth-child(4){animation-delay:.6s}
.hero>.cta{animation:up .9s .75s cubic-bezier(.2,.8,.2,1) backwards,glow 3s 1.7s ease-in-out infinite;transition:transform .25s}
.cta:hover{transform:translateY(-3px) scale(1.05)}
.hero::before{animation:pulse 6s ease-in-out infinite}
.c{transition:transform .3s,border-color .3s,box-shadow .3s}
.c:hover{transform:translateY(-3px);border-color:rgba(192,132,252,.5);box-shadow:0 12px 40px #7c3aed33}
details.c:hover{transform:none}
td,th{transition:background .2s}tr:hover td{background:rgba(167,139,250,.08)}
.pb{transform-origin:left center;animation:grow 1.1s .2s cubic-bezier(.2,.8,.2,1) backwards}
.save{transition:transform .2s,box-shadow .25s}.save:hover{transform:translateY(-2px);box-shadow:0 0 30px #c084fc88}
summary{transition:color .2s}summary:hover{color:#e9d5ff}
.rv{opacity:0;transform:translateY(26px);transition:opacity .8s cubic-bezier(.2,.8,.2,1),transform .8s cubic-bezier(.2,.8,.2,1)}
.rv.in{opacity:1;transform:none}
</style></head><body><div class="sky"></div>

<div class="wrap" id="top">
<nav class="top">
<a class="brand" href="#top">EnergíaHogar</a>
<div class="links"><a href="#inv">Inventario</a><a href="#met">Métodos</a><a href="#cmp">Comparación</a><a href="#sens">Sensibilidad</a><a href="#curva">Curva de carga</a></div>
<div class="right"><span class="pill or">Meta {{ $n($p['meta'],0) }} kWh</span><span class="pill">{{ Auth::user()->name }}</span>
<form method="POST" action="{{ route('logout') }}" style="margin:0">@csrf<button class="out">Salir</button></form></div>
</nav>
<main>
<div class="hero"><span class="tag">Bisección · Falsa posición · Secante · Newton-Raphson</span>
<h1>Optimiza el <span class="ul">consumo</span> de tu hogar</h1>
<h2>Alcanza tu meta mensual con métodos numéricos</h2>
<p>Estima el consumo por equipo, resuelve <code>f(x)=E(x)−meta=0</code> y calcula cuántas horas diarias puede usarse el equipo ajustable. Datos referenciales, no mediciones reales.</p>
<a class="cta" href="#inv">Ver inventario</a></div>

<form method="POST" action="{{ route('energy.save') }}">@csrf
<div class="sec" id="par"><h3>Parámetros del modelo</h3><span>Editables</span></div>
<div class="c"><div class="params">
@foreach([['days','Días del mes'],['meta','Meta (kWh/mes)'],['price','Precio (Bs/kWh)'],['tol','Tolerancia ε'],['a','Intervalo a'],['b','Intervalo b'],['x0','x₀ Newton'],['max','Iter. máx.']] as [$k,$l])
<div><label>{{ $l }}</label><input name="{{ $k }}" type="number" step="any" value="{{ $p[$k] }}"></div>@endforeach
</div></div>

<div class="sec"><h3>Tarifa por bloques (supuestos editables)</h3><span>No es el pliego oficial de la AETN</span></div>
<div class="c"><div class="params">
@foreach([['l1','Bloque 1 hasta (kWh)'],['t1','Precio bloque 1 (Bs/kWh)'],['l2','Bloque 2 hasta (kWh)'],['t2','Precio bloque 2 (Bs/kWh)'],['t3','Precio bloque 3 (Bs/kWh)'],['cmeta','Meta de costo (Bs/mes)']] as [$k,$l])
<div><label>{{ $l }}</label><input name="{{ $k }}" type="number" step="any" value="{{ $p[$k] }}"></div>@endforeach
</div></div>

<div class="sec"><h3>Resumen principal</h3><span>Escenario inicial</span></div>
<div class="g4">
<div class="c k" style="--gl:var(--gr)"><span class="t">Consumo mensual</span><b>{{ $n($fn['total']) }} kWh</b><small>{{ $n($fn['total']/$days,3) }} kWh/día promedio</small></div>
<div class="c k" style="--gl:var(--or)"><span class="t">Meta</span><b>{{ $n($p['meta'],0) }} kWh</b><small>Equipo ajustable: {{ \Illuminate\Support\Str::before($fn['adj']->name,' (') }}</small></div>
<div class="c k" style="--gl:var(--pu)"><span class="t">Raíz · Bisección</span><b>{{ $bis['ok'] ? $n($bis['root'],3).' h/día' : '—' }}</b><small>{{ count($bis['rows']) }} iteraciones</small></div>
<div class="c k" style="--gl:var(--bl)"><span class="t">Raíz · Newton-Raphson</span><b>{{ $new['ok'] ? $n($new['root'],3).' h/día' : '—' }}</b><small>{{ count($new['rows']) }} iteraciones</small></div>
</div>
@if($sc)
<div class="sec" id="esc"><h3>Escenario ajustado</h3><span class="{{ $sc['valid']?'ok':'er' }}">{{ $sc['valid']?'0 ≤ x ≤ 24':'fuera de rango' }}</span></div>
<div class="g4">
<div class="c k" style="--gl:var(--gr)"><span class="t">Ahorro mensual</span><b>{{ $n($sc['saving']) }} kWh</b><small>{{ $n($fn['adj']->hours-$sc['x']) }} h/día menos de uso</small></div>
<div class="c k" style="--gl:var(--or)"><span class="t">Reducción</span><b>{{ $n($sc['pct']) }} %</b><small>sobre el consumo inicial</small></div>
<div class="c k" style="--gl:var(--pk)"><span class="t">Costo inicial</span><b>{{ $n($fn['total']*$p['price']) }} Bs</b><small>precio supuesto</small></div>
<div class="c k" style="--gl:var(--cy)"><span class="t">Costo ajustado</span><b>{{ $n($sc['Ef']*$p['price']) }} Bs</b><small>ahorro {{ $n($sc['saving']*$p['price']) }} Bs/mes</small></div>
</div>@endif

<div class="sec"><h3>Gráficas</h3><span>Tiempo real</span></div>
<div class="g3">
<div class="c"><span class="b or">kWh/mes</span><h4>Consumo por equipo</h4><div class="s">Aporte mensual estimado</div><canvas id="c1"></canvas></div>
<div class="c"><span class="b gr">f(x)</span><h4>Función objetivo</h4><div class="s">Raíz = horas diarias que cumplen la meta</div><canvas id="c2"></canvas></div>
<div class="c"><h4>Convergencia</h4><div class="s">Error absoluto por iteración</div><canvas id="c3"></canvas></div>
</div>
<div class="g3" style="margin-top:14px">
<div class="c dbox">
<h4>Reducción lograda</h4><div class="s" style="color:#c4b5fd">Consumo ajustado vs ahorro</div>
<div class="donut"><canvas id="c4"></canvas><div><b>{{ $sc ? $n($sc['pct'],1) : '—' }}%</b><small>ahorro</small></div></div></div>
<div class="c" style="grid-column:span 2" id="fx"><h4>Función objetivo</h4><div class="s">{{ $fn['adj']->name }}</div>
<p style="margin:6px 0"><code>E(x) = {{ $n($fn['rest']) }} + {{ $n($fn['k']) }}·x</code></p>
<p style="margin:6px 0"><code>f(x) = {{ $n($fn['rest']) }} + {{ $n($fn['k']) }}·x − {{ $n($p['meta'],0) }} = 0</code></p>
<p style="margin:6px 0"><code>f′(x) = {{ $n($fn['k']) }}</code> <span style="color:var(--mu)">kWh/mes por cada hora diaria de uso</span></p></div>
</div>

<div class="sec" id="inv"><h3>Inventario de electrodomésticos</h3><span>Edita y guarda</span></div>
<div class="c"><div class="w"><table>
<tr><th>Equipo</th><th>Ajustar</th><th>Cant.</th><th>P (W)</th><th>h/día</th><th>Días/sem</th><th>kWh/día</th><th>kWh/mes</th><th>Aporte</th></tr>
@foreach($appliances as $a)@php $pc=$a->monthlyKwh($days)/$fn['total']*100; @endphp
<tr><td>{{ $a->name }}</td><td><input type="radio" name="adjustable" value="{{ $a->id }}" @checked($a->is_adjustable) style="width:auto"></td>
<td><input type="number" name="rows[{{ $a->id }}][quantity]" value="{{ $a->quantity }}"></td>
<td><input type="number" step="any" name="rows[{{ $a->id }}][power_w]" value="{{ $a->power_w+0 }}"></td>
<td><input type="number" step="any" name="rows[{{ $a->id }}][hours]" value="{{ $a->hours+0 }}"></td>
<td><input type="number" name="rows[{{ $a->id }}][days_per_week]" value="{{ $a->days_per_week }}"></td>
<td>{{ $n($a->dailyKwh()) }}</td><td>{{ $n($a->monthlyKwh($days)) }}</td><td><span class="pb" style="width:{{ $pc*2 }}px"></span>{{ $n($pc,1) }}%</td></tr>@endforeach
<tr style="font-weight:700"><td>TOTAL ESTIMADO</td><td colspan="5"></td><td>{{ $n($fn['total']/$days) }}</td><td>{{ $n($fn['total']) }}</td><td></td></tr>
</table></div><button class="save">Guardar y recalcular</button></div>
</form>

<div class="sec" id="met"><h3>Iteraciones</h3><span>Error y criterio de parada ε</span></div>
<div class="g3" style="grid-template-columns:repeat(auto-fit,minmax(420px,1fr))">
<div class="c"><h4>Método de Bisección</h4>
@if(!$bis['ok'])<p class="er">Sin cambio de signo: f(a)={{ $n($bis['fa']) }}, f(b)={{ $n($bis['fb']) }}. Ajusta el intervalo.</p>
@else<div class="s">f(a)={{ $n($bis['fa']) }} · f(b)={{ $n($bis['fb']) }} → f(a)·f(b) &lt; 0</div><div class="w"><table>
<tr><th>Iter</th><th>a</th><th>b</th><th>c</th><th>f(c)</th><th>Err. abs</th></tr>
@foreach($bis['rows'] as $w)<tr><td>{{ $w['i'] }}</td><td>{{ $n($w['a'],4) }}</td><td>{{ $n($w['b'],4) }}</td><td>{{ $n($w['c'],5) }}</td><td>{{ $n($w['fc'],5) }}</td><td>{{ $n($w['ea'],5) }}</td></tr>@endforeach</table></div>@endif</div>
<div class="c"><h4>Método de Newton-Raphson</h4>
@if(!$new['ok'])<p class="er">f′(x) = 0: no aplicable.</p>
@else<div class="s">x₀ = {{ $n($p['x0']) }} · xₖ₊₁ = xₖ − f(xₖ)/f′(xₖ)</div><div class="w"><table>
<tr><th>Iter</th><th>xₖ</th><th>f(xₖ)</th><th>f′</th><th>xₖ₊₁</th><th>Err. abs</th></tr>
@foreach($new['rows'] as $w)<tr><td>{{ $w['i'] }}</td><td>{{ $n($w['x'],5) }}</td><td>{{ $n($w['fx'],5) }}</td><td>{{ $n($w['dfx'],3) }}</td><td>{{ $n($w['xn'],5) }}</td><td>{{ $n($w['ea'],5) }}</td></tr>@endforeach</table></div>@endif</div>
</div>
<div class="sec" id="cmp"><h3>Comparación de 4 métodos</h3><span>Bisección · Falsa posición · Secante · Newton-Raphson</span></div>
<div class="g3" style="grid-template-columns:repeat(auto-fit,minmax(420px,1fr))">
<div class="c"><h4>Modo 1 · Meta en kWh (f lineal)</h4><div class="s">f(x) = E(x) − {{ $n($p['meta'],0) }}</div>@include('partials.compare',['set'=>$lin])</div>
<div class="c"><h4>Modo 2 · Meta en Bs (tarifa por bloques)</h4><div class="s">f(x) = Costo(E(x)) − {{ $n($p['cmeta'],0) }} · la pendiente cambia en cada bloque</div>@include('partials.compare',['set'=>$tar])</div>
</div>
<p class="note" style="color:var(--mu);font-size:.78rem">Orden p estimado = promedio de ln(eₖ₊₁/eₖ)/ln(eₖ/eₖ₋₁) con los errores reales; "—" indica pocos datos o error ≈ 0 (convergencia inmediata). Cota teórica de Bisección: n ≥ ⌈log₂((b−a)/ε)⌉ = <b>{{ $nteo ?? '—' }}</b> iteraciones (reales: {{ $lin['bis']['iters'] }}).</p>
@if($st)<div class="c" style="margin-top:10px"><b>Con tarifa por bloques:</b> usar el equipo ajustable <b>{{ $n($st['x'],3) }} h/día</b> ({{ $st['valid']?'admisible':'fuera de rango' }}) → E = {{ $n($st['E']) }} kWh/mes · costo {{ $n($st['c0']) }} → {{ $n($st['c1']) }} Bs/mes (ahorro {{ $n($st['c0']-$st['c1']) }} Bs).</div>@endif
<div class="g3" style="grid-template-columns:repeat(auto-fit,minmax(420px,1fr));margin-top:6px">
<div>
@include('partials.iter',['title'=>'Falsa posición · modo kWh','res'=>$lin['fp'],'cols'=>['a'=>'a','b'=>'b','c'=>'c','fc'=>'f(c)','ea'=>'Err. abs']])
@include('partials.iter',['title'=>'Secante · modo kWh','res'=>$lin['sec'],'cols'=>['x0'=>'xₖ₋₁','x1'=>'xₖ','f1'=>'f(xₖ)','x2'=>'xₖ₊₁','ea'=>'Err. abs']])
</div><div>
@include('partials.iter',['title'=>'Bisección · modo tarifa','res'=>$tar['bis'],'cols'=>['a'=>'a','b'=>'b','c'=>'c','fc'=>'f(c)','ea'=>'Err. abs']])
@include('partials.iter',['title'=>'Falsa posición · modo tarifa','res'=>$tar['fp'],'cols'=>['a'=>'a','b'=>'b','c'=>'c','fc'=>'f(c)','ea'=>'Err. abs']])
@include('partials.iter',['title'=>'Secante · modo tarifa','res'=>$tar['sec'],'cols'=>['x0'=>'xₖ₋₁','x1'=>'xₖ','f1'=>'f(xₖ)','x2'=>'xₖ₊₁','ea'=>'Err. abs']])
@include('partials.iter',['title'=>'Newton-Raphson · modo tarifa','res'=>$tar['newton'],'cols'=>['x'=>'xₖ','fx'=>'f(xₖ)','dfx'=>'f′(xₖ)','xn'=>'xₖ₊₁','ea'=>'Err. abs']])
</div></div>

<div class="sec" id="sens"><h3>Análisis de sensibilidad</h3><span>¿Cuántas horas puede usarse el equipo según la meta?</span></div>
<div class="g3">
<div class="c"><h4>Costo(x) por bloques</h4><div class="s">Costo mensual vs horas diarias · línea = meta</div><canvas id="c5"></canvas></div>
<div class="c"><h4>x vs meta en kWh</h4><div class="s">Meta {{ $n($p['meta'],0) }} ± 10 kWh/mes</div><canvas id="c6"></canvas></div>
<div class="c"><h4>x vs meta en Bs</h4><div class="s">Meta {{ $n($p['cmeta'],0) }} ± 10 Bs/mes (tarifa por bloques)</div><canvas id="c7"></canvas></div>
</div>

<div class="sec" id="curva"><h3>Curva de carga de 24 horas</h3><span>Franjas del apartado 5.1.1 · promedio diario</span></div>
<div class="g3" style="grid-template-columns:2fr 1fr">
<div class="c"><h4>Demanda por hora</h4><div class="s">Barras: kWh promedio por hora · Líneas: escenario ajustado y potencia instalada simultánea (máx. posible, kW)</div><canvas id="c8" style="max-height:280px"></canvas></div>
<div class="c"><h4>Hora pico</h4><b style="font-size:1.6rem;color:var(--or)">{{ sprintf('%02d:00',$curve0['peak_h']) }}</b><div class="s">{{ $n($curve0['peak'],3) }} kWh en esa hora · total {{ $n($curve0['total']) }} kWh/día</div>
<table><tr><th>Franja</th><th>Inicial</th>@if($slot1)<th>Ajustado</th>@endif</tr>
@foreach($slot0 as $l=>$v)<tr><td>{{ $l }}</td><td>{{ $n($v,3) }}</td>@if($slot1)<td>{{ $n($slot1[$l],3) }}</td>@endif</tr>@endforeach</table></div>
</div>
<p style="color:var(--mu);font-size:.78rem;margin-top:16px">El costo usa un precio unitario supuesto, no una tarifa oficial. La función es lineal en el intervalo estudiado, no una tarifa por bloques completa.</p>
</main>
<footer>© 2026 EnergíaHogar · Universidad Privada Franz Tamayo · Métodos Numéricos</footer>
</div>
<script>
const cols=['#8b5cf6','#c084fc','#6366f1','#ec4899','#22d3ee','#a78bfa'],tx='#8b8b99',gr='#1f1f29';
Chart.defaults.color=tx;Chart.defaults.borderColor=gr;Chart.defaults.animation={duration:1500,easing:'easeOutQuart'};
const sc={x:{grid:{color:gr}},y:{grid:{color:gr}}};
const names=@json($names),monthly=@json($monthly),fx=@json($fx),conv=@json($conv),root=@json($sc['x'] ?? null);
new Chart(c1,{type:'bar',data:{labels:names,datasets:[{data:monthly,backgroundColor:names.map((_,i)=>cols[i%6]),borderRadius:5}]},options:{plugins:{legend:{display:false}},scales:{x:{ticks:{display:false},grid:{display:false}},y:sc.y}}});
new Chart(c2,{type:'line',data:{labels:fx.map(p=>p.x),datasets:[{data:fx.map(p=>p.y),borderColor:'#e879f9',backgroundColor:'#e879f922',fill:true,pointRadius:0,tension:.2},{data:fx.map(p=>(root!==null&&Math.abs(p.x-root)<(fx[1].x-fx[0].x)/2)?0:null),borderColor:'#22d3ee',pointRadius:7,showLine:false}]},options:{plugins:{legend:{display:false}},scales:sc}});
new Chart(c3,{type:'line',data:{labels:conv.labels,datasets:[{label:'Bisección',data:conv.bis,borderColor:'#8b5cf6',tension:.3},{label:'Newton',data:conv.new,borderColor:'#22d3ee',tension:.3}]},options:{scales:sc}});
new Chart(c4,{type:'doughnut',data:{datasets:[{data:[{{ $sc ? round($sc['Ef'],2) : 0 }},{{ $sc ? round($sc['saving'],2) : 0 }}],backgroundColor:['#8b5cf6','#e879f9'],borderWidth:0}]},options:{cutout:'72%',plugins:{legend:{display:false}}}});
const D2=@json($charts);
const L=(l,d,c,o={})=>Object.assign({label:l,data:d,borderColor:c,pointRadius:0,tension:.15},o);
new Chart(c5,{type:'line',data:{labels:D2.cx.map(p=>p.x),datasets:[L('Costo (Bs)',D2.cx.map(p=>p.y),'#ec4899'),L('Meta',D2.cx.map(()=>D2.cmeta),'#e879f9',{borderDash:[5,5]})]},options:{scales:sc}});
new Chart(c6,{type:'line',data:{labels:D2.sk.map(p=>p.m),datasets:[L('x (h/día)',D2.sk.map(p=>p.x),'#10b981',{pointRadius:2})]},options:{plugins:{legend:{display:false}},scales:sc}});
new Chart(c7,{type:'line',data:{labels:D2.st.map(p=>p.m),datasets:[L('x (h/día)',D2.st.map(p=>p.x),'#3b82f6',{pointRadius:2,spanGaps:false})]},options:{plugins:{legend:{display:false}},scales:sc}});
const hrs=[...Array(24).keys()].map(h=>String(h).padStart(2,'0'));
new Chart(c8,{type:'bar',data:{labels:hrs,datasets:[{label:'Inicial (kWh/h)',data:D2.c0,backgroundColor:'#8b5cf6',borderRadius:3},...(D2.c1?[L('Ajustado',D2.c1,'#e879f9',{type:'line'})]:[]),L('Potencia instalada activa (kW)',D2.nom,'#22d3ee',{type:'line',borderDash:[4,4]})]},options:{scales:sc}});
</script><script>
(function(){const sk=document.querySelector('.sky');if(!sk)return;for(let i=0;i<48;i++){const s=document.createElement('i'),z=Math.random()*2+1;s.className='st';s.style.cssText=`left:${Math.random()*100}%;top:${Math.random()*100}%;width:${z}px;height:${z}px;animation-duration:${2+Math.random()*4}s;animation-delay:${Math.random()*4}s`;sk.appendChild(s)}})();
(function(){
const fmt=(v,d)=>v.toLocaleString('es-ES',{minimumFractionDigits:d,maximumFractionDigits:d});
function count(b){const t=b.textContent.trim(),m=t.match(/^([\d.,]+)\s*(.*)$/);if(!m)return;
 const raw=m[1],d=raw.includes(',')?raw.length-raw.indexOf(',')-1:0,end=parseFloat(raw.replace(/\./g,'').replace(',','.'));
 if(!isFinite(end))return;const suf=m[2]?' '+m[2]:'',t0=performance.now(),dur=1300;
 (function tick(now){const k=Math.min((now-t0)/dur,1),e=1-Math.pow(1-k,3);b.textContent=fmt(end*e,d)+suf;if(k<1)requestAnimationFrame(tick);else b.textContent=t})(t0)}
const els=[...document.querySelectorAll('.sec,.c,.k')].filter(e=>!e.closest('details'));
els.forEach(e=>{const sib=[...e.parentNode.children].indexOf(e);e.classList.add('rv');e.style.transitionDelay=Math.min(sib,6)*90+'ms'});
const io=new IntersectionObserver(es=>es.forEach(x=>{if(!x.isIntersecting)return;const e=x.target;e.classList.add('in');io.unobserve(e);
 if(e.matches('.k')){const b=e.querySelector('b');if(b)count(b)}
 setTimeout(()=>{e.classList.remove('rv','in');e.style.transitionDelay=''},1400)}),{threshold:.12});
els.forEach(e=>io.observe(e));
const links=[...document.querySelectorAll('nav.top .links a')],secs=links.map(a=>document.querySelector(a.getAttribute('href')));
addEventListener('scroll',()=>{let cur=-1;secs.forEach((s,i)=>{if(s&&s.getBoundingClientRect().top<innerHeight*.4)cur=i});links.forEach((a,i)=>a.classList.toggle('act',i===cur))},{passive:true});
})();
</script>
</body></html>
