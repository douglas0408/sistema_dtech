@extends('delivery.default')
@section('content')

<style>
.info-page{
  min-height: calc(100dvh - 56px);
  min-height: calc(100vh - 56px);
  background:#f6f7fb;
  padding:0;
  box-sizing:border-box;
}
.info-wrap{
  max-width:720px;
  margin:0 auto;
  padding:16px 14px 32px;
  box-sizing:border-box;
  width:100%;
}
.info-hero{
  text-align:center;
  padding:8px 4px 18px;
}
.info-hero h1{
  margin:0 0 6px;
  font-size:26px;
  font-weight:900;
  color:#12121f;
  line-height:1.15;
}
.info-hero p{
  margin:0;
  font-size:14px;
  color:#6b7280;
  font-weight:600;
}
.info-card{
  background:#fff;
  border:3px solid #e11d48;
  border-radius:18px;
  box-shadow:0 6px 20px rgba(225,29,72,.12);
  padding:18px 16px 16px;
  margin-bottom:14px;
}
.info-card h2{
  margin:0 0 14px;
  font-size:14px;
  font-weight:900;
  color:#e11d48;
  text-transform:uppercase;
  letter-spacing:.4px;
}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
@media(max-width:560px){.info-grid{grid-template-columns:1fr;}}
.info-field label{
  display:block;
  font-size:12px;
  font-weight:800;
  color:#6b7280;
  text-transform:uppercase;
  margin:0 0 6px;
}
.info-field input{
  width:100%;
  min-height:52px;
  border:2px solid #e5e7eb;
  border-radius:14px;
  padding:12px 14px;
  font-size:16px;
  font-weight:700;
  color:#12121f;
  box-sizing:border-box;
  background:#fafafa;
}
.info-field input:focus{
  outline:none;
  border-color:#e11d48;
  background:#fff;
  box-shadow:0 0 0 3px rgba(225,29,72,.12);
}
.info-field.full{grid-column:1 / -1;}
.info-btn{
  display:flex;
  align-items:center;
  justify-content:center;
  width:100%;
  min-height:54px;
  border:0;
  border-radius:14px;
  font-size:15px;
  font-weight:900;
  text-transform:uppercase;
  letter-spacing:.3px;
  cursor:pointer;
  text-decoration:none !important;
  box-sizing:border-box;
}
.info-btn.primary{background:#e11d48;color:#fff !important;margin-top:14px;}
.info-btn.dark{background:#12121f;color:#fff !important;}
.info-btn.ghost{background:#fff;color:#12121f !important;border:2px solid #e5e7eb;}
.addr-item{
  background:#f8f9fc;
  border:2px solid #eef1f6;
  border-radius:14px;
  padding:14px;
  margin-bottom:10px;
}
.addr-item strong{display:block;font-size:15px;color:#12121f;margin-bottom:4px;font-weight:900;}
.addr-item span{display:block;font-size:13px;color:#6b7280;font-weight:600;line-height:1.35;}
.addr-item a{
  display:inline-block;margin-top:8px;font-size:13px;font-weight:900;
  color:#e11d48;text-decoration:none;
}
.msg-ok,.msg-err{
  border-radius:14px;padding:14px;margin-bottom:12px;font-weight:800;text-align:center;font-size:14px;
}
.msg-ok{background:#E8FFF3;color:#0BB783;}
.msg-err{background:#FFE2E5;color:#F64E60;}
.info-actions-stack{display:flex;flex-direction:column;gap:10px;margin-top:6px;}
</style>

<div class="info-page">
<div class="info-wrap">
	@if(session()->has('message_sucesso'))
	<div class="msg-ok">{{ session('message_sucesso') }}</div>
	@endif
	@if(session()->has('message_erro'))
	<div class="msg-err">{{ session('message_erro') }}</div>
	@endif

	<div class="info-hero">
		<h1>Meus Dados</h1>
		<p>Seus dados de cadastro e endereços</p>
	</div>

	<div class="info-actions-stack">
		<a href="/info/pedidos" class="info-btn dark">Meus Pedidos</a>
	</div>

	<div class="info-card" style="margin-top:14px;">
		<h2>Dados do cadastro</h2>
		<form method="POST" action="/info/atualizarDados" autocomplete="off">
			@csrf
			<div class="info-grid">
				<div class="info-field">
					<label>Nome</label>
					<input type="text" name="nome" value="{{ $cliente->nome ?? '' }}" required>
				</div>
				<div class="info-field">
					<label>Sobrenome</label>
					<input type="text" name="sobre_nome" value="{{ $cliente->sobre_nome ?? ($cliente->sobrenome ?? '') }}">
				</div>
				<div class="info-field full">
					<label>E-mail</label>
					<input type="email" name="email" value="{{ $cliente->email ?? '' }}">
				</div>
				<div class="info-field full">
					<label>Telefone / Celular</label>
					<input type="tel" name="celular" value="{{ $cliente->celular ?? ($cliente->telefone ?? '') }}" inputmode="numeric">
				</div>
				<div class="info-field">
					<label>Nova senha</label>
					<input type="password" name="senha" placeholder="Em branco = não altera">
				</div>
				<div class="info-field">
					<label>Confirmar senha</label>
					<input type="password" name="senha_confirma" placeholder="Repita a senha">
				</div>
			</div>
			<button type="submit" class="info-btn primary">Salvar dados</button>
		</form>
	</div>

	<div class="info-card">
		<h2>Endereços</h2>
		@php
			$ends = [];
			try { $ends = $cliente->enderecos ?? []; } catch (\Throwable $e) { $ends = []; }
		@endphp
		@if(empty($ends) || count($ends) == 0)
			<p style="margin:0;color:#9ca3af;font-weight:700;text-align:center;font-size:15px;">Nenhum endereço cadastrado.</p>
		@else
			@foreach($ends as $end)
			<div class="addr-item">
				<strong>{{ $end->rua ?? '' }}{{ !empty($end->numero) ? ', '.$end->numero : '' }}</strong>
				<span>
					@if(!empty($end->bairro_id) && isset($end->bairro) && is_object($end->bairro))
						{{ $end->bairro->nome ?? '' }}
					@else
						{{ $end->bairro ?? '' }}
					@endif
					@if(!empty($end->referencia)) — Ref: {{ $end->referencia }} @endif
					@if(!empty($end->cep)) — CEP {{ $end->cep }} @endif
				</span>
				<a href="/info/alterarEndereco/{{ $end->id }}">Editar endereço</a>
			</div>
			@endforeach
		@endif
	</div>
</div>
</div>

@endsection
