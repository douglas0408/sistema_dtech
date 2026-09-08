@extends('default.layout')
@section('content')
<div class="card card-custom" style="max-width:900px;margin:20px auto">
	<div class="card-header">
		<h3 class="card-title">Configuração — Autoatendimento</h3>
	</div>
	<div class="card-body">
		@if(session('mensagem_sucesso'))
			<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
		@endif

		<form method="post" action="/configAutoatendimento/save" enctype="multipart/form-data">
			@csrf

			<div class="form-group">
				<label>Trocar imagem de fundo a cada (segundos)</label>
				<input type="number" name="intervalo_segundos" class="form-control" min="2" max="60" value="{{ $config->intervalo_segundos }}" style="max-width:140px">
			</div>

			<div class="form-group">
				<label>Inatividade: encerrar atendimento após (minutos)</label>
				<input type="number" name="inatividade_minutos" class="form-control" min="1" max="120" value="{{ $config->inatividade_minutos ?? 5 }}" style="max-width:140px">
			</div>

			<div class="form-group">
				<label>Após finalizar: voltar à tela inicial em (segundos)</label>
				<input type="number" name="segundos_retorno" class="form-control" min="3" max="120" value="{{ $config->segundos_retorno ?? 15 }}" style="max-width:140px">
				<small class="text-muted">Tempo que a senha fica na tela antes de voltar para /atendimento.</small>
			</div>

			<hr>
			<h5>Impressão da senha (QZ Tray)</h5>
			<div class="form-group">
				<label>
					<input type="checkbox" name="impressao_ativa" value="1" {{ ($config->impressao_ativa ?? 1) ? 'checked' : '' }}>
					Imprimir senha ao finalizar o pedido
				</label>
			</div>
			<div class="form-group">
				<label>Nome da impressora (QZ Tray)</label>
				<input type="text" name="impressora_qz" class="form-control" value="{{ $config->impressora_qz ?? '' }}" placeholder="Ex: EPSON TM-T20">
				<small class="text-muted">Mesmo nome listado no QZ Tray / PDV. Deixe vazio se ainda não for imprimir.</small>
			</div>
			<p class="text-muted" style="font-size:13px">
				A estação do autoatendimento precisa ter o <strong>QZ Tray</strong> instalado e o certificado do sistema autorizado (igual ao PDV).
			</p>

			
			<hr>
			<h5>Formas de pagamento do autoatendimento</h5>
			<div class="form-group">
				<label><input type="checkbox" name="paga_dinheiro" value="1" {{ ($config->paga_dinheiro ?? 1) ? 'checked' : '' }}> Dinheiro</label>
			</div>
			<div class="form-group">
				<label><input type="checkbox" name="paga_cartao" value="1" {{ ($config->paga_cartao ?? 1) ? 'checked' : '' }}> Cartao</label>
			</div>
			<div class="form-group">
				<label><input type="checkbox" name="paga_pix" value="1" {{ ($config->paga_pix ?? 1) ? 'checked' : '' }}> PIX</label>
			</div>
			<div class="form-group">
				<label><input type="checkbox" name="pix_qrcode" value="1" {{ ($config->pix_qrcode ?? 0) ? 'checked' : '' }}> Gerar QR Code PIX na finalizacao (Mercado Pago)</label>
				<small class="text-muted" style="display:block">Usa MERCADOPAGO_ACCESS_TOKEN do .env, igual ao PDV. Senha e comprovante so saem depois do pagamento.</small>
			</div>
			<div class="form-group">
				<label>Timeout do QR Code PIX (segundos)</label>
				<select name="pix_timeout_seg" class="form-control" style="max-width:220px">
					@php $tto = (int)($config->pix_timeout_seg ?? 120); if($tto < 30) $tto = 120; @endphp
					@foreach([30,45,60,90,120,180,240,300] as $s)
						<option value="{{ $s }}" {{ $tto == $s ? 'selected' : '' }}>{{ $s }} segundos</option>
					@endforeach
				</select>
				<small class="text-muted">Se o PIX nao for pago nesse tempo, o atendimento e encerrado (igual ao PDV).</small>
			</div>


			<hr>
			<h5>Imagens de fundo (máx. 10)</h5>
			@if(count($banners))
				<div class="row" style="margin-bottom:16px">
					@foreach($banners as $i => $b)
						<div class="col-md-3 col-6" style="margin-bottom:12px">
							<img src="{{ asset($b) }}" alt="" style="width:100%;height:100px;object-fit:cover;border-radius:8px;border:1px solid #ddd">
							<label style="display:block;margin-top:6px;font-size:12px">
								<input type="checkbox" name="remover[]" value="{{ $i }}"> Remover
							</label>
						</div>
					@endforeach
				</div>
			@else
				<p class="text-muted">Nenhuma imagem. Fundo padrão será usado.</p>
			@endif

			<div class="form-group">
				<label>Adicionar imagens</label>
				<input type="file" name="banners_novos[]" class="form-control" accept="image/*" multiple>
			</div>

			<button type="submit" class="btn btn-primary btn-lg">Salvar configuração</button>
			<a href="/atendimento" target="_blank" class="btn btn-light-success">Abrir autoatendimento</a>
		</form>
	</div>
</div>
@endsection
