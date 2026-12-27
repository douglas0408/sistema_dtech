@extends('default.layout')
@section('content')

@php
	$fkeys = ['f2'=>'F2','f3'=>'F3','f4'=>'F4','f5'=>'F5','f6'=>'F6','f7'=>'F7','f8'=>'F8']; // F1 reservado Ajuda
	$letras = [];
	foreach (range('a','z') as $l) { $letras[$l] = strtoupper($l); }
	$fin = isset($config) && $config->finalizar ? strtolower($config->finalizar) : 'f8';
	if (!isset($fkeys[$fin])) { $fin = 'f8'; }
	$rei = isset($config) && $config->reiniciar ? strtolower($config->reiniciar) : 'f3';
	if (!isset($fkeys[$rei])) { $rei = 'f3'; }
	$codigosNfce = $codigosNfce ?? [
		'01'=>'Dinheiro','03'=>'Cartão de Crédito','04'=>'Cartão de Débito','15'=>'Boleto','17'=>'PIX','99'=>'Outros'
	];
@endphp

<style>
.cfg-wrap{max-width:960px;margin:0 auto;}
.cfg-hero{background:linear-gradient(135deg,#1B1D29 0%,#2A2E45 100%);border-radius:16px;padding:22px 26px;color:#fff;margin-bottom:18px;}
.cfg-hero h3{margin:0 0 6px;font-weight:800;font-size:22px;}
.cfg-hero p{margin:0;opacity:.85;font-size:13px;}
.cfg-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;padding:18px 20px;margin-bottom:16px;box-shadow:0 4px 14px rgba(0,0,0,.04);}
.cfg-card h5{font-size:15px;font-weight:800;margin:0 0 4px;color:#1B1D29;display:flex;align-items:center;gap:8px;}
.cfg-card .hint{font-size:12px;color:#7E8299;margin-bottom:14px;}
.cfg-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px 16px;}
@media(max-width:768px){.cfg-grid{grid-template-columns:1fr;}}
.cfg-field label{font-size:12px;font-weight:700;color:#3F4254;margin-bottom:4px;display:block;}
.cfg-field select,.cfg-field input{height:42px!important;border-radius:10px!important;border:1.5px solid #E4E8F0!important;font-weight:700;font-size:14px;}
.cfg-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:8px;}
.cfg-actions .btn{min-width:130px;height:42px;font-weight:700;border-radius:10px;}
.cfg-note{background:#F1F8FF;border:1px solid #C7E0FF;border-radius:12px;padding:12px 14px;font-size:12px;color:#1B4F9C;margin-top:10px;}
.cfg-switch{display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border:1px solid #E4E8F0;border-radius:12px;background:#F8F9FC;}
.fp-table{width:100%;border-collapse:collapse;font-size:13px;}
.fp-table th{text-align:left;padding:8px 10px;background:#F8F9FC;border-bottom:2px solid #E4E8F0;font-size:11px;text-transform:uppercase;color:#7E8299;}
.fp-table td{padding:10px;border-bottom:1px solid #EEF0F5;vertical-align:middle;}
.fp-table tr:hover td{background:#FAFBFF;}
.fp-table .badge-tecla{display:inline-block;min-width:28px;padding:4px 8px;border-radius:8px;background:#1B1D29;color:#fff;font-weight:800;text-align:center;}
.fp-form-row{display:grid;grid-template-columns:2fr 1.4fr 90px 70px auto;gap:8px;align-items:end;margin-top:14px;padding-top:14px;border-top:1px solid #E4E8F0;}
@media(max-width:768px){.fp-form-row{grid-template-columns:1fr;}}

.cfg-toggle{
	position:relative;display:inline-block;width:48px;height:26px;flex-shrink:0;
}
.cfg-toggle input{opacity:0;width:0;height:0;position:absolute;}
.cfg-toggle .slider{
	position:absolute;cursor:pointer;inset:0;background:#C4CADA;border-radius:26px;
	transition:.2s;
}
.cfg-toggle .slider:before{
	position:absolute;content:"";height:20px;width:20px;left:3px;bottom:3px;
	background:#fff;border-radius:50%;transition:.2s;box-shadow:0 1px 3px rgba(0,0,0,.2);
}
.cfg-toggle input:checked + .slider{background:#3699FF;}
.cfg-toggle input:checked + .slider:before{transform:translateX(22px);}
.cfg-toggle.ok input:checked + .slider{background:#1BC5BD;}
.cfg-toggle.warn input:checked + .slider{background:#FFA800;}

</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
	<div class="container @if(getenv('ANIMACAO')) animate__animated @endif animate__backInLeft">
		<div class="cfg-wrap">

			<div class="cfg-hero">
				<h3><i class="la la-keyboard"></i> Configuração do PDV</h3>
				<p>Atalhos, formas de pagamento e impressão térmica.</p>
			</div>

			@if(session()->has('mensagem_sucesso'))
			<div class="alert alert-success">{{ session('mensagem_sucesso') }}</div>
			@endif
			@if(session()->has('mensagem_erro'))
			<div class="alert alert-danger">{{ session('mensagem_erro') }}</div>
			@endif

			{{-- ===== FORMAS DE PAGAMENTO ===== --}}
			<div class="cfg-card">
				<h5><i class="la la-money text-success"></i> Formas de pagamento</h5>
				<p class="hint">Cadastre, edite ou remova. Defina a tecla de atalho de cada uma (usada na tela de pagamento).</p>

				<table class="fp-table">
					<thead>
						<tr>
							<th>Nome</th>
							<th>Código NFCe</th>
							<th>Tecla</th>
							<th>Ordem</th>
							<th>Ativo</th>
							<th style="width:120px;"></th>
						</tr>
					</thead>
					<tbody>
						@forelse(($formas ?? []) as $f)
						<tr>
							<form method="post" action="/frenteCaixa/formaPagamento/save">
								@csrf
								<input type="hidden" name="id" value="{{ $f->id }}">
								<td><input type="text" name="nome" class="form-control form-control-sm" value="{{ $f->nome }}" required></td>
								<td>
									<select name="codigo" class="custom-select form-control form-control-sm">
										@foreach($codigosNfce as $cod => $lab)
										<option value="{{ $cod }}" @if($f->codigo == $cod) selected @endif>{{ $cod }} - {{ $lab }}</option>
										@endforeach
									</select>
								</td>
								<td>
									<select name="tecla" class="custom-select form-control form-control-sm">
										<option value="">—</option>
										@foreach($letras as $val => $label)
										<option value="{{ $val }}" @if(strtolower($f->tecla) == $val) selected @endif>{{ $label }}</option>
										@endforeach
									</select>
								</td>
								<td><input type="number" name="ordem" class="form-control form-control-sm" value="{{ $f->ordem }}" style="width:70px;"></td>
								<td class="text-center">
									<input type="checkbox" name="ativo" value="1" @if($f->ativo) checked @endif>
								</td>
								<td>
									<button type="submit" class="btn btn-sm btn-light-primary" title="Salvar"><i class="la la-save"></i></button>
							</form>
							<form method="post" action="/frenteCaixa/formaPagamento/delete/{{ $f->id }}" style="display:inline;" onsubmit="return confirm('Remover esta forma de pagamento?');">
								@csrf
								<button type="submit" class="btn btn-sm btn-light-danger" title="Remover"><i class="la la-trash"></i></button>
							</form>
								</td>
						</tr>
						@empty
						<tr><td colspan="6" class="text-muted">Nenhuma forma cadastrada ainda.</td></tr>
						@endforelse
					</tbody>
				</table>

				<form method="post" action="/frenteCaixa/formaPagamento/save" class="fp-form-row">
					@csrf
					<div class="cfg-field mb-0">
						<label>Nova forma — Nome</label>
						<input type="text" name="nome" class="form-control" placeholder="Ex: Vale Alimentação" required>
					</div>
					<div class="cfg-field mb-0">
						<label>Código NFCe</label>
						<select name="codigo" class="custom-select form-control">
							@foreach($codigosNfce as $cod => $lab)
							<option value="{{ $cod }}">{{ $cod }} - {{ $lab }}</option>
							@endforeach
						</select>
					</div>
					<div class="cfg-field mb-0">
						<label>Tecla</label>
						<select name="tecla" class="custom-select form-control">
							<option value="">—</option>
							@foreach($letras as $val => $label)
							<option value="{{ $val }}">{{ $label }}</option>
							@endforeach
						</select>
					</div>
					<div class="cfg-field mb-0">
						<label>Ordem</label>
						<input type="number" name="ordem" class="form-control" value="10">
					</div>
					<div>
						<input type="hidden" name="ativo" value="1">
						<button type="submit" class="btn btn-success" style="height:42px;"><i class="la la-plus"></i> Adicionar</button>
					</div>
				</form>
				<div class="cfg-note">
					<strong>Desconto / Acréscimo no PDV:</strong> na tela de pagamento, digite o valor e pressione <strong>−</strong> para desconto ou <strong>+</strong> para acréscimo.
				</div>
				<div id="cfg-pix-qr" style="margin-top:14px;padding-top:14px;border-top:1px solid #EEF0F5;">
					<div style="font-weight:800;margin-bottom:6px;"><i class="la la-qrcode"></i> PIX · QR Code Mercado Pago</div>
					<div id="pix-qr-status" style="font-size:12px;font-weight:700;color:#7E8299;margin-bottom:8px;">Carregando...</div>
					<div class="fp-form-row" style="align-items:center;">
						<label style="display:flex;align-items:center;gap:8px;font-weight:700;margin:0;">
							<input type="checkbox" id="pix_qrcode_flag" value="1"> Ativar QR
						</label>
						<label style="margin:0;font-weight:700;">Timeout
							<input type="number" id="pix_timeout_seg" class="form-control form-control-sm" min="30" max="600" value="120" style="width:90px;display:inline-block;margin-left:6px;">
						</label>
						<button type="button" class="btn btn-sm btn-success" id="pix_qr_salvar">Salvar PIX</button>
					</div>
				</div>

			</div>


			{{-- ===== ATALHOS F ===== --}}
			<form method="post" action="/frenteCaixa/configSave" enctype="multipart/form-data">
				@csrf
				<input type="hidden" name="editar_desconto" value="">
				<input type="hidden" name="editar_acrescimo" value="">
				<input type="hidden" name="editar_observacao" value="">
				<input type="hidden" name="setar_valor_recebido" value="">
				<input type="hidden" name="setar_leitor" value="">
				<input type="hidden" name="forma_pagamento_dinheiro" value="">
				<input type="hidden" name="forma_pagamento_debito" value="">
				<input type="hidden" name="forma_pagamento_credito" value="">
				<input type="hidden" name="forma_pagamento_pix" value="">

				<div class="cfg-card">
					<h5><i class="la la-bolt text-warning"></i> Atalhos principais</h5>
					<p class="hint">Teclas de função (F2 a F8). <strong>F1 é reservado para Ajuda do PDV</strong> e não pode ser escolhido.</p>
					<div class="cfg-grid">
						<div class="cfg-field">
							<label>Finalizar venda</label>
							<select name="finalizar" class="custom-select form-control">
								@foreach($fkeys as $val => $label)
								<option value="{{ $val }}" @if($fin === $val) selected @endif>{{ $label }}</option>
								@endforeach
							</select>
						</div>
						<div class="cfg-field">
							<label>Reiniciar venda</label>
							<select name="reiniciar" class="custom-select form-control">
								@foreach($fkeys as $val => $label)
								<option value="{{ $val }}" @if($rei === $val) selected @endif>{{ $label }}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>

				
				<div class="cfg-card">
					<h5><i class="la la-keyboard text-info"></i> Atalhos de apontamento</h5>
					<p class="hint">Teclas F1–F12 para abrir Comanda, Mesa e Delivery no PDV. Aparecem no botão.</p>
					<div class="cfg-grid">
						<div class="cfg-field">
							<label>Apontar Comanda</label>
							<select name="atalho_apontar_comanda" class="custom-select form-control">
								<option value="">— nenhum —</option>
								@foreach(['f2'=>'F2','f3'=>'F3','f4'=>'F4','f5'=>'F5','f6'=>'F6','f7'=>'F7','f8'=>'F8','f9'=>'F9','f10'=>'F10','f11'=>'F11','f12'=>'F12'] as $val => $lab)
								<option value="{{ $val }}" @if(isset($config) && ($config->atalho_apontar_comanda ?? '') === $val) selected @endif>{{ $lab }}</option>
								@endforeach
							</select>
						</div>
						<div class="cfg-field">
							<label>Apontar Mesa</label>
							<select name="atalho_apontar_mesa" class="custom-select form-control">
								<option value="">— nenhum —</option>
								@foreach(['f2'=>'F2','f3'=>'F3','f4'=>'F4','f5'=>'F5','f6'=>'F6','f7'=>'F7','f8'=>'F8','f9'=>'F9','f10'=>'F10','f11'=>'F11','f12'=>'F12'] as $val => $lab)
								<option value="{{ $val }}" @if(isset($config) && ($config->atalho_apontar_mesa ?? '') === $val) selected @endif>{{ $lab }}</option>
								@endforeach
							</select>
						</div>
						<div class="cfg-field">
							<label>Apontar Delivery</label>
							<select name="atalho_apontar_delivery" class="custom-select form-control">
								<option value="">— nenhum —</option>
								@foreach(['f2'=>'F2','f3'=>'F3','f4'=>'F4','f5'=>'F5','f6'=>'F6','f7'=>'F7','f8'=>'F8','f9'=>'F9','f10'=>'F10','f11'=>'F11','f12'=>'F12'] as $val => $lab)
								<option value="{{ $val }}" @if(isset($config) && ($config->atalho_apontar_delivery ?? '') === $val) selected @endif>{{ $lab }}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>

				<div class="cfg-card">
					<h5><i class="la la-sliders text-primary"></i> Opções do PDV</h5>
					<div class="cfg-grid">
						<div class="cfg-switch">
							<div>
								<strong style="font-size:13px;">Valor recebido automático</strong>
								<div style="font-size:11px;color:#7E8299;">Preenche o total automaticamente</div>
							</div>
<label class="cfg-toggle ok">
								<input type="checkbox" name="valor_recebido_automatico" value="1" @if(isset($config) && $config->valor_recebido_automatico) checked @endif>
								<span class="slider"></span>
							</label>
						</div>
						<div class="cfg-switch">
							<div>
								<strong style="font-size:13px;">Imprimir pedido de delivery ao faturar no PDV</strong>
								<div style="font-size:11px;color:#7E8299;">Desligado: ao faturar o delivery, não imprime o cupom</div>
							</div>
<label class="cfg-toggle ok">
								<input type="checkbox" name="imprimir_delivery_faturar" value="1" @if(!isset($config) || !isset($config->imprimir_delivery_faturar) || (int)$config->imprimir_delivery_faturar === 1) checked @endif>
								<span class="slider"></span>
							</label>
						</div>
						<div class="cfg-field">
							<label>Modelo de PDV</label>
							<select name="modelo_pdv" class="custom-select form-control">
								<option @isset($config) @if($config->modelo_pdv == 0) selected @endif @endisset value="0">Padrão</option>
								<option @isset($config) @if($config->modelo_pdv == 1) selected @endif @endisset value="1">Reduzido</option>
							</select>
						</div>
					</div>
				</div>

				
				<div class="cfg-card">
					<h5><i class="la la-th-large text-primary"></i> Modo cardápio</h5>
					<p class="hint">Ativo: exibe categorias e produtos em cards. Inativo: exibe apenas o logotipo no lugar dos produtos.</p>
					<div class="cfg-grid" style="margin-bottom:12px;">
						<div class="cfg-switch">
							<div>
								<strong style="font-size:13px;">Modo cardápio</strong>
								<div style="font-size:11px;color:#7E8299;">Cards de produtos + categorias</div>
							</div>
<label class="cfg-toggle ">
								<input type="checkbox" name="modo_cardapio" value="1" @if(!isset($config) || !isset($config->modo_cardapio) || (int)$config->modo_cardapio === 1) checked @endif>
								<span class="slider"></span>
							</label>
						</div>
						<div class="cfg-field">
							<label>Logotipo do PDV (quando cardápio desativado)</label>
							<input type="file" name="logo_pdv" class="form-control" accept="image/png,image/jpeg,image/webp,image/gif">
							<small class="text-muted d-block mt-1">
								Tamanho ideal: <strong>800×600 px</strong> (ou similar). Formatos: <strong>PNG, JPG ou WEBP</strong>. Fundo transparente (PNG) funciona melhor.
								A imagem é redimensionada para caber na área dos produtos.
							</small>
							@if(isset($config) && !empty($config->logo_pdv))
							<div class="mt-2">
								<img src="{{ $config->logo_pdv }}" alt="Logo atual" style="max-height:80px;max-width:160px;border:1px solid #E4E8F0;border-radius:8px;padding:4px;background:#fff;">
								<label class="ml-2" style="font-size:12px;"><input type="checkbox" name="remover_logo_pdv" value="1"> Remover logo</label>
							</div>
							@endif
						</div>
					</div>
				</div>

				<div class="cfg-card">
					<h5><i class="la la-print text-info"></i> Impressora térmica (QZ Tray)</h5>
					<p class="hint">Impressão direta do cupom. Requer QZ Tray instalado e aberto.</p>
					<div class="cfg-grid" style="margin-bottom:12px;">
						<div class="cfg-switch">
							<div>
								<strong style="font-size:13px;">Ativar impressão direta (QZ Tray)</strong>
							</div>
<label class="cfg-toggle ok">
								<input type="checkbox" name="qz_ativo" value="1" @if(isset($config) && !empty($config->qz_ativo)) checked @endif>
								<span class="slider"></span>
							</label>
						</div>
						<div class="cfg-field">
							<label>Tamanho do papel</label>
							<select name="impressora_modelo" class="custom-select form-control">
								@php $papel = isset($config) ? (int)$config->impressora_modelo : 80; @endphp
								<option value="80" @if($papel == 80) selected @endif>80 mm</option>
								<option value="58" @if($papel == 58) selected @endif>58 mm</option>
								<option value="50" @if($papel == 50) selected @endif>50 mm</option>
							</select>
						</div>
						<div class="cfg-field">
							<label>Modelo / marca</label>
							<select name="impressora_marca" class="custom-select form-control">
								@php $marca = isset($config) && !empty($config->impressora_marca) ? $config->impressora_marca : 'generica'; @endphp
								<option value="generica" @if($marca=='generica') selected @endif>Genérica ESC/POS</option>
								<option value="epson_tm_t20" @if($marca=='epson_tm_t20') selected @endif>Epson TM-T20</option>
								<option value="epson_tm_t82" @if($marca=='epson_tm_t82') selected @endif>Epson TM-T82</option>
								<option value="bematech_mp4200" @if($marca=='bematech_mp4200') selected @endif>Bematech MP-4200</option>
								<option value="elgin_i9" @if($marca=='elgin_i9') selected @endif>Elgin i9</option>
								<option value="daruma_dr800" @if($marca=='daruma_dr800') selected @endif>Daruma DR800</option>
								<option value="tanca_tp650" @if($marca=='tanca_tp650') selected @endif>Tanca TP-650</option>
							</select>
						</div>
						<div class="cfg-field">
							<label>Nome da impressora</label>
							<input type="text" class="form-control" name="impressora_nome" id="impressora_nome"
								value="{{ isset($config) ? ($config->impressora_nome ?? '') : '' }}" placeholder="Ex: EPSON TM-T20">
						</div>
					</div>
					<div class="cfg-note" style="margin-bottom:12px;">
						<strong>Certificado QZ Tray</strong><br>
						1. Clique em <strong>Baixar certificado</strong><br>
						2. Abra o QZ Tray → ícone na bandeja → <em>Advanced</em> → <em>Site Manager</em><br>
						3. Em <em>+</em> / importar, selecione o arquivo <code>digital-certificate.txt</code><br>
						4. Autorize o domínio deste sistema e reinicie o QZ Tray se pedir
					</div>
					<div class="cfg-actions" style="margin-top:0;">
						<a href="/qz/digital-certificate.txt" class="btn btn-light-warning" download="digital-certificate.txt">
							<i class="la la-download"></i> Baixar certificado
						</a>
						<button type="button" class="btn btn-light-danger" onclick="if(confirm('Gerar um novo certificado? O anterior deixará de valer no QZ Tray.')){ document.getElementById('form-gerar-cert-qz').submit(); }">
							<i class="la la-refresh"></i> Gerar novo certificado
						</button>
						<button type="button" class="btn btn-light-primary" onclick="pdvListarImpressorasQZ()">
							<i class="la la-search"></i> Detectar impressoras
						</button>
						<button type="button" class="btn btn-light-success" onclick="pdvTesteImpressaoQZ()">
							<i class="la la-print"></i> Testar impressão
						</button>
					</div>
					<div id="qz-printers-list" style="margin-top:10px;font-size:13px;"></div>
				</div>

				<div class="cfg-actions">
					<button type="submit" class="btn btn-success btn-lg" style="min-width:220px;">
						<i class="la la-check"></i> Salvar e voltar ao PDV
					</button>
				</div>
			</form>
<form id="form-gerar-cert-qz" method="post" action="/qz/gerar.php" style="display:none;"></form>

		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>
<script src="/js/qz-pdv.js"></script>
<script>
function pdvListarImpressorasQZ(){
	var box = document.getElementById('qz-printers-list');
	box.innerHTML = 'Conectando...';
	if(typeof QzPdv === 'undefined'){ box.innerHTML = 'qz-pdv.js não encontrado'; return; }
	QzPdv.listPrinters().then(function(list){
		if(!list || !list.length){ box.innerHTML = 'Nenhuma impressora encontrada.'; return; }
		var html = '<ul style="margin:6px 0 0 18px;">';
		list.forEach(function(name){
			html += '<li style="cursor:pointer;" onclick="document.getElementById(\'impressora_nome\').value=\''+String(name).replace(/'/g,"\\'")+'\';">'+name+'</li>';
		});
		box.innerHTML = html + '</ul>';
	}).catch(function(err){ box.innerHTML = 'Erro: '+(err && err.message ? err.message : err); });
}
function pdvTesteImpressaoQZ(){
	var nome = document.getElementById('impressora_nome').value;
	var papel = document.querySelector('[name=impressora_modelo]').value || 80;
	if(!nome){ alert('Informe a impressora.'); return; }
	QzPdv.printTest(nome, papel).then(function(){ alert('Teste enviado: '+nome); })
		.catch(function(err){ alert('Falha: '+(err && err.message ? err.message : err)); });
}
</script>

<link rel="stylesheet" href="/css/pdv_pix.css">
<script src="/js/pdv_pix.js"></script>
<script>
(function(){
	function csrf(){
		var m=document.querySelector('meta[name="csrf-token"]');
		if(m&&m.content) return m.content;
		var i=document.querySelector('input[name="_token"]');
		return i?i.value:'';
	}
	function msg(t,ok){
		var e=document.getElementById('pix-qr-status');
		if(!e) return;
		e.textContent=t;
		e.style.color=ok?'#0BB783':'#F64E60';
	}
	function load(){
		fetch('/frenteCaixa/pix/config',{credentials:'same-origin'})
			.then(function(r){return r.json();})
			.then(function(j){
				document.getElementById('pix_qrcode_flag').checked=!!parseInt(j.pix_qrcode||0,10);
				document.getElementById('pix_timeout_seg').value=parseInt(j.pix_timeout_seg||120,10);
				if(!j.mp_ok){ msg('Mercado Pago nao configurado no .env (MERCADOPAGO_ACCESS_TOKEN).', false); }
				else { msg(j.pix_qrcode ? 'QR Code PIX ativo.' : 'QR Code PIX desativado. Marque e salve para ativar.', true); }
			}).catch(function(){ msg('Nao foi possivel ler /frenteCaixa/pix/config. Confira a rota pdv_pix.php', false); });
	}
	document.addEventListener('DOMContentLoaded', function(){
		var b=document.getElementById('pix_qr_salvar');
		if(!b) return;
		load();
		b.onclick=function(){
			var fd=new FormData();
			fd.append('pix_qrcode', document.getElementById('pix_qrcode_flag').checked?'1':'0');
			fd.append('pix_timeout_seg', document.getElementById('pix_timeout_seg').value);
			fetch('/frenteCaixa/pix/config',{method:'POST',credentials:'same-origin',headers:{'X-CSRF-TOKEN':csrf()},body:fd})
				.then(function(r){return r.json();})
				.then(function(j){
					if(j.ok){ msg('Salvo. QR PIX '+(j.pix_qrcode?'ativado.':'desativado.'), true); }
					else { msg(j.erro||'Falha ao salvar', false); }
				}).catch(function(){ msg('Erro ao salvar PIX QR', false); });
		};
	});
})();
</script>

@endsection
