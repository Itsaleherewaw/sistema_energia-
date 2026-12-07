@php
$nf = fn($v,$d=4) => $v === null ? '—' : number_format($v,$d,',','.');
$names = ['bis'=>'Bisección','fp'=>'Falsa posición','sec'=>'Secante','newton'=>'Newton-Raphson'];
@endphp
<div class="w"><table>
<tr><th>Método</th><th>Raíz x (h/día)</th><th>Iter.</th><th>|f(x)|</th><th>Orden p</th></tr>
@foreach($names as $k=>$label)@php $r=$set[$k]; @endphp
<tr><td>{{ $label }}</td>
@if($r['root']===null)<td colspan="4" class="er">no aplicable con estos datos</td>
@else<td>{{ $nf($r['root'],4) }}</td><td>{{ $r['iters'] }}</td><td>{{ $nf($r['res'],8) }}</td><td>{{ $nf($r['order'],2) }}</td>@endif</tr>
@endforeach</table></div>
