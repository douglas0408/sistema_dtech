@extends('default.layout')
@section('content')
<style>
.pedidos-page .section-title{font-size:18px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#181C32;margin:0}
.pedido-card{border:1px solid #E4E6EF;border-radius:12px;background:#fff;transition:all .2s;height:100%;display:flex;flex-direction:column;box-shadow:0 4px 14px rgba(24,28,50,.05)}
.pedido-card:hover{border-color:#3699FF;box-shadow:0 6px 16px rgba(54,153,255,.12);transform:translateY(-2px)}
.pedido-card.ativo{border-left:4px solid #1BC5BD;background:#F0FDFB}
.pedido-card .card-header-custom{padding:14px 16px;border-bottom:1px solid #EBEDF3;font-weight:700;font-size:14px;text-transform:uppercase;letter-spacing:.4px;color:#181C32}
.pedido-card .card-body-custom{padding:14px 16px;flex:1}
.pedido-card .card-body-custom h5{font-size:13px;color:#7E8299;margin-bottom:6px}
.pedido-card .card-body-custom strong{color:#181C32}
.pedido-card .card-footer-custom{padding:12px 16px;border-top:1px solid #EBEDF3;display:flex;gap:8px;flex-wrap:wrap}
.pedido-card .card-footer-custom .btn{flex:1;min-width:110px}
.alert-mesas{border-radius:10px;padding:14px 16px;margin-bottom:14px}
.empty-state{text-align:center;padding:48px 20px;border:1px dashed #E4E6EF;border-radius:12px;background:#F8FAFC}
.empty-state h4{text-transform:uppercase;color:#7E8299;font-size:15px}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container pedidos-page">
	<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
		<div>
			<h3 class="section-title">Pedidos / Comandas</h3>
			<small class="text-muted">{{ count($pedidos) }} comanda(s) aberta(s)</small>
		</div>
		<div class="d-flex flex-wrap mt-2 mt-md-0" style="gap:8px;">
			<a href="/controleCozinha/controle/1" class="btn btn-danger btn-sm"><i class="la la-utensils"></i> Controle de pedidos</a>
			<a href="/pedidos/mesas" class="btn btn-info btn-sm"><i class="la la-th"></i> Ver mesas</a>
			<a class="btn btn-success" data-toggle="modal" data-target="#modal1"><i class="la la-plus"></i> Abrir comanda</a>
		</div>
	</div>

	@if(sizeof($mesasFechadas) > 0)
	<div class="alert alert-danger alert-mesas">
		<strong style="text-transform:uppercase;">Mesas com pedido de fechamento:</strong>
		<div class="mt-2">
			@foreach($mesasFechadas as $m)
			<a href="/pedidos/verMesa/{{ $m->mesa->id }}" target="_blank" class="btn btn-sm btn-danger mr-1 mb-1">VER {{ strtoupper($m->mesa->nome) }}</a>
			@endforeach
		</div>
	</div>
	@endif

	@if(sizeof($mesasParaAtivar) > 0)
	<div class="alert alert-success alert-mesas">
		<strong style="text-transform:uppercase;">Mesas a serem ativadas:</strong>
		<div class="mt-2">
			@foreach($mesasParaAtivar as $m)
			<a href="#!" class="btn btn-sm btn-success mr-1 mb-1"
				onclick='swal({title:"Atenção!",text:"Deseja ativar esta mesa?",type:"warning",showCancelButton:true,confirmButtonText:"Sim, ativar!",cancelButtonText:"Cancelar"}).then(function(r){if(r.value||r===true){location.href="/pedidos/ativarMesa/{{ $m->id }}"}})'>
				ATIVAR {{ strtoupper($m->mesa->nome) }}
			</a>
			@endforeach
		</div>
	</div>
	@endif

	@if(count($pedidos) > 0)
	<div class="row">
		@foreach($pedidos as $p)
		<div class="col-sm-6 col-md-4 col-xl-3 mb-4">
			<div class="pedido-card @if($p->status) ativo @endif">
				<div class="card-header-custom">
					Comanda:
					@if($p->comanda == '' && $p->mesa)
						<a class="btn btn-sm btn-light-info ml-1" onclick="atribuir('{{ $p->id }}', '{{ $p->mesa->nome }}')" data-toggle="modal" data-target="#modal-comanda">Atribuir</a>
					@else
						<span class="text-primary">{{ $p->comanda }}</span>
					@endif
					@if($p->imprimir)
						<span class="label label-sm label-light-success label-inline ml-1">Produção</span>
					@endif
				</div>
				<div class="card-body-custom">
					<h5>Total: <strong class="text-info">R$ {{ number_format($p->somaItems(), 2, ',', '.') }}</strong></h5>
					<h5>Abertura: <strong>{{ \Carbon\Carbon::parse($p->created_at)->format('H:i') }}</strong></h5>
					<h5>Itens: <strong>{{ count($p->itens) }}</strong> · Pendentes: <strong>{{ $p->itensPendentes() }}</strong></h5>
					<h5>Mesa:
						@if($p->mesa != null)
							<strong class="text-info">{{ $p->mesa->nome }}</strong>
						@else
							<strong class="text-warning">AVULSA</strong>
							<a onclick="setarMesa('{{ $p->id }}', '{{ $p->comanda }}')" class="btn btn-sm btn-primary ml-1" data-toggle="modal" data-target="#modal-set-mesa">Setar</a>
						@endif
					</h5>
					@if($p->referencia_cliete != '')
					<span class="badge badge-danger">MESA QRCODE</span>
					@endif
				</div>
				<div class="card-footer-custom">
					<a href="#!" class="btn btn-danger btn-sm"
						onclick='swal({title:"Atenção!",text:"Deseja desativar esta comanda? Os dados não poderão ser retomados!",type:"warning",showCancelButton:true,confirmButtonText:"Sim, desativar!",cancelButtonText:"Cancelar"}).then(function(r){if(r.value||r===true){location.href="/pedidos/desativar/{{ $p->id }}"}})'>
						<i class="la la-times"></i> Desativar
					</a>
					<a href="/pedidos/ver/{{ $p->id }}" class="btn btn-info btn-sm"><i class="la la-list"></i> Ver itens</a>
				</div>
			</div>
		</div>
		@endforeach
	</div>
	@else
	<div class="empty-state">
		<h4 class="mb-2">Nenhuma comanda aberta</h4>
		<p class="text-muted mb-0">Use o botão <strong>Abrir comanda</strong> no topo para iniciar.</p>
	</div>
	@endif
</div>
</div>

<div class="modal fade" id="modal1" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<form method="post" action="/pedidos/abrir">
		@csrf
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" style="text-transform:uppercase;">Abrir Comanda</h5>
					<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="form-group col-sm-4 col-lg-4">
							<label>Código da Comanda</label>
							<input type="text" id="comanda" name="comanda" class="form-control" autofocus value="">
						</div>
						<div class="form-group col-sm-4 col-lg-4">
							<label>Mesa</label>
							<select class="custom-select form-control" id="mesa_id" name="mesa_id">
								<option value="null">Avulsa / sem mesa</option>
								@foreach($mesas as $m)
								<option value="{{ $m->id }}">{{ $m->nome }}</option>
								@endforeach
							</select>
						</div>
						<div class="form-group col-sm-12 col-lg-12">
							<label>Observação (opcional)</label>
							<input type="text" id="observacao" name="observacao" class="form-control" value="">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Fechar</button>
					<button type="submit" class="btn btn-success font-weight-bold">Abrir</button>
				</div>
			</div>
		</div>
	</form>
</div>

<div class="modal fade" id="modal-comanda" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<form method="post" action="/pedidos/atribuirComanda">
		@csrf
		<input type="hidden" name="pedido_id" id="pedido_id_atribuir" value="">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" style="text-transform:uppercase;">Atribuir Comanda</h5>
					<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				</div>
				<div class="modal-body">
					<p class="text-muted" id="mesa_nome_atribuir"></p>
					<div class="form-group">
						<label>Código da Comanda</label>
						<input type="text" name="comanda" class="form-control" value="">
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger" data-dismiss="modal">Fechar</button>
					<button type="submit" class="btn btn-success">OK</button>
				</div>
			</div>
		</div>
	</form>
</div>

<div class="modal fade" id="modal-set-mesa" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<form method="post" action="/pedidos/atribuirMesa">
		@csrf
		<input type="hidden" name="pedido_id" id="pedido_id_mesa" value="">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" style="text-transform:uppercase;">Setar Mesa</h5>
					<button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label>Comanda</label>
						<input type="text" id="comanda_mesa" name="comanda" class="form-control" disabled value="">
					</div>
					<div class="form-group">
						<label>Mesa</label>
						<select name="mesa_id" class="form-control">
							@if(isset($mesas))
							@foreach($mesas as $m)
							<option value="{{ $m->id }}">{{ $m->nome }}</option>
							@endforeach
							@endif
						</select>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-danger" data-dismiss="modal">Fechar</button>
					<button type="submit" class="btn btn-success">Salvar</button>
				</div>
			</div>
		</div>
	</form>
</div>
<script>
function atribuir(id, mesa){ $('#pedido_id_atribuir').val(id); $('#mesa_nome_atribuir').text('Mesa: '+mesa); }
function setarMesa(id, comanda){ $('#pedido_id_mesa').val(id); $('#comanda_mesa').val(comanda); }
</script>
@include('pedido._lista_live')
@endsection
