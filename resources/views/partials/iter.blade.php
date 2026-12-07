@php $nf = fn($v,$d=5) => $v === null ? '—' : number_format($v,$d,',','.'); @endphp
<details class="c" style="margin-top:10px"><summary style="cursor:pointer"><b>{{ $title }}</b> · {{ count($res['rows']) }} iteraciones</summary>
@if(empty($res['rows']))<p class="er">No aplicable con los datos actuales.</p>
@else<div class="w"><table><tr><th>Iter</th>@foreach($cols as $k=>$l)<th>{{ $l }}</th>@endforeach</tr>
@foreach($res['rows'] as $w)<tr><td>{{ $w['i'] }}</td>@foreach($cols as $k=>$l)<td>{{ $nf($w[$k] ?? null) }}</td>@endforeach</tr>@endforeach</table></div>@endif
</details>
