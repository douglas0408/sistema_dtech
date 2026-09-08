@extends('default.layout')
@section('content')
<?php
	$tipo = isset($tipo) ? $tipo : 'qr';
	$base = isset($base) ? $base : ($tipo === 'qr' ? '/qrcode' : '/autoatendimento');
	$rotulo = $tipo === 'qr' ? 'QRCode' : 'Autoatendimento';
	$rotuloCard = $tipo === 'qr' ? 'Pedido QR' : 'Senha / Pedido';
?>
<style>
.pedidos-page .section-title{font-size:18px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#181C32;margin:0}
.pedido-card{border:1px solid #E4E6EF;border-radius:12px;background:#fff;transition:all .2s;height:100%;display:flex;flex-direction:column;box-shadow:0 4px 14px rgba(24,28,50,.05)}
.pedido-card:hover{border-color:#3699FF;box-shadow:0 6px 16px rgba(54,153,255,.12);transform:translateY(-2px)}
.pedido-card.ativo{border-left:4px solid #1BC5BD;background:#F0FDFB}
.pedido-card.fechado{opacity:.72;border-left:4px solid #F64E60}
.pedido-card .card-header-custom{padding:14px 16px;border-bottom:1px solid #EBEDF3;font-weight:700;font-size:14px;text-transform:uppercase;letter-spacing:.4px;color:#181C32}
.pedido-card .card-body-custom{padding:14px 16px;flex:1}
.pedido-card .card-body-custom h5{font-size:13px;color:#7E8299;margin-bottom:6px}
.pedido-card .card-footer-custom{padding:12px 16px;border-top:1px solid #EBEDF3;display:flex;gap:8px;flex-wrap:wrap}
.pedido-card .card-footer-custom .btn{flex:1;min-width:110px}
.empty-state{text-align:center;padding:48px 20px;border:1px dashed #E4E6EF;border-radius:12px;background:#F8FAFC}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container pedidos-page">
	<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
		<div>
			<h3 class="section-title">{{ $rotulo }} / Pedidos</h3>
			<small class="text-muted">{{ count($pedidos) }} registro(s)</small>
		</div>
		<div class="d-flex flex-wrap mt-2 mt-md-0" style="gap:8px;">
			@if(!empty($verTodos))
			<a href="{{ $base }}/pedidos" class="btn btn-light-primary btn-sm">Somente abertos</a>
			@else
			<a href="{{ $base }}/pedidos?todos=1" class="btn btn-light-danger btn-sm">Ver encerrados</a>
			@endif
			<a href="{{ $base }}/controle" class="btn btn-info btn-sm">Controle</a>
			<a href="{{ $base }}/relatorio" class="btn btn-secondary btn-sm">Relatório</a>
		</div>
	</div>

	@if(count($pedidos) > 0)
	<div class="row">
		@foreach($pedidos as $p)
		<?php
			$fechado = !empty($p->desativado);
			$total = 0;
			$qtd = 0;
			$pend = 0;
			try { $total = method_exists($p,'somaItems') ? $p->somaItems() : 0; } catch(\Throwable $e) {}
			try { $qtd = $p->itens ? count($p->itens) : 0; } catch(\Throwable $e) {}
			try { $pend = method_exists($p,'itensPendentes') ? $p->itensPendentes() : 0; } catch(\Throwable $e) {}
			$mesaNome = '';
			try { if($p->mesa) $mesaNome = $p->mesa->nome; } catch(\Throwable $e) {}
		?>
		<div class="col-sm-6 col-md-4 col-xl-3 mb-4">
			<div class="pedido-card @if($p->status) ativo @endif @if($fechado) fechado @endif">
				<div class="card-header-custom">
					{{ $rotuloCard }}:
					<span class="text-primary">{{ $p->comanda ?: ('#'.$p->id) }}</span>
				</div>
				<div class="card-body-custom">
					<h5>Total: <strong class="text-info">R$ {{ number_format((float)$total, 2, ',', '.') }}</strong></h5>
					<h5>Abertura: <strong>{{ optional($p->created_at)->format('d/m/Y H:i') }}</strong></h5>
					<h5>Itens: <strong>{{ $qtd }}</strong> · Pendentes: <strong>{{ $pend }}</strong></h5>
					@if($tipo === 'qr')
					<h5>Mesa: <strong class="text-info">{{ $mesaNome ?: '—' }}</strong></h5>
					@else
					<h5>Cliente: <strong>{{ $p->nome ?: '—' }}</strong></h5>
					@endif
					@if($fechado)
					<span class="badge badge-danger">ENCERRADO</span>
					@else
					<span class="badge badge-success">ABERTO</span>
					@endif
				</div>
				<div class="card-footer-custom">
					@if(!$fechado)
					<a href="#!" class="btn btn-danger btn-sm"
						onclick='swal({title:"Atenção!",text:"Deseja desativar este pedido? Os dados não poderão ser retomados!",type:"warning",showCancelButton:true,confirmButtonText:"Sim, desativar!",cancelButtonText:"Cancelar"}).then(function(r){if(r.value||r===true){location.href="{{ $base }}/desativar/{{ $p->id }}"}})'>
						<i class="la la-times"></i> Desativar
					</a>
					@endif
					<a href="{{ $base }}/ver/{{ $p->id }}" class="btn btn-info btn-sm"><i class="la la-list"></i> Ver / editar</a>
				</div>
			</div>
		</div>
		@endforeach
	</div>
	@else
	<div class="empty-state">
		<h4 class="mb-2">Nenhum pedido neste módulo</h4>
		<p class="text-muted mb-0">Pedidos de {{ $rotulo }} aparecem aqui, separados das comandas.</p>
	</div>
	@endif
</div>
</div>
@endsection
