<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $categoria->nome ?? 'Serviços' }}</title>
<style>
:root{--p:{{ $config->cor_primaria ?? '#2563EB' }};}
body{margin:0;font-family:system-ui,sans-serif;background:#F8FAFC}
.wrap{max-width:480px;margin:0 auto;padding:16px}
.top{display:flex;align-items:center;gap:10px;margin-bottom:12px}
.top a{text-decoration:none;color:#0F172A;font-size:22px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.card{background:#fff;border:1px solid #E2E8F0;border-radius:16px;padding:12px}
.btn{display:block;text-align:center;background:var(--p);color:#fff;text-decoration:none;border-radius:10px;padding:10px;font-weight:800;margin-top:8px}
</style></head><body>
<div class="wrap">
<div class="top"><a href="/agendar">←</a><h1 style="margin:0;font-size:18px">{{ $categoria->nome ?? 'Serviços' }}</h1></div>
<div class="grid">
@forelse(($servicos ?? []) as $s)
<div class="card">
<strong>{{ $s->nome }}</strong>
<div style="font-size:13px;color:#64748B">{{ $s->tempo_servico ?? 30 }} min</div>
<div style="font-weight:800;margin:6px 0">R$ {{ number_format($s->valor ?? 0, 2, ',', '.') }}</div>
<a class="btn" href="/agendar/servico/{{ $s->id }}">Agendar</a>
</div>
@empty
<p>Nenhum serviço nesta categoria.</p>
@endforelse
</div></div></body></html>
