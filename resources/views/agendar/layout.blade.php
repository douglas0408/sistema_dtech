<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ isset($config) && $config ? ($config->nome_exibicao ?: 'Agendar') : 'Agendar' }}</title>
<link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
<style>
:root{--ag-primary:{{ (isset($config) && $config && !empty($config->cor_primaria)) ? $config->cor_primaria : '#2563EB' }};--ag-bg:#F8FAFC;--ag-text:#0F172A;--ag-muted:#64748B;}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:var(--ag-bg);color:var(--ag-text);}
.ag-wrap{max-width:480px;margin:0 auto;min-height:100vh;padding-bottom:72px;background:var(--ag-bg);}
.ag-banner{position:relative;height:200px;overflow:hidden;border-radius:0 0 24px 24px;background:#0f172a;}
.ag-banner .slide{position:absolute;inset:0;opacity:0;transition:opacity .5s;background-size:cover;background-position:center;}
.ag-banner .slide.active{opacity:1;}
.ag-banner .overlay{position:absolute;inset:0;background:linear-gradient(180deg,rgba(15,23,42,.2),rgba(15,23,42,.8));}
.ag-banner .txt{position:absolute;left:20px;right:20px;bottom:22px;color:#fff;z-index:2;}
.ag-banner .txt h1{margin:0 0 6px;font-size:26px;font-weight:800;line-height:1.15;}
.ag-banner .txt p{margin:0;font-size:14px;opacity:.92;}
.ag-dots{position:absolute;bottom:10px;left:0;right:0;display:flex;justify-content:center;gap:6px;z-index:3;}
.ag-dots span{width:7px;height:7px;border-radius:50%;background:rgba(255,255,255,.4);}
.ag-dots span.on{background:#fff;width:16px;border-radius:6px;}
.ag-section{padding:16px 16px 0;}
.ag-section h2{margin:0 0 12px;font-size:15px;font-weight:800;}
.ag-cats{display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;}
.ag-cats a{flex:0 0 auto;text-decoration:none;padding:10px 14px;border-radius:999px;background:#fff;border:1.5px solid #E2E8F0;color:var(--ag-text);font-weight:700;font-size:13px;white-space:nowrap;}
.ag-cats a.active{background:var(--ag-primary);color:#fff;border-color:var(--ag-primary);}
.ag-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.ag-card{background:#fff;border-radius:16px;border:1px solid #E2E8F0;overflow:hidden;box-shadow:0 4px 14px rgba(15,23,42,.04);display:flex;flex-direction:column;}
.ag-card .img{height:110px;background:#E2E8F0 center/cover no-repeat;}
.ag-card .body{padding:10px 12px 12px;flex:1;display:flex;flex-direction:column;}
.ag-card .name{font-weight:800;font-size:13px;line-height:1.25;margin:0 0 6px;min-height:32px;}
.ag-card .meta{font-size:11px;color:var(--ag-muted);margin-bottom:4px;}
.ag-card .price{font-weight:800;font-size:15px;margin:0 0 8px;}
.ag-btn{display:block;text-align:center;background:var(--ag-primary);color:#fff!important;text-decoration:none;border:none;border-radius:10px;padding:10px 12px;font-weight:800;font-size:13px;cursor:pointer;width:100%;}
.ag-nav{position:fixed;left:0;right:0;bottom:0;max-width:480px;margin:0 auto;background:#fff;border-top:1px solid #E2E8F0;display:flex;justify-content:space-around;padding:8px 0 12px;z-index:50;}
.ag-nav a{text-decoration:none;color:#94A3B8;font-size:10px;font-weight:700;display:flex;flex-direction:column;align-items:center;gap:2px;}
.ag-nav a i{font-size:20px;}
.ag-nav a.active{color:var(--ag-primary);}
.ag-top{display:flex;align-items:center;gap:10px;padding:12px 16px;}
.ag-top a{color:var(--ag-text);text-decoration:none;font-size:22px;}
.ag-top h1{margin:0;font-size:17px;font-weight:800;}
.ag-slots{display:flex;flex-wrap:wrap;gap:8px;}
.ag-slots label{border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;font-weight:700;font-size:13px;cursor:pointer;background:#fff;}
.ag-slots input{display:none;}
.ag-slots label:has(input:checked){background:var(--ag-primary);color:#fff;border-color:var(--ag-primary);}
.ag-form input,.ag-form textarea,.ag-form select{width:100%;border:1.5px solid #E2E8F0;border-radius:12px;padding:12px;font-size:15px;margin-bottom:10px;}
.ag-alert{background:#FEF2F2;color:#B91C1C;padding:10px 12px;border-radius:10px;margin:12px 16px;font-weight:600;font-size:13px;}
.ag-ok{background:#ECFDF5;color:#047857;padding:16px;border-radius:14px;margin:16px;text-align:center;}
.ag-empty{padding:24px 16px;text-align:center;color:var(--ag-muted);font-size:14px;}
</style>
</head>
<body>
<div class="ag-wrap">
@yield('content')
</div>
<nav class="ag-nav">
  <a href="/agendar" class="@if(isset($nav) && $nav==='home') active @elseif(!isset($nav)) active @endif"><i class="la la-home"></i>Início</a>
  <a href="/agendar#servicos"><i class="la la-th-large"></i>Serviços</a>
  <a href="/agendar"><i class="la la-calendar"></i>Agenda</a>
  <a href="tel:{{ isset($config) && $config ? preg_replace('/\D/','', $config->telefone ?? '') : '' }}"><i class="la la-phone"></i>Contato</a>
</nav>
@yield('scripts')
</body>
</html>
