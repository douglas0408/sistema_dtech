<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ $config->nome_exibicao ?? 'Agendar' }}</title>
<style>
:root{--p:{{ $config->cor_primaria ?? '#2563EB' }};}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#F8FAFC;color:#0F172A;}
.wrap{max-width:480px;margin:0 auto;min-height:100vh;padding-bottom:80px;}
.banner{position:relative;height:200px;background:#0f172a;border-radius:0 0 24px 24px;overflow:hidden;}
.banner img{width:100%;height:100%;object-fit:cover;opacity:.85;}
.banner .txt{position:absolute;left:20px;right:20px;bottom:22px;color:#fff;}
.banner .txt h1{margin:0 0 6px;font-size:26px;font-weight:800;}
.banner .txt p{margin:0;font-size:14px;opacity:.9;}
.sec{padding:16px;}
.sec h2{margin:0 0 12px;font-size:15px;font-weight:800;}
.cats{display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;}
.cats a{flex:0 0 auto;text-decoration:none;padding:10px 14px;border-radius:999px;background:#fff;border:1.5px solid #E2E8F0;color:#0F172A;font-weight:700;font-size:13px;}
.cats a.on{background:var(--p);color:#fff;border-color:var(--p);}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.card{background:#fff;border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;}
.card .img{height:110px;background:#E2E8F0 center/cover no-repeat;}
.card .bd{padding:10px 12px 12px;flex:1;display:flex;flex-direction:column;}
.card .n{font-weight:800;font-size:13px;min-height:32px;margin-bottom:4px;}
.card .m{font-size:11px;color:#64748B;margin-bottom:4px;}
.card .pr{font-weight:800;font-size:15px;margin-bottom:8px;}
.btn{display:block;text-align:center;background:var(--p);color:#fff;text-decoration:none;border-radius:10px;padding:10px;font-weight:800;font-size:13px;border:0;width:100%;cursor:pointer;}
.nav{position:fixed;left:0;right:0;bottom:0;max-width:480px;margin:0 auto;background:#fff;border-top:1px solid #E2E8F0;display:flex;justify-content:space-around;padding:10px 0 14px;}
.nav a{text-decoration:none;color:#94A3B8;font-size:11px;font-weight:700;text-align:center;}
.nav a.on{color:var(--p);}
.empty{text-align:center;color:#64748B;padding:20px;font-size:14px;}
.err{background:#FEF2F2;color:#B91C1C;padding:10px 12px;margin:12px 16px;border-radius:10px;font-size:13px;}
</style>
</head>
<body>
<div class="wrap">
  <div class="banner">
    <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?w=800&q=80" alt="">
    <div class="txt">
      <h1>{{ $config->texto_banner ?? 'Agende seu horário' }}</h1>
      <p>{{ $config->subtitulo_banner ?? 'Reserve em segundos.' }}</p>
    </div>
  </div>

  @if(!empty($erro_debug))
  <div class="err">Aviso: {{ $erro_debug }}</div>
  @endif

  <div class="sec">
    <h2>Categorias</h2>
    <div class="cats">
      <a href="/agendar" class="on">Todos</a>
      @foreach(($categorias ?? []) as $c)
        <a href="/agendar/categoria/{{ $c->id }}">{{ $c->nome }}</a>
      @endforeach
    </div>
  </div>

  @if(isset($destaques) && count($destaques))
  <div class="sec">
    <h2>Destaques</h2>
    <div class="grid">
      @foreach($destaques as $s)
      <div class="card">
        <div class="img" style="background-image:url('https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=400&q=80')"></div>
        <div class="bd">
          <div class="n">{{ $s->nome }}</div>
          <div class="m">{{ $s->tempo_servico ?? 30 }} min</div>
          <div class="pr">R$ {{ number_format($s->valor ?? 0, 2, ',', '.') }}</div>
          <a class="btn" href="/agendar/servico/{{ $s->id }}">Agendar</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endif

  <div class="sec" id="servicos">
    <h2>Serviços</h2>
    @if(isset($servicos) && count($servicos))
    <div class="grid">
      @foreach($servicos as $s)
      <div class="card">
        <div class="img" style="background-image:url('https://images.unsplash.com/photo-1519415943484-9fa1878290c0?w=400&q=80')"></div>
        <div class="bd">
          <div class="n">{{ $s->nome }}</div>
          <div class="m">{{ $s->tempo_servico ?? 30 }} min</div>
          <div class="pr">R$ {{ number_format($s->valor ?? 0, 2, ',', '.') }}</div>
          <a class="btn" href="/agendar/servico/{{ $s->id }}">Agendar</a>
        </div>
      </div>
      @endforeach
    </div>
    @else
    <div class="empty">Nenhum serviço cadastrado.<br>Cadastre em <strong>/servicos</strong> no painel.</div>
    @endif
  </div>
</div>
<nav class="nav">
  <a href="/agendar" class="on">Início</a>
  <a href="/agendar#servicos">Serviços</a>
  <a href="/agendar">Agenda</a>
  <a href="tel:{{ preg_replace('/\D/','', $config->telefone ?? '') }}">Contato</a>
</nav>
</body>
</html>
