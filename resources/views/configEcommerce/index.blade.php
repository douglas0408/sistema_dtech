@extends('default.layout')
@section('content')
<style>
.ce-wrap{max-width:1100px;margin:0 auto}
.ce-card{background:#fff;border:1px solid #E4E8F0;border-radius:14px;box-shadow:0 4px 18px rgba(15,23,42,.05);margin-bottom:18px;overflow:hidden}
.ce-card-header{display:flex;align-items:center;gap:10px;padding:14px 18px;background:linear-gradient(135deg,#F8FAFC,#EEF2FF);border-bottom:1px solid #E4E8F0}
.ce-card-header .icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;background:#4F46E5;color:#fff}
.ce-card-header h4{margin:0;font-size:15px;font-weight:700}
.ce-card-header p{margin:0;font-size:12px;color:#64748B}
.ce-card-body{padding:18px}
.ce-label{font-size:12px;font-weight:600;color:#475569;margin-bottom:6px;display:block}
.ce-input{border:1.5px solid #E2E8F0!important;border-radius:10px!important;min-height:42px}
.ce-btn{display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:10px;font-weight:700;border:none;cursor:pointer;text-decoration:none}
.ce-btn-primary{background:#4F46E5;color:#fff}
.ce-btn-secondary{background:#E2E8F0;color:#334155}
.ce-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:768px){.ce-grid-2{grid-template-columns:1fr}}
.ec-theme-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px}
.ec-theme-card{border:2px solid #E2E8F0;border-radius:14px;padding:10px;cursor:pointer;background:#fff;transition:.15s;position:relative;user-select:none}
.ec-theme-card:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(15,23,42,.08)}
.ec-theme-card.active{border-color:#16A34A;box-shadow:0 0 0 3px rgba(22,163,74,.22)}
.ec-theme-card.active:after{content:"✓";position:absolute;top:8px;right:10px;width:22px;height:22px;background:#16A34A;color:#fff;border-radius:50%;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:center}
.pv{height:120px;border-radius:10px;overflow:hidden;border:1px solid rgba(0,0,0,.06);display:flex;flex-direction:column;margin-bottom:10px}
.pv-top{height:16px;display:flex;align-items:center;padding:0 8px;gap:4px}
.pv-top i{width:5px;height:5px;border-radius:50%;background:rgba(255,255,255,.45)}
.pv-hero{height:42px;margin:6px 8px 0;border-radius:6px;position:relative}
.pv-hero span{position:absolute;left:8px;bottom:6px;height:6px;width:40%;background:rgba(255,255,255,.85);border-radius:3px}
.pv-row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:4px;padding:8px}
.pv-card{height:28px;border-radius:4px}
.ec-theme-card strong{display:block;font-size:13px;font-weight:700}
.ec-theme-card small{color:#64748B;font-size:11px}
.ec-selected{margin-top:12px;padding:8px 12px;background:#F0FDF4;border:1px solid #BBF7D0;border-radius:8px;font-size:13px;color:#166534;font-weight:600}
</style>
@php
$cfg=$config??null;
$v=function($f,$d='')use($cfg){if(old($f)!==null)return old($f);return isset($cfg)&&$cfg?($cfg->{$f}??$d):$d;};
$temas=[
 ['id'=>'minimal','nome'=>'Minimal Premium','desc'=>'Limpo e sofisticado','bg'=>'#f8fafc','head'=>'#fff','top'=>'#0f172a','hero'=>'#0d9488','card'=>'#e2e8f0','primary'=>'#0d9488'],
 ['id'=>'marketplace','nome'=>'Soft Marketplace','desc'=>'Estilo app','bg'=>'#eef2ff','head'=>'#fff','top'=>'#312e81','hero'=>'#4f46e5','card'=>'#c7d2fe','primary'=>'#4f46e5'],
 ['id'=>'luxury','nome'=>'Dark Luxury','desc'=>'Premium escuro','bg'=>'#0b0f14','head'=>'#0b0f14','top'=>'#05070a','hero'=>'#d4a017','card'=>'#2a3340','primary'=>'#d4a017'],
 ['id'=>'varejo','nome'=>'Varejo Colorido','desc'=>'Ofertas','bg'=>'#fff7ed','head'=>'#fff','top'=>'#c2410c','hero'=>'#ea580c','card'=>'#fed7aa','primary'=>'#ea580c'],
 ['id'=>'natural','nome'=>'Natural Orgânico','desc'=>'Lifestyle','bg'=>'#faf7f2','head'=>'#faf7f2','top'=>'#3f4a3c','hero'=>'#5f7a5f','card'=>'#e7e0d4','primary'=>'#5f7a5f'],
 ['id'=>'papelaria','nome'=>'Papelaria & Lembranças','desc'=>'Presentes','bg'=>'#fff5f7','head'=>'#fff5f7','top'=>'#5c3a45','hero'=>'#db6b8a','card'=>'#f9d0db','primary'=>'#db6b8a'],
 ['id'=>'feminina','nome'=>'Moda Feminina','desc'=>'Boutique','bg'=>'#fdf8f6','head'=>'#fdf8f6','top'=>'#4a3a35','hero'=>'#c48b7c','card'=>'#edd9d1','primary'=>'#c48b7c'],
 ['id'=>'masculina','nome'=>'Moda Masculina','desc'=>'Menswear','bg'=>'#0f172a','head'=>'#0f172a','top'=>'#020617','hero'=>'#c9a227','card'=>'#334155','primary'=>'#c9a227'],
 ['id'=>'esportes','nome'=>'Esportes','desc'=>'Performance','bg'=>'#0a0a0a','head'=>'#0a0a0a','top'=>'#000','hero'=>'#a3e635','card'=>'#262626','primary'=>'#a3e635'],
 ['id'=>'ferragens','nome'=>'Ferragens & Construção','desc'=>'Industrial','bg'=>'#f1f5f9','head'=>'#1e293b','top'=>'#0f172a','hero'=>'#ea580c','card'=>'#cbd5e1','primary'=>'#ea580c'],
];
$atual=$v('tema_ecommerce','minimal');
if(in_array($atual,['ecommerce','']))$atual='minimal';
if($atual==='ecommerce_one_tech')$atual='marketplace';
$nomeAtual='Minimal Premium';
foreach($temas as $tm){if($tm['id']===$atual){$nomeAtual=$tm['nome'];break;}}
@endphp
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container ce-wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px">
    <div><h2 style="margin:0;font-weight:800">Configuração do Ecommerce</h2>
    <span style="color:#64748B;font-size:13px">Dados da loja, pagamentos e temas profissionais</span></div>
    @if($cfg)<a href="/configEcommerce/verSite" class="ce-btn ce-btn-secondary" target="_blank">Ver loja</a>@endif
  </div>
  <form method="post" action="/configEcommerce/save" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $cfg->id ?? 0 }}">
    <input type="hidden" name="tema_ecommerce" id="tema_ecommerce" value="{{ $atual }}">

    <div class="ce-card">
      <div class="ce-card-header"><div class="icon"><i class="la la-store"></i></div><div><h4>Identidade</h4><p>Nome e contato</p></div></div>
      <div class="ce-card-body">
        <div class="ce-grid-2">
          <div><label class="ce-label">Nome *</label><input class="form-control ce-input" name="nome" value="{{ $v('nome') }}"></div>
          <div><label class="ce-label">E-mail *</label><input class="form-control ce-input" name="email" value="{{ $v('email') }}"></div>
          <div><label class="ce-label">Telefone *</label><input class="form-control ce-input" name="telefone" value="{{ $v('telefone') }}"></div>
          <div><label class="ce-label">Funcionamento</label><input class="form-control ce-input" name="funcionamento" value="{{ $v('funcionamento') }}"></div>
        </div>
        <div class="ce-grid-2" style="margin-top:12px">
          <div><label class="ce-label">Logo</label><input type="file" name="file" class="form-control ce-input" accept="image/*"></div>
          <div><label class="ce-label">Cor principal (opcional)</label><input type="color" name="cor_principal" value="{{ $v('cor_principal','#0d9488') }}" style="max-width:80px;height:42px"></div>
        </div>
      </div>
    </div>

    <div class="ce-card">
      <div class="ce-card-header"><div class="icon" style="background:#0EA5E9"><i class="la la-map-marker"></i></div><div><h4>Endereço</h4><p>Informe o CEP para preencher automaticamente (ViaCEP)</p></div></div>
      <div class="ce-card-body">
        <div class="ce-grid-2">
          <div>
            <label class="ce-label">CEP *</label>
            <div style="display:flex;gap:8px;align-items:stretch">
              <input class="form-control ce-input" name="cep" id="cep" value="{{ $v('cep') }}" maxlength="9" inputmode="numeric" placeholder="00000-000" autocomplete="postal-code" required>
              <button type="button" class="ce-btn ce-btn-secondary" id="btnBuscarCep" style="white-space:nowrap">Buscar CEP</button>
            </div>
            <div id="cepStatus" style="font-size:12px;min-height:18px;margin-top:4px;color:#64748B"></div>
          </div>
          <div><label class="ce-label">Número *</label><input class="form-control ce-input" name="numero" id="numero" value="{{ $v('numero') }}" required></div>
          <div><label class="ce-label">Rua *</label><input class="form-control ce-input" name="rua" id="rua" value="{{ $v('rua') }}" required></div>
          <div><label class="ce-label">Bairro *</label><input class="form-control ce-input" name="bairro" id="bairro" value="{{ $v('bairro') }}" required></div>
          <div><label class="ce-label">Cidade *</label><input class="form-control ce-input" name="cidade" id="cidade" value="{{ $v('cidade') }}" required></div>
          <div><label class="ce-label">UF *</label><input class="form-control ce-input" name="uf" id="uf" value="{{ $v('uf') }}" maxlength="2" style="text-transform:uppercase" required></div>
        </div>
        <div class="ce-grid-2" style="margin-top:12px">
          <div><label class="ce-label">Latitude</label><input class="form-control ce-input" name="latitude" value="{{ $v('latitude') }}"></div>
          <div><label class="ce-label">Longitude</label><input class="form-control ce-input" name="longitude" value="{{ $v('longitude') }}"></div>
        </div>
        <div style="margin-top:12px"><label class="ce-label">Frete grátis a partir de (R$)</label><input class="form-control ce-input" name="frete_gratis_valor" value="{{ $v('frete_gratis_valor','0') }}"></div>
        <div style="margin-top:12px"><label class="ce-label">Iframe maps (src)</label><textarea class="form-control ce-input" name="src_mapa" rows="2">{{ $v('src_mapa') }}</textarea></div>
        <div style="margin-top:12px"><label class="ce-label">Google API</label><input class="form-control ce-input" name="google_api" value="{{ $v('google_api') }}"></div>
      </div>
    </div>

    <div class="ce-card">
      <div class="ce-card-header"><div class="icon" style="background:#EC4899"><i class="la la-share-alt"></i></div><div><h4>Redes</h4><p>Links do rodapé</p></div></div>
      <div class="ce-card-body ce-grid-2">
        <div><label class="ce-label">Facebook</label><input class="form-control ce-input" name="link_facebook" value="{{ $v('link_facebook') }}"></div>
        <div><label class="ce-label">Instagram</label><input class="form-control ce-input" name="link_instagram" value="{{ $v('link_instagram') }}"></div>
        <div><label class="ce-label">Twitter/X</label><input class="form-control ce-input" name="link_twiter" value="{{ $v('link_twiter') }}"></div>
      </div>
    </div>

    <div class="ce-card">
      <div class="ce-card-header"><div class="icon" style="background:#10B981"><i class="la la-credit-card"></i></div><div><h4>Mercado Pago</h4><p>Cartão e PIX na loja</p></div></div>
      <div class="ce-card-body ce-grid-2">
        <div><label class="ce-label">Public Key</label><input class="form-control ce-input" name="mercadopago_public_key" value="{{ $v('mercadopago_public_key') }}"></div>
        <div><label class="ce-label">Access Token</label><input class="form-control ce-input" name="mercadopago_access_token" value="{{ $v('mercadopago_access_token') }}"></div>
      </div>
    </div>

    <div class="ce-card">
      <div class="ce-card-header"><div class="icon" style="background:#F59E0B"><i class="la la-paint-brush"></i></div><div><h4>Temas profissionais</h4><p>Clique para selecionar — a prévia reflete a estrutura real do tema</p></div></div>
      <div class="ce-card-body">
        <div class="ec-theme-grid">
        @foreach($temas as $tm)
          <div class="ec-theme-card {{ $atual===$tm['id']?'active':'' }}" data-tema="{{ $tm['id'] }}" data-nome="{{ $tm['nome'] }}" onclick="selectEcTheme('{{ $tm['id'] }}', this)">
            <div class="pv" style="background:{{ $tm['bg'] }}">
              <div class="pv-top" style="background:{{ $tm['top'] }}"><i></i><i></i><i></i></div>
              <div class="pv-hero" style="background:linear-gradient(105deg,{{ $tm['head'] }},{{ $tm['hero'] }})"><span></span></div>
              <div class="pv-row">
                <div class="pv-card" style="background:{{ $tm['card'] }}"></div>
                <div class="pv-card" style="background:{{ $tm['card'] }}"></div>
                <div class="pv-card" style="background:{{ $tm['primary'] }};opacity:.85"></div>
              </div>
            </div>
            <strong>{{ $tm['nome'] }}</strong>
            <small>{{ $tm['desc'] }}</small>
          </div>
        @endforeach
        </div>
        <div class="ec-selected">Tema selecionado: <span id="ec-selected-name">{{ $nomeAtual }}</span></div>
      </div>
    </div>


    <div class="ce-card">
      <div class="ce-card-header"><div class="icon" style="background:#059669"><i class="la la-truck"></i></div><div><h4>Frete e Correios</h4><p>Frete fixo e/ou API oficial dos Correios (contrato + token)</p></div></div>
      <div class="ce-card-body">
        <div class="ce-grid-2">
          <div>
            <label class="ce-label">Modo de frete *</label>
            <select class="form-control ce-input" name="modo_frete" id="modo_frete">
              <option value="fixo" {{ $v('modo_frete','fixo')==='fixo'?'selected':'' }}>Frete fixo</option>
              <option value="correios_api" {{ $v('modo_frete')==='correios_api'?'selected':'' }}>API Correios (contrato/token)</option>
            </select>
            <small style="color:#64748B;font-size:11px">Frete grátis por valor do pedido continua valendo nos dois modos.</small>
          </div>
          <div>
            <label class="ce-label">Frete grátis a partir de (R$)</label>
            <input class="form-control ce-input money" name="frete_gratis_valor" value="{{ $v('frete_gratis_valor') }}">
          </div>
        </div>

        <h5 style="margin:18px 0 8px;font-size:13px;font-weight:700;color:#0f172a">Valores de frete fixo</h5>
        <div class="ce-grid-2">
          <div>
            <label class="ce-label">PAC / padrão — valor (R$)</label>
            <input class="form-control ce-input money" name="frete_fixo_valor" value="{{ $v('frete_fixo_valor') }}">
          </div>
          <div>
            <label class="ce-label">PAC / padrão — prazo (dias)</label>
            <input class="form-control ce-input" type="number" min="1" name="frete_fixo_prazo" value="{{ $v('frete_fixo_prazo', 7) }}">
          </div>
          <div>
            <label class="ce-label">SEDEX — valor (R$)</label>
            <input class="form-control ce-input money" name="frete_fixo_sedex_valor" value="{{ $v('frete_fixo_sedex_valor') }}">
          </div>
          <div>
            <label class="ce-label">SEDEX — prazo (dias)</label>
            <input class="form-control ce-input" type="number" min="1" name="frete_fixo_sedex_prazo" value="{{ $v('frete_fixo_sedex_prazo', 3) }}">
          </div>
        </div>

        <p style="margin:12px 0"><a href="/ecommerceTransportadora" class="ce-btn ce-btn-secondary" style="text-decoration:none">Gerenciar transportadoras alternativas</a></p>
        <h5 style="margin:18px 0 8px;font-size:13px;font-weight:700;color:#0f172a">API oficial Correios</h5>
        <p style="font-size:12px;color:#64748B;margin:0 0 10px">Gere o código de acesso em <strong>cws.correios.com.br</strong> (Gestão de acesso a APIs). Token é obtido automaticamente pelo sistema.</p>
        <div class="ce-grid-2">
          <div>
            <label class="ce-label">Usuário Meu Correios</label>
            <input class="form-control ce-input" name="correios_usuario" value="{{ $v('correios_usuario') }}" autocomplete="off">
          </div>
          <div>
            <label class="ce-label">Código de acesso (API)</label>
            <input class="form-control ce-input" name="correios_codigo_acesso" value="{{ $v('correios_codigo_acesso') }}" autocomplete="off">
          </div>
          <div>
            <label class="ce-label">Cartão de postagem</label>
            <input class="form-control ce-input" name="correios_cartao_postagem" value="{{ $v('correios_cartao_postagem') }}">
          </div>
          <div>
            <label class="ce-label">Nº contrato (opcional)</label>
            <input class="form-control ce-input" name="correios_contrato" value="{{ $v('correios_contrato') }}">
          </div>
          <div>
            <label class="ce-label">Código serviço PAC</label>
            <input class="form-control ce-input" name="correios_servico_pac" value="{{ $v('correios_servico_pac', '03298') }}" placeholder="03298">
          </div>
          <div>
            <label class="ce-label">Código serviço SEDEX</label>
            <input class="form-control ce-input" name="correios_servico_sedex" value="{{ $v('correios_servico_sedex', '03220') }}" placeholder="03220">
          </div>
          <div>
            <label class="ce-label">Ambiente</label>
            <select class="form-control ce-input" name="correios_ambiente">
              <option value="producao" {{ $v('correios_ambiente','producao')==='producao'?'selected':'' }}>Produção</option>
              <option value="homologacao" {{ $v('correios_ambiente')==='homologacao'?'selected':'' }}>Homologação</option>
            </select>
          </div>
        </div>
      </div>
    </div>
    <div class="ce-card">
      <div class="ce-card-header"><div class="icon" style="background:#64748B"><i class="la la-file-text"></i></div><div><h4>Política de privacidade</h4><p>Opcional</p></div></div>
      <div class="ce-card-body"><textarea class="form-control ce-input" name="politica_privacidade" rows="4">{{ $v('politica_privacidade') }}</textarea></div>
    </div>

    <div class="ce-card" style="margin-bottom:40px">
      <div style="display:flex;gap:10px;flex-wrap:wrap;padding:16px 18px">
        <a href="/graficos" class="ce-btn ce-btn-secondary">Voltar</a>
        <button type="submit" class="ce-btn ce-btn-primary">Salvar configuração</button>
      </div>
    </div>
  </form>
</div></div>
@endsection
@section('javascript')
<script>
function selectEcTheme(id, el){
  document.querySelectorAll('.ec-theme-card').forEach(function(c){c.classList.remove('active')});
  if(el){el.classList.add('active');var n=el.getAttribute('data-nome');var s=document.getElementById('ec-selected-name');if(s)s.textContent=n;}
  var i=document.getElementById('tema_ecommerce'); if(i) i.value=id;
}

(function(){
  function maskCep(v){
    v = (v || '').replace(/\D/g, '').slice(0, 8);
    if (v.length > 5) v = v.slice(0, 5) + '-' + v.slice(5);
    return v;
  }
  function setStatus(msg, ok){
    var el = document.getElementById('cepStatus');
    if (!el) return;
    el.textContent = msg || '';
    el.style.color = ok === true ? '#047857' : (ok === false ? '#b91c1c' : '#64748B');
  }
  function buscarCep(){
    var cepInput = document.getElementById('cep');
    if (!cepInput) return;
    var cep = (cepInput.value || '').replace(/\D/g, '');
    if (cep.length !== 8) {
      setStatus('Informe um CEP com 8 dígitos.', false);
      return;
    }
    setStatus('Buscando CEP...', null);
    fetch('https://viacep.com.br/ws/' + cep + '/json/')
      .then(function(r){ return r.json(); })
      .then(function(data){
        if (!data || data.erro) {
          setStatus('CEP não encontrado. Preencha o endereço manualmente.', false);
          return;
        }
        var rua = document.getElementById('rua');
        var bairro = document.getElementById('bairro');
        var cidade = document.getElementById('cidade');
        var uf = document.getElementById('uf');
        if (rua && data.logradouro) rua.value = data.logradouro;
        if (bairro && data.bairro) bairro.value = data.bairro;
        if (cidade && data.localidade) cidade.value = data.localidade;
        if (uf && data.uf) uf.value = data.uf;
        setStatus('Endereço preenchido pelo CEP.', true);
        var numero = document.getElementById('numero');
        if (numero) numero.focus();
      })
      .catch(function(){
        setStatus('Não foi possível consultar o CEP. Preencha manualmente.', false);
      });
  }
  var cepInput = document.getElementById('cep');
  if (cepInput) {
    cepInput.value = maskCep(cepInput.value);
    cepInput.addEventListener('input', function(){
      this.value = maskCep(this.value);
      if ((this.value.replace(/\D/g, '').length) === 8) buscarCep();
    });
  }
  var btn = document.getElementById('btnBuscarCep');
  if (btn) btn.addEventListener('click', buscarCep);
})();
</script>
@endsection
