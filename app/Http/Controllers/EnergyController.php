<?php
namespace App\Http\Controllers;

use App\Models\Appliance;
use App\Services\EnergyModel;
use Illuminate\Http\Request;

class EnergyController extends Controller
{
    private const KEYS = ['days','meta','price','tol','a','b','x0','max','l1','t1','l2','t2','t3','cmeta'];

    public function index(Request $r, EnergyModel $m)
    {
        $valid = $r->validate([
            'days' => 'nullable|integer|min:28|max:31', 'meta' => 'nullable|numeric|min:0',
            'price'=> 'nullable|numeric|min:0',         'tol'  => 'nullable|numeric|gt:0',
            'a' => 'nullable|numeric', 'b' => 'nullable|numeric', 'x0' => 'nullable|numeric',
            'max' => 'nullable|integer|min:1|max:200',
            'l1' => 'nullable|numeric|min:0', 't1' => 'nullable|numeric|min:0',
            'l2' => 'nullable|numeric|min:0', 't2' => 'nullable|numeric|min:0',
            't3' => 'nullable|numeric|min:0', 'cmeta' => 'nullable|numeric|min:0',
        ]);
        $p = array_filter($valid, fn ($v) => $v !== null)
           + ['days'=>30,'meta'=>115,'price'=>0.90,'tol'=>0.001,'a'=>0,'b'=>4,'x0'=>2,'max'=>50,
              'l1'=>100,'t1'=>0.80,'l2'=>200,'t2'=>0.90,'t3'=>1.10,'cmeta'=>95];
        $p = array_map('floatval', $p);
        $days = (int) $p['days'];

        $appliances = Appliance::orderBy('id')->get();
        $adjId = optional($appliances->firstWhere('is_adjustable', true))->id ?? $appliances->first()->id;
        $fn  = $m->build($appliances, $adjId, $p['meta'], $days);

        // Modo 1: meta en kWh (función lineal)
        $lin = $m->runAll($fn['f'], $fn['df'], $p);
        $bis = $lin['bis']; $new = $lin['newton'];
        $x   = $new['root'] ?? $bis['root'];
        $sc  = null;
        if ($x !== null) {
            $Ef = ($fn['E'])($x);
            $sc = ['x'=>$x,'Ef'=>$Ef,'saving'=>$fn['total']-$Ef,'pct'=>($fn['total']-$Ef)/$fn['total']*100,'valid'=>$x>=0 && $x<=24];
        }

        // Modo 2: meta en Bs con tarifa por bloques (f no lineal)
        $blocks = [['limit'=>$p['l1'],'price'=>$p['t1']],['limit'=>$p['l2'],'price'=>$p['t2']],['limit'=>null,'price'=>$p['t3']]];
        $E   = $fn['E'];
        $C   = fn (float $x) => $m->tariffCost($E($x), $blocks);
        $ft  = fn (float $x) => $C($x) - $p['cmeta'];
        $dft = fn (float $x) => $m->tariffSlope($E($x), $blocks) * $fn['k'];
        $tar = $m->runAll($ft, $dft, $p);
        $xt  = $tar['newton']['root'] ?? $tar['bis']['root'];
        $st  = $xt === null ? null : ['x'=>$xt,'E'=>$E($xt),'c0'=>$m->tariffCost($fn['total'],$blocks),'c1'=>$C($xt),'valid'=>$xt>=0&&$xt<=24];

        $nteo = $p['b'] > $p['a'] ? (int) ceil(log(($p['b'] - $p['a']) / $p['tol'], 2)) : null;

        // Sensibilidad (±10 respecto a la meta)
        $sk = []; $stt = [];
        foreach (range(-10, 10) as $d) {
            $mk = $p['meta'] + $d;
            $sk[] = ['m' => $mk, 'x' => $fn['k'] > 0 ? round(($mk - $fn['rest']) / $fn['k'], 3) : null];
            $cm = $p['cmeta'] + $d;
            $rb = $m->bisection(fn (float $x) => $C($x) - $cm, 0, 24, 1e-6, 100);
            $stt[] = ['m' => round($cm, 2), 'x' => $rb['ok'] ? round($rb['root'], 3) : null];
        }
        $xmax = max($p['b'], $fn['adj']->hours, $x ?? 0, 1) * 1.4;
        $cx = collect(range(0, 24))->map(fn ($i) => ['x' => round($i / 24 * $xmax, 3), 'y' => round($C($i / 24 * $xmax), 3)]);

        // Curva de carga 24 h
        $curve0 = $m->loadCurve($appliances);
        $curve1 = $sc ? $m->loadCurve($appliances, $adjId, $sc['x']) : null;
        $slot0  = $m->slotTotals($curve0['kwh']);
        $slot1  = $curve1 ? $m->slotTotals($curve1['kwh']) : null;

        $charts = ['cx'=>$cx,'cmeta'=>$p['cmeta'],'sk'=>$sk,'st'=>$stt,'meta'=>$p['meta'],
                   'c0'=>$curve0['kwh'],'c1'=>$curve1['kwh'] ?? null,'nom'=>$curve0['nom']];

        return view('energy', compact('appliances','fn','bis','new','sc','p','lin','tar','st','nteo','charts','curve0','curve1','slot0','slot1'));
    }

    public function update(Request $r)
    {
        $data = $r->validate([
            'rows' => 'required|array',
            'rows.*.quantity' => 'required|integer|min:0',
            'rows.*.power_w'  => 'required|numeric|min:0',
            'rows.*.hours'    => 'required|numeric|min:0|max:24',
            'rows.*.days_per_week' => 'required|integer|min:0|max:7',
            'adjustable' => 'required|exists:appliances,id',
        ]);
        foreach ($data['rows'] as $id => $row) {
            Appliance::whereKey($id)->update($row + ['is_adjustable' => $id == $data['adjustable']]);
        }
        return redirect()->route('energy', $r->only(self::KEYS));
    }
}
