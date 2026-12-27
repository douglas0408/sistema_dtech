@extends('default.layout')
@section('content')

@php
	$qNovos = count($pedidosNovo ?? []);
	$qAprov = count($pedidosAprovado ?? []);
	$qRecus = count($pedidosRecusado ?? []);
	$qRepro = count($pedidosReprovaco ?? []);
	$qFinal = count($pedidosFinalizado ?? []);
	$qFatur = count($pedidosFaturado ?? []);
	$qTotal = $qNovos + $qAprov + $qRecus + $qRepro + $qFinal + $qFatur;
@endphp

<style>
.dl-wrap{padding:4px 6px 24px;}
.dl-hero{
	background:linear-gradient(135deg,#1B1D29 0%,#2A2E45 55%,#3699FF 160%);
	border-radius:16px;color:#fff;padding:20px 24px;margin-bottom:16px;
	display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;
}
.dl-hero h3{margin:0;font-weight:800;font-size:22px;}
.dl-hero p{margin:4px 0 0;opacity:.85;font-size:13px;}
.dl-hero .actions{display:flex;gap:8px;flex-wrap:wrap;}
.dl-hero .btn{border-radius:10px;font-weight:700;}
.dl-filter{
	background:#fff;border:1px solid #E4E8F0;border-radius:14px;padding:14px 16px;margin-bottom:16px;
	box-shadow:0 2px 10px rgba(0,0,0,.03);
}
.dl-stats{display:grid;grid-template-columns:repeat(7,1fr);gap:10px;margin-bottom:16px;}
@media(max-width:1200px){.dl-stats{grid-template-columns:repeat(3,1fr);}}
@media(max-width:768px){.dl-stats{grid-template-columns:repeat(2,1fr);}}
.dl-stat{
	background:#fff;border:1px solid #E4E8F0;border-radius:14px;padding:14px 16px;
	box-shadow:0 2px 10px rgba(0,0,0,.03);cursor:pointer;transition:.15s;
	text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center;
}
.dl-stat:hover{transform:translateY(-2px);box-shadow:0 6px 16px rgba(0,0,0,.08);}
.dl-stat .label{font-size:11px;font-weight:700;color:#7E8299;text-transform:uppercase;letter-spacing:.4px;text-align:center;width:100%;}
.dl-stat .value{font-size:20px;font-weight:800;color:#1B1D29;margin-top:4px;text-align:center;width:100%;}
.dl-stat .money{font-size:12px;font-weight:600;color:#3F4254;margin-top:2px;text-align:center;}
.dl-stat .count{display:inline-block;margin-top:6px;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:800;text-align:center;}
.dl-stat.novos .count{background:#E1F0FF;color:#3699FF;}
.dl-stat.aprovados .count{background:#C9F7F5;color:#1BC5BD;}
.dl-stat.recusados .count{background:#FFF4DE;color:#FFA800;}
.dl-stat.reprovados .count{background:#FFE2E5;color:#F64E60;}
.dl-stat.finalizados .count{background:#EEE5FF;color:#8950FC;}
.dl-stat.faturados .count{background:#E8FFF3;color:#0BB783;}
.dl-stat.carrinho .count{background:#E4E6EF;color:#3F4254;}
.dl-stat.active{border-color:#3699FF;box-shadow:0 0 0 3px rgba(54,153,255,.15);}


.dl-panel{display:none;}
.dl-panel.active{display:block;}

.dl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:12px;}
.dl-card{
	background:#fff;border:1px solid #E4E8F0;border-radius:14px;padding:14px 16px;
	box-shadow:0 2px 10px rgba(0,0,0,.03);transition:.15s;text-decoration:none!important;color:inherit;
	display:block;height:100%;
}
.dl-card:hover{border-color:#3699FF;box-shadow:0 8px 20px rgba(54,153,255,.12);transform:translateY(-2px);}
.dl-card .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;}
.dl-card .id{font-weight:800;font-size:15px;color:#1B1D29;}
.dl-card .hora{font-size:12px;font-weight:700;color:#7E8299;background:#F3F6F9;padding:3px 8px;border-radius:8px;}
.dl-card .cliente{font-size:14px;font-weight:700;color:#3F4254;margin-bottom:6px;}
.dl-card .valor{font-size:18px;font-weight:800;color:#1BC5BD;}
.dl-card .meta{font-size:12px;color:#7E8299;margin-top:6px;}
.dl-empty{
	background:#fff;border:1px dashed #D1D5DB;border-radius:14px;padding:28px;text-align:center;color:#7E8299;
}
.dl-empty i{font-size:32px;display:block;margin-bottom:8px;opacity:.5;}
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container @if(getenv('ANIMACAO')) animate__animated @endif animate__fadeIn">
		<div class="dl-wrap">

			<div class="dl-hero">
				<div>
					<h3><i class="la la-motorcycle"></i> Pedidos Delivery</h3>
					<p>{{ $tipo ?? 'Acompanhe e organize os pedidos do dia' }} · Total: <strong>{{ $qTotal }}</strong></p>
				</div>
				<div class="actions">
					<a target="_blank" href="{{ $rota }}" class="btn btn-light-info">
						<i class="la la-map"></i> Ver no Mapa
					</a>
					<a href="/pedidosDelivery/frente" class="btn btn-success">
						<i class="la la-plus"></i> Novo pedido
					</a>
				</div>
			</div>

			<div class="dl-filter">
				<form method="get" action="/pedidosDelivery/filtro" id="form-filtro-pedidos">
					<div class="row align-items-end">
						<div class="form-group col-lg-2 col-md-4 col-sm-6 mb-md-0 mb-3">
							<label class="font-weight-bold">Data inicial</label>
							<div class="input-group date">
								<input type="text" name="data_inicial" class="form-control date-filtro-delivery" value="{{ isset($dataInicial) ? $dataInicial : '' }}" id="data_inicial_filtro" placeholder="dd/mm/aaaa" autocomplete="off">
								<div class="input-group-append">
									<span class="input-group-text"><i class="la la-calendar"></i></span>
								</div>
							</div>
						</div>
						<div class="form-group col-lg-2 col-md-4 col-sm-6 mb-md-0 mb-3">
							<label class="font-weight-bold">Data final</label>
							<div class="input-group date">
								<input type="text" name="data_final" class="form-control date-filtro-delivery" value="{{ isset($dataFinal) ? $dataFinal : '' }}" id="data_final_filtro" placeholder="dd/mm/aaaa" autocomplete="off">
								<div class="input-group-append">
									<span class="input-group-text"><i class="la la-calendar"></i></span>
								</div>
							</div>
						</div>
						<div class="col-lg-2 col-md-4 col-sm-6 mb-md-0 mb-3">
							<button type="submit" id="btn-filtrar-pedidos" class="btn btn-primary btn-block font-weight-bold">
								<i class="la la-filter"></i> Filtrar
							</button>
						</div>
						<div class="form-group col-lg-3 col-md-4 col-sm-6 mb-md-0 mb-3">
							<label class="font-weight-bold">BUSCAR PEDIDO</label>
							<input type="number" name="pedido_id" class="form-control" min="1" placeholder="Nº do pedido" value="{{ $pedidoId ?? '' }}">
						</div>
						<div class="col-lg-2 col-md-4 col-sm-6 mb-md-0 mb-3">
							<button type="submit" id="btn-buscar-pedido" class="btn btn-info btn-block font-weight-bold">
								<i class="la la-search"></i> Buscar pedido
							</button>
						</div>
					</div>
				</form>
			</div>

			@if(!empty($pedidoNaoEncontrado))
			<div class="dl-empty" style="margin-bottom:12px;"><i class="la la-search"></i>Pedido #{{ $pedidoId }} não encontrado.</div>
			@endif

			<div class="dl-stats">
				<div class="dl-stat novos" data-tab="novos" onclick="dlShowTab('novos')">
					<div class="label">Novos</div>
					<div class="value">R$ {{ number_format($somaNovos ?? 0, 2, ',', '.') }}</div>
					<span class="count">{{ $qNovos }} pedidos</span>
				</div>
				<div class="dl-stat aprovados" data-tab="aprovados" onclick="dlShowTab('aprovados')">
					<div class="label">Aprovados</div>
					<div class="value">R$ {{ number_format($somaAprovados ?? 0, 2, ',', '.') }}</div>
					<span class="count">{{ $qAprov }} pedidos</span>
				</div>
				<div class="dl-stat recusados" data-tab="recusados" onclick="dlShowTab('recusados')">
					<div class="label">Recusados</div>
					<div class="value">R$ {{ number_format($somaRecusados ?? 0, 2, ',', '.') }}</div>
					<span class="count">{{ $qRecus }} pedidos</span>
				</div>
				<div class="dl-stat reprovados" data-tab="reprovados" onclick="dlShowTab('reprovados')">
					<div class="label">Reprovados</div>
					<div class="value">R$ {{ number_format($somaReprovados ?? 0, 2, ',', '.') }}</div>
					<span class="count">{{ $qRepro }} pedidos</span>
				</div>
				<div class="dl-stat finalizados" data-tab="finalizados" onclick="dlShowTab('finalizados')">
					<div class="label">Finalizados</div>
					<div class="value">R$ {{ number_format($somaFinalizados ?? 0, 2, ',', '.') }}</div>
					<span class="count">{{ $qFinal }} pedidos</span>
				</div>
				<div class="dl-stat faturados" data-tab="faturados" onclick="dlShowTab('faturados')">
					<div class="label">Faturados</div>
					<div class="value">R$ {{ number_format($somaFaturados ?? 0, 2, ',', '.') }}</div>
					<span class="count">{{ $qFatur }} pedidos</span>
				</div>
				<div class="dl-stat carrinho" data-tab="carrinho" onclick="dlShowTab('carrinho')">
					<div class="label">Carrinho</div>
					<div class="value">R$ {{ number_format($carrinho ?? 0, 2, ',', '.') }}</div>
					<span class="count">em aberto</span>
				</div>
			</div>

			{{-- NOVOS --}}
			<div class="dl-panel active" id="panel-novos">
				@if($qNovos > 0)
				<div class="dl-grid">
					@foreach($pedidosNovo as $p)
					<a href="/pedidosDelivery/verPedido/{{ $p->id }}" class="dl-card">
						<div class="top">
							<span class="id">Número do Pedido: {{ $p->id }}</span>
							<span class="hora">{{ \Carbon\Carbon::parse($p->data_registro)->format('H:i') }}</span>
						</div>
						<div class="cliente"><i class="la la-user"></i> {{ $p->cliente->nome ?? 'Cliente' }}</div>
						<div class="valor">R$ {{ number_format($p->somaItens(), 2, ',', '.') }}</div>
						<div class="meta">{{ \Carbon\Carbon::parse($p->data_registro)->format('d/m/Y H:i:s') }}</div>
					</a>
					@endforeach
				</div>
				@else
				<div class="dl-empty"><i class="la la-inbox"></i>Nenhum pedido novo neste período.</div>
				@endif
			</div>

			{{-- APROVADOS --}}
			<div class="dl-panel" id="panel-aprovados">
				@if($qAprov > 0)
				<div class="dl-grid">
					@foreach($pedidosAprovado as $p)
					<a href="/pedidosDelivery/verPedido/{{ $p->id }}" class="dl-card">
						<div class="top">
							<span class="id">Número do Pedido: {{ $p->id }}</span>
							<span class="hora">{{ \Carbon\Carbon::parse($p->data_registro)->format('H:i') }}</span>
						</div>
						<div class="cliente"><i class="la la-user"></i> {{ $p->cliente->nome ?? 'Cliente' }}</div>
						<div class="valor">R$ {{ number_format($p->somaItens(), 2, ',', '.') }}</div>
						<div class="meta">{{ \Carbon\Carbon::parse($p->data_registro)->format('d/m/Y H:i:s') }}</div>
					</a>
					@endforeach
				</div>
				@else
				<div class="dl-empty"><i class="la la-inbox"></i>Nenhum pedido aprovado neste período.</div>
				@endif
			</div>

			{{-- RECUSADOS --}}
			<div class="dl-panel" id="panel-recusados">
				@if($qRecus > 0)
				<div class="dl-grid">
					@foreach($pedidosRecusado as $p)
					<a href="/pedidosDelivery/verPedido/{{ $p->id }}" class="dl-card">
						<div class="top">
							<span class="id">Número do Pedido: {{ $p->id }}</span>
							<span class="hora">{{ \Carbon\Carbon::parse($p->data_registro)->format('H:i') }}</span>
						</div>
						<div class="cliente"><i class="la la-user"></i> {{ $p->cliente->nome ?? 'Cliente' }}</div>
						<div class="valor">R$ {{ number_format($p->somaItens(), 2, ',', '.') }}</div>
						<div class="meta">{{ \Carbon\Carbon::parse($p->data_registro)->format('d/m/Y H:i:s') }}</div>
					</a>
					@endforeach
				</div>
				@else
				<div class="dl-empty"><i class="la la-inbox"></i>Nenhum pedido recusado neste período.</div>
				@endif
			</div>

			{{-- REPROVADOS --}}
			<div class="dl-panel" id="panel-reprovados">
				@if($qRepro > 0)
				<div class="dl-grid">
					@foreach($pedidosReprovaco as $p)
					<a href="/pedidosDelivery/verPedido/{{ $p->id }}" class="dl-card">
						<div class="top">
							<span class="id">Número do Pedido: {{ $p->id }}</span>
							<span class="hora">{{ \Carbon\Carbon::parse($p->data_registro)->format('H:i') }}</span>
						</div>
						<div class="cliente"><i class="la la-user"></i> {{ $p->cliente->nome ?? 'Cliente' }}</div>
						<div class="valor">R$ {{ number_format($p->somaItens(), 2, ',', '.') }}</div>
						<div class="meta">{{ \Carbon\Carbon::parse($p->data_registro)->format('d/m/Y H:i:s') }}</div>
					</a>
					@endforeach
				</div>
				@else
				<div class="dl-empty"><i class="la la-inbox"></i>Nenhum pedido reprovado neste período.</div>
				@endif
			</div>

			{{-- FINALIZADOS --}}
			<div class="dl-panel" id="panel-finalizados">
				@if($qFinal > 0)
				<div class="dl-grid">
					@foreach($pedidosFinalizado as $p)
					<a href="/pedidosDelivery/verPedido/{{ $p->id }}" class="dl-card">
						<div class="top">
							<span class="id">Número do Pedido: {{ $p->id }}</span>
							<span class="hora">{{ \Carbon\Carbon::parse($p->data_registro)->format('H:i') }}</span>
						</div>
						<div class="cliente"><i class="la la-user"></i> {{ $p->cliente->nome ?? 'Cliente' }}</div>
						<div class="valor">R$ {{ number_format($p->somaItens(), 2, ',', '.') }}</div>
						<div class="meta">{{ \Carbon\Carbon::parse($p->data_registro)->format('d/m/Y H:i:s') }}</div>
					</a>
					@endforeach
				</div>
				@else
				<div class="dl-empty"><i class="la la-inbox"></i>Nenhum pedido finalizado neste período.</div>
				@endif
			</div>

			{{-- FATURADOS --}}
			<div class="dl-panel" id="panel-faturados">
				@if($qFatur > 0)
				<div class="dl-grid">
					@foreach($pedidosFaturado as $p)
					<a href="/pedidosDelivery/verPedido/{{ $p->id }}" class="dl-card">
						<div class="top">
							<span class="id">Número do Pedido: {{ $p->id }}</span>
							<span class="hora">{{ \Carbon\Carbon::parse($p->data_registro)->format('H:i') }}</span>
						</div>
						<div class="cliente"><i class="la la-user"></i> {{ $p->cliente->nome ?? 'Cliente' }}</div>
						<div class="valor">R$ {{ number_format($p->somaItens(), 2, ',', '.') }}</div>
						<div class="meta">{{ \Carbon\Carbon::parse($p->data_registro)->format('d/m/Y H:i:s') }}</div>
					</a>
					@endforeach
				</div>
				@else
				<div class="dl-empty"><i class="la la-inbox"></i>Nenhum pedido faturado neste período.</div>
				@endif
			</div>

			{{-- CARRINHO --}}
			<div class="dl-panel" id="panel-carrinho">
				@if(!empty($carrinho))
				<div class="dl-grid">
					<a href="/pedidosDelivery/verCarrinhos" class="dl-card">
						<div class="top">
							<span class="id">Carrinhos em aberto</span>
						</div>
						<div class="cliente">Pedidos ainda não finalizados pelo cliente</div>
						<div class="valor">R$ {{ number_format($carrinho, 2, ',', '.') }}</div>
						<div class="meta">Clique para ver a lista de carrinhos</div>
					</a>
				</div>
				@else
				<div class="dl-empty"><i class="la la-shopping-cart"></i>Nenhum carrinho em aberto.</div>
				@endif
			</div>

		</div>
	</div>
</div>

<script>
function dlShowTab(name){
	document.querySelectorAll('.dl-panel').forEach(function(p){ p.classList.remove('active'); });
	document.querySelectorAll('.dl-tab').forEach(function(t){ t.classList.remove('active'); });
	document.querySelectorAll('.dl-stat').forEach(function(s){ s.classList.remove('active'); });
	var panel = document.getElementById('panel-' + name);
	if(panel) panel.classList.add('active');
	document.querySelectorAll('.dl-tab[data-tab="'+name+'"]').forEach(function(t){ t.classList.add('active'); });
	document.querySelectorAll('.dl-stat[data-tab="'+name+'"]').forEach(function(s){ s.classList.add('active'); });
}
// abre na aba com mais urgência: novos, senão aprovados
document.addEventListener('DOMContentLoaded', function(){
	var prefer = @json($abaInicial ?? '');
	if(!prefer){
		prefer = 'novos';
		if({{ (int) ($qNovos ?? 0) }} === 0 && {{ (int) ($qAprov ?? 0) }} > 0) prefer = 'aprovados';
	}
	dlShowTab(prefer);
});
document.getElementById('form-filtro-pedidos').addEventListener('submit', function(e){
	var pedido = this.querySelector('input[name=pedido_id]');
	var numero = pedido ? String(pedido.value || '').trim() : '';
	var noCampoBusca = document.activeElement && document.activeElement.name === 'pedido_id';
	var clicouBuscar = e.submitter && e.submitter.id === 'btn-buscar-pedido';
	if((noCampoBusca || clicouBuscar) && numero !== ''){
		return;
	}
	if(pedido && e.submitter && e.submitter.id === 'btn-filtrar-pedidos'){
		pedido.value = '';
	}
});
</script>


<script>
(function(){
	function initDatasFiltro(){
		var opts = {
			format: 'dd/mm/yyyy',
			language: 'pt-BR',
			autoclose: true,
			todayHighlight: true,
			clearBtn: true,
			orientation: 'bottom auto'
		};
		var $ini = $('#data_inicial_filtro');
		var $fim = $('#data_final_filtro');
		if(!$ini.length || !$fim.length) return;

		// destroi instancias antigas se houver
		try { $ini.datepicker('destroy'); } catch(e){}
		try { $fim.datepicker('destroy'); } catch(e){}

		if(typeof $.fn.datepicker === 'function'){
			$ini.datepicker(opts);
			$fim.datepicker(opts);
			// ao escolher inicial, limita final
			$ini.on('changeDate', function(e){
				try { $fim.datepicker('setStartDate', e.date || null); } catch(err){}
			});
			$fim.on('changeDate', function(e){
				try { $ini.datepicker('setEndDate', e.date || null); } catch(err){}
			});
		} else {
			// fallback: permite digitar
			$ini.prop('readonly', false);
			$fim.prop('readonly', false);
		}

		// clique no icone abre o calendario
		$ini.closest('.input-group').find('.input-group-text').css('cursor','pointer').on('click', function(){
			$ini.datepicker('show');
		});
		$fim.closest('.input-group').find('.input-group-text').css('cursor','pointer').on('click', function(){
			$fim.datepicker('show');
		});
	}

	if(window.jQuery){
		$(function(){ initDatasFiltro(); });
	} else {
		document.addEventListener('DOMContentLoaded', function(){
			setTimeout(initDatasFiltro, 300);
		});
	}
})();
</script>

@endsection
