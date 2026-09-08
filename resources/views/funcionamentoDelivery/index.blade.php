@extends('default.layout')
@section('content')
<style>
.fn-wrap{max-width:1100px;margin:0 auto;padding:8px 12px 32px}
.fn-head{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin-bottom:16px;flex-wrap:wrap}
.fn-head h2{margin:0;font-weight:800;font-size:22px;color:#1a1a2e}
.fn-head p{margin:4px 0 0;color:#7E8299;font-weight:600}
.fn-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px}
.fn-card{background:#fff;border:1px solid #E8ECF3;border-radius:16px;padding:16px;box-shadow:0 8px 24px rgba(26,26,46,.05)}
.fn-card h3{margin:0 0 10px;font-size:15px;font-weight:800;letter-spacing:.4px;color:#1a1a2e}
.fn-period{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 0;border-bottom:1px solid #F1F3F8}
.fn-period:last-child{border-bottom:0}
.fn-hours{font-weight:800;color:#1a1a2e}
.fn-actions a,.fn-actions button{margin-left:4px}
.fn-form{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;align-items:flex-end}
.fn-form input[type=time],.fn-form select{height:40px;border:1px solid #E4E8F0;border-radius:10px;padding:0 10px;font-weight:700}
.fn-empty{color:#A1A5B7;font-weight:600;font-size:13px}
.badge-on{background:#E8FFF3;color:#0BB783;font-weight:800;font-size:11px;padding:3px 8px;border-radius:20px}
.badge-off{background:#FFE2E5;color:#F64E60;font-weight:800;font-size:11px;padding:3px 8px;border-radius:20px}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="fn-wrap">
	<div class="fn-head">
		<div>
			<h2>Horários de funcionamento</h2>
			<p>Cadastre um ou mais períodos no mesmo dia. Ex.: 11:00–14:00 e 18:00–23:00.</p>
		</div>
	</div>

	@if(session('mensagem_sucesso'))
	<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
	@endif
	@if(session('mensagem_erro'))
	<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
	@endif
	@if(session('message'))
	<div class="alert alert-{{ session('color')=='red' ? 'danger' : 'success' }}">{{ session('message') }}</div>
	@endif

	<div class="fn-card" style="margin-bottom:16px">
		<h3>{{ isset($editando) && $editando ? 'Editar período' : 'Adicionar período' }}</h3>
		<form method="post" action="/funcionamentoDelivery/save" class="fn-form">
			@csrf
			<input type="hidden" name="id" value="{{ isset($editando) && $editando ? $editando->id : 0 }}">
			<div>
				<label>Dia</label><br>
				@if(isset($editando) && $editando)
				<input type="hidden" name="dia" value="{{ $editando->dia }}">
				<input type="text" value="{{ $editando->dia }}" disabled>
				@else
				<select name="dia" required>
					@foreach($dias as $d)
					<option value="{{ $d }}">{{ $d }}</option>
					@endforeach
				</select>
				@endif
			</div>
			<div>
				<label>Início</label><br>
				<input type="time" name="inicio" required value="{{ isset($editando) && $editando ? substr($editando->inicio_expediente,0,5) : '11:00' }}">
			</div>
			<div>
				<label>Fim</label><br>
				<input type="time" name="fim" required value="{{ isset($editando) && $editando ? substr($editando->fim_expediente,0,5) : '14:00' }}">
			</div>
			<button class="btn btn-success" type="submit">Salvar período</button>
			@if(isset($editando) && $editando)
			<a class="btn btn-light" href="/funcionamentoDelivery">Cancelar</a>
			@endif
		</form>
	</div>

	<div class="fn-grid">
		@foreach($porDia as $dia => $periodos)
		<div class="fn-card">
			<h3>{{ $dia }}</h3>
			@forelse($periodos as $f)
			<div class="fn-period">
				<div>
					<div class="fn-hours">{{ substr($f->inicio_expediente,0,5) }} — {{ substr($f->fim_expediente,0,5) }}</div>
					@if($f->ativo)
					<span class="badge-on">ATIVO</span>
					@else
					<span class="badge-off">DESATIVADO</span>
					@endif
				</div>
				<div class="fn-actions">
					<a class="btn btn-sm btn-primary" href="/funcionamentoDelivery/edit/{{ $f->id }}" title="Editar">Editar</a>
					<a class="btn btn-sm {{ $f->ativo ? 'btn-warning' : 'btn-success' }}" href="/funcionamentoDelivery/alterarStatus/{{ $f->id }}">
						{{ $f->ativo ? 'Pausar' : 'Ativar' }}
					</a>
					<a class="btn btn-sm btn-danger" href="/funcionamentoDelivery/delete/{{ $f->id }}" onclick="return confirm('Remover este período?')">Excluir</a>
				</div>
			</div>
			@empty
			<div class="fn-empty">Nenhum período. Adicione acima.</div>
			@endforelse
		</div>
		@endforeach
	</div>
</div>
</div>
@endsection
