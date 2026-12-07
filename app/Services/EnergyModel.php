<?php
namespace App\Services;

use Illuminate\Support\Collection;

/**
 * Modelo numérico: E(x) = resto + k·x ; f(x) = E(x) − meta = 0
 * Incluye 4 métodos de raíces, tarifa por bloques, orden de convergencia y curva de carga.
 */
class EnergyModel
{
    public function build(Collection $appliances, int $adjustableId, float $meta, int $days): array
    {
        $total = $appliances->sum(fn ($a) => $a->monthlyKwh($days));
        $adj   = $appliances->firstWhere('id', $adjustableId);
        $k     = $adj->quantity * $adj->power_w / 1000 * $days * $adj->days_per_week / 7;
        $rest  = $total - $k * $adj->hours;
        return [
            'total' => $total, 'adj' => $adj, 'k' => $k, 'rest' => $rest, 'meta' => $meta,
            'f'  => fn (float $x) => $rest + $k * $x - $meta,
            'df' => fn (float $x) => $k,
            'E'  => fn (float $x) => $rest + $k * $x,
        ];
    }

    /* ---------- Métodos de búsqueda de raíces ---------- */

    public function bisection(callable $f, float $a, float $b, float $tol, int $max): array
    {
        $fa = $f($a); $fb = $f($b);
        if ($fa * $fb > 0) {
            return ['ok' => false, 'fa' => $fa, 'fb' => $fb, 'rows' => [], 'root' => null];
        }
        $rows = []; $prev = null; $c = null;
        for ($i = 1; $i <= $max; $i++) {
            $c  = ($a + $b) / 2;
            $fc = $f($c);
            $ea = $prev === null ? null : abs($c - $prev);
            $er = ($ea === null || $c == 0) ? null : $ea / abs($c) * 100;
            $rows[] = compact('i', 'a', 'b', 'c', 'fc', 'ea', 'er');
            if ($fc == 0 || ($ea !== null && $ea < $tol)) break;
            if ($f($a) * $fc < 0) $b = $c; else $a = $c;
            $prev = $c;
        }
        return ['ok' => true, 'fa' => $fa, 'fb' => $fb, 'rows' => $rows, 'root' => $c];
    }

    public function falsePosition(callable $f, float $a, float $b, float $tol, int $max): array
    {
        if ($f($a) * $f($b) > 0) return ['ok' => false, 'rows' => [], 'root' => null];
        $rows = []; $prev = null; $c = null;
        for ($i = 1; $i <= $max; $i++) {
            $fa = $f($a); $fb = $f($b);
            if ($fb == $fa) break;
            $c  = $b - $fb * ($b - $a) / ($fb - $fa);
            $fc = $f($c);
            $ea = $prev === null ? null : abs($c - $prev);
            $er = ($ea === null || $c == 0) ? null : $ea / abs($c) * 100;
            $rows[] = compact('i', 'a', 'b', 'c', 'fc', 'ea', 'er');
            if ($fc == 0 || ($ea !== null && $ea < $tol)) break;
            if ($fa * $fc < 0) $b = $c; else $a = $c;
            $prev = $c;
        }
        return ['ok' => count($rows) > 0, 'rows' => $rows, 'root' => $c];
    }

    public function newton(callable $f, callable $df, float $x, float $tol, int $max): array
    {
        $rows = [];
        for ($i = 1; $i <= $max; $i++) {
            $d = $df($x);
            if ($d == 0) return ['ok' => false, 'rows' => $rows, 'root' => null];
            $fx = $f($x);
            $xn = $x - $fx / $d;
            $ea = abs($xn - $x);
            $er = $xn == 0 ? null : $ea / abs($xn) * 100;
            $rows[] = ['i' => $i, 'x' => $x, 'fx' => $fx, 'dfx' => $d, 'xn' => $xn, 'ea' => $ea, 'er' => $er];
            $x = $xn;
            if ($ea < $tol) break;
        }
        return ['ok' => true, 'rows' => $rows, 'root' => $x];
    }

    public function secant(callable $f, float $x0, float $x1, float $tol, int $max): array
    {
        $rows = [];
        for ($i = 1; $i <= $max; $i++) {
            $f0 = $f($x0); $f1 = $f($x1);
            if ($f1 == $f0) break;
            $x2 = $x1 - $f1 * ($x1 - $x0) / ($f1 - $f0);
            $ea = abs($x2 - $x1);
            $er = $x2 == 0 ? null : $ea / abs($x2) * 100;
            $rows[] = ['i' => $i, 'x0' => $x0, 'x1' => $x1, 'f0' => $f0, 'f1' => $f1, 'x2' => $x2, 'ea' => $ea, 'er' => $er];
            $x0 = $x1; $x1 = $x2;
            if ($ea < $tol) break;
        }
        return ['ok' => count($rows) > 0, 'rows' => $rows, 'root' => count($rows) ? $x1 : null];
    }

