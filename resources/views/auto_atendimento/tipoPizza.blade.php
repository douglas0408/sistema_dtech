@extends('auto_atendimento.default')
@section('content')
<div class="aa-main">
	<a href="/atendimento" class="aa-btn aa-btn-ghost" style="margin-bottom:14px"><i class="fa fa-arrow-left"></i> Voltar</a>
	<h2 style="font-weight:800;margin:0 0 16px">Escolha o tamanho</h2>
	<div class="aa-grid aa-grid-2">
		@foreach($tamanhos as $t)
			<a class="aa-cat" href="/atendimento/escolherSabores?tamanho={{ $t->id }}">
				<span style="font-size:1.2rem">{{ method_exists($t,'nome') ? $t->nome() : ($t->nome ?? 'Tamanho') }}</span>
			</a>
		@endforeach
	</div>
</div>
@endsection
