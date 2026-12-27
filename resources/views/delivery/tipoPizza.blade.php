@extends('delivery.default')
@section('content')
<link rel="stylesheet" href="/css/delivery-pizza.css">

@php
if (!function_exists('waPizzaSvg')) {
	function waPizzaSvg($fatias, $preenchidas = 0, $labels = [], $arco = '') {
		$n = max(1, (int)$fatias);
		$filled = max(0, min($n, (int)$preenchidas));
		$colors = ['#E85D04','#D00000','#FAA307','#43AA8B','#277DA1','#9B2226'];
		$empty = '#F4D35E';
		$cx = 100; $cy = 100; $r = 86;
		$paths = '';
		for ($i = 0; $i < $n; $i++) {
			$a0 = deg2rad(-90 + (360 / $n) * $i);
			$a1 = deg2rad(-90 + (360 / $n) * ($i + 1));
			$x0 = $cx + $r * cos($a0); $y0 = $cy + $r * sin($a0);
			$x1 = $cx + $r * cos($a1); $y1 = $cy + $r * sin($a1);
			$large = ((360 / $n) > 180) ? 1 : 0;
			$fill = ($i < $filled) ? $colors[$i % count($colors)] : $empty;
			$paths .= '<path d="M'.$cx.' '.$cy.' L'.round($x0,1).' '.round($y0,1).' A'.$r.' '.$r.' 0 '.$large.' 1 '.round($x1,1).' '.round($y1,1).' Z" fill="'.$fill.'" stroke="#C45C26" stroke-width="1.2"/>';
		}
		$uid = 'pzarc'.substr(md5($arco.$n.$filled.microtime(true).mt_rand()), 0, 6);
		$html = '<svg class="pz-svg" viewBox="0 0 200 200" aria-hidden="true">';
		$html .= '<circle cx="100" cy="100" r="96" fill="#C45C26"/>';
		$html .= $paths;
		$html .= '<circle cx="100" cy="100" r="10" fill="#C45C26"/>';
		if ($arco) {
			$html .= '<defs><path id="'.$uid.'" d="M 30,70 A 76,76 0 0 1 170,70" fill="none"/></defs>';
			$html .= '<text class="pz-arc-txt" fill="#FFFFFF" font-size="13" font-weight="800" letter-spacing="1.6">';
			$html .= '<textPath href="#'.$uid.'" startOffset="50%" text-anchor="middle">'.htmlspecialchars($arco).'</textPath>';
			$html .= '</text>';
		}
		$html .= '</svg>';
		return $html;
	}
	function waPizzaNomeSabor($n){
		$n = trim((string)$n);
		$n = preg_replace('/^pizza\s+de\s+/i','',$n);
		$n = preg_replace('/^pizza\s+/i','',$n);
		return $n;
	}
}
@endphp

<div class="pz-wrap">
	<div class="pz-title">Escolha o tipo da pizza</div>
	<div class="pz-sub">Toque no tipo para escolher os sabores</div>
	@if(session()->has('message_erro'))
	<div class="p-3 mb-2 bg-danger text-white">{{ session()->get('message_erro') }}</div>
	@endif
	<form action="/pizza/escolherSabores" method="get" id="form-tipo-pizza">
		<input type="hidden" name="categoria" value="{{$categoria->id}}">
		<input type="hidden" name="produto" value="{{{isset($produto) ? $produto->id : 0 }}}">
		<div class="pz-grid">
			@foreach($tamanhos as $t)
				@for($aux = 1; $aux <= $t->maximo_sabores; $aux++)
				<label class="pz-opt" onclick="document.getElementById('tipo_{{$t->id}}_{{$aux}}').checked = true; document.getElementById('form-tipo-pizza').submit();">
					<input type="radio" name="tipo" id="tipo_{{$t->id}}_{{$aux}}" value="{{$t->nome}}-{{$aux}}" required>
					{!! waPizzaSvg($aux, 0) !!}
					<h4>{{ $t->nome() }}</h4>
					<p>{{ $t->pedacos }} pedaços · {{ $aux }} {{ $aux==1 ? 'sabor' : 'sabores' }}</p>
				</label>
				@endfor
			@endforeach
		</div>
	</form>
</div>
@endsection
