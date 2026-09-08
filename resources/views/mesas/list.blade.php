@extends('default.layout')
@section('content')
<style>
.mesas-page{max-width:1200px;margin:0 auto}
.mesas-hero{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:18px}
.mesas-hero h2{margin:0;font-size:22px;font-weight:800;color:#0B1220;letter-spacing:-.02em}
.mesas-hero p{margin:4px 0 0;color:#667085;font-size:13px;font-weight:500}
.mesas-actions{display:flex;flex-wrap:wrap;gap:8px}
.mesas-actions .btn{font-weight:700;border-radius:12px;padding:10px 14px}
.mesa-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px}
.mesa-card{background:#fff;border:1px solid #E4E8F0;border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(15,23,42,.06);display:flex;flex-direction:column;transition:transform .15s ease,box-shadow .15s ease}
.mesa-card:hover{transform:translateY(-2px);box-shadow:0 14px 32px rgba(15,23,42,.1)}
.mesa-card-hd{padding:14px 16px 10px;display:flex;align-items:flex-start;justify-content:space-between;gap:8px;border-bottom:1px solid #F1F5F9}
.mesa-card-hd h3{margin:0;font-size:16px;font-weight:800;color:#0B1220;line-height:1.25}
.mesa-id{font-size:11px;font-weight:700;color:#94A3B8;margin-top:2px}
.mesa-qr{padding:16px;display:flex;align-items:center;justify-content:center;background:linear-gradient(180deg,#F8FAFC,#fff)}
.mesa-qr img{width:100%;max-width:200px;height:auto;aspect-ratio:1;object-fit:contain;border-radius:12px;background:#fff;border:1px solid #EEF2F7}
.mesa-ft{padding:12px 14px 14px;display:flex;flex-wrap:wrap;gap:8px;border-top:1px solid #F1F5F9;margin-top:auto}
.mesa-ft .btn{flex:1;min-width:90px;border-radius:10px;font-weight:700;font-size:13px;padding:8px 10px}
.mesa-empty{text-align:center;padding:48px 20px;background:#fff;border:1px dashed #E4E8F0;border-radius:18px;color:#667085}
.mesa-empty strong{display:block;color:#0B1220;font-size:16px;margin-bottom:6px}
@media print{
  .mesas-hero .mesas-actions, .mesa-ft, .card-toolbar, header, .aside, #kt_header, #kt_aside, #kt_footer{display:none!important}
  .mesa-card{break-inside:avoid}
}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body">
		<div class="mesas-page">
			@if(session('mensagem_sucesso'))
				<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
			@endif
			@if(session('mensagem_erro'))
				<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
			@endif

			<div class="mesas-hero">
				<div>
					<h2>Mesas</h2>
					<p>{{ count($mesas) }} mesa(s) · QR Code para pedido pelo celular</p>
				</div>
				<div class="mesas-actions">
					<a href="/mesas/new" class="btn btn-primary">
						<i class="la la-plus"></i> Nova mesa
					</a>
					@if(count($mesas) > 0)
					<a href="/mesas/imprimirTodosQrCode" target="_blank" class="btn btn-light-info">
						<i class="la la-print"></i> Imprimir todos (A4)
					</a>
					@endif
				</div>
			</div>

			@if(count($mesas) == 0)
				<div class="mesa-empty">
					<strong>Nenhuma mesa cadastrada</strong>
					Cadastre a primeira mesa para gerar o QR Code de pedido.
					<div class="mt-4">
						<a href="/mesas/new" class="btn btn-primary">Cadastrar mesa</a>
					</div>
				</div>
			@else
				<div class="mesa-grid">
					@foreach($mesas as $m)
					<div class="mesa-card">
						<div class="mesa-card-hd">
							<div>
								<h3>{{ $m->nome }}</h3>
								<div class="mesa-id">ID {{ $m->id }}</div>
							</div>
							<div class="dropdown dropdown-inline">
								<a href="#" class="btn btn-sm btn-icon btn-light" data-toggle="dropdown">
									<i class="fa fa-ellipsis-h"></i>
								</a>
								<div class="dropdown-menu dropdown-menu-right">
									<a class="dropdown-item" href="/mesas/edit/{{ $m->id }}"><i class="la la-edit"></i> Editar</a>
									<a class="dropdown-item text-danger" href="#!"
										onclick="swal('Atenção!', 'Deseja remover esta mesa?', 'warning').then((sim)=>{ if(sim){ location.href='/mesas/delete/{{ $m->id }}' } })">
										<i class="la la-trash"></i> Excluir
									</a>
								</div>
							</div>
						</div>
						<div class="mesa-qr">
							<img src="/mesas/issue/{{ $m->id }}" alt="QR {{ $m->nome }}" loading="lazy">
						</div>
						<div class="mesa-ft">
							<a href="/mesas/imprimirQrCode/{{ $m->id }}" target="_blank" class="btn btn-light-info">
								<i class="la la-print"></i> Imprimir
							</a>
							<a href="/mesas/edit/{{ $m->id }}" class="btn btn-light-primary">
								<i class="la la-edit"></i> Editar
							</a>
						</div>
					</div>
					@endforeach
				</div>
			@endif
		</div>
	</div>
</div>
@endsection