    /** Orden de convergencia estimado: p ≈ ln(e_{k+1}/e_k) / ln(e_k/e_{k-1}) */
    public function order(array $rows): ?float
    {
        $e = array_values(array_filter(array_column($rows, 'ea'), fn ($v) => $v !== null && $v > 1e-12));
        $ps = [];
        for ($k = 2; $k < count($e); $k++) {
            $d = log($e[$k - 1] / $e[$k - 2]);
            if (abs($d) > 1e-9) $ps[] = log($e[$k] / $e[$k - 1]) / $d;
        }
        return $ps ? array_sum($ps) / count($ps) : null;
    }

    /** Ejecuta los 4 métodos sobre la misma función. */
    public function runAll(callable $f, callable $df, array $p): array
    {
        $t = $p['tol']; $m = (int) $p['max'];
        $out = [
            'bis'    => $this->bisection($f, $p['a'], $p['b'], $t, $m),
            'fp'     => $this->falsePosition($f, $p['a'], $p['b'], $t, $m),
            'sec'    => $this->secant($f, $p['a'], $p['b'], $t, $m),
            'newton' => $this->newton($f, $df, $p['x0'], $t, $m),
        ];
        foreach ($out as $k => $r) {
            $out[$k]['iters'] = count($r['rows']);
            $out[$k]['res']   = $r['root'] !== null ? abs($f($r['root'])) : null;
            $out[$k]['order'] = $this->order($r['rows']);
        }
        return $out;
    }

    /* ---------- Tarifa por bloques (supuestos editables) ---------- */

    /** Costo acumulado por tramos: blocks = [['limit'=>100,'price'=>0.8], ..., ['limit'=>null,'price'=>1.1]] */
    public function tariffCost(float $e, array $blocks): float
    {
        $cost = 0.0; $prev = 0.0;
        foreach ($blocks as $b) {
            $up = $b['limit'] ?? INF;
            if ($e > $prev) $cost += (min($e, $up) - $prev) * $b['price'];
            $prev = $up;
            if ($e <= $up) break;
        }
        return $cost;
    }

    public function tariffSlope(float $e, array $blocks): float
    {
        foreach ($blocks as $b) {
            if ($b['limit'] === null || $e < $b['limit']) return $b['price'];
        }
        return end($blocks)['price'];
    }

    /* ---------- Curva de carga de 24 h ---------- */

    private function slotHours(string $s): array
    {
        return match ($s) {
            'm'  => [6, 7, 8],
            'md' => [12, 13],
            't'  => [15, 16, 17, 18],
            'n'  => [19, 20, 21, 22],
            default => range(0, 23),
        };
    }

    /** Reparto por franjas según el apartado 5.1.1 (peso = proporción del uso diario). */
    private function schedule(string $name): array
    {
        $n = mb_strtolower($name);
        $map = [
            'refriger' => ['all' => 1], 'router' => ['all' => 1],
            'ilumin' => ['m' => 1, 'n' => 4], 'hervidor' => ['m' => 1],
            'arrocera' => ['m' => 1, 'md' => 2], 'microondas' => ['md' => 1],
            'computador' => ['t' => 1], 'lavadora' => ['t' => 1],
            'licuadora' => ['t' => 1], 'aspiradora' => ['t' => 1],
            'televisor' => ['n' => 1], 'ventilador' => ['n' => 1],
            'plancha' => ['n' => 1], 'secador' => ['n' => 1],
            'cargador' => ['m' => 1, 'n' => 1],
        ];
        foreach ($map as $key => $s) if (str_contains($n, $key)) return $s;
        return ['n' => 1];
    }

    /** kWh promedio por hora del día y potencia instalada simultánea (kW) de los equipos activos. */
    public function loadCurve(Collection $appliances, ?int $adjId = null, ?float $adjHours = null): array
    {
        $kwh = array_fill(0, 24, 0.0); $nom = array_fill(0, 24, 0.0);
        foreach ($appliances as $a) {
            $h = ($adjId !== null && $a->id == $adjId) ? $adjHours : $a->hours;
            $daily = $a->quantity * $a->power_w * $h * $a->days_per_week / 1000 / 7;
            if ($daily <= 0) continue;
            $sched = $this->schedule($a->name); $tw = array_sum($sched);
            foreach ($sched as $s => $w) {
                $hrs = $this->slotHours($s);
                foreach ($hrs as $hr) {
                    $kwh[$hr] += $daily * $w / $tw / count($hrs);
                    $nom[$hr] += $a->quantity * $a->power_w / 1000;
                }
            }
        }
        $peak = max($kwh);
        return ['kwh' => array_map(fn ($v) => round($v, 4), $kwh), 'nom' => array_map(fn ($v) => round($v, 3), $nom),
                'peak' => $peak, 'peak_h' => array_search($peak, $kwh), 'total' => array_sum($kwh)];
    }

    public function slotTotals(array $kwh): array
    {
        $sl = ['Mañana (06–09)' => 'm', 'Mediodía (12–14)' => 'md', 'Tarde (15–19)' => 't', 'Noche (19–23)' => 'n'];
        $out = []; $used = 0.0;
        foreach ($sl as $label => $s) {
            $v = array_sum(array_map(fn ($h) => $kwh[$h], $this->slotHours($s)));
            $out[$label] = $v; $used += $v;
        }
        $out['Otras horas'] = array_sum($kwh) - $used;
        return $out;
    }
}
