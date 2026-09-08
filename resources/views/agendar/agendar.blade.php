<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Agendar</title>
<style>
:root{--p:{{ $config->cor_primaria ?? '#2563EB' }};}
body{margin:0;font-family:system-ui,sans-serif;background:#F8FAFC}
.wrap{max-width:480px;margin:0 auto;padding:16px}
input,select,textarea{width:100%;padding:12px;border:1.5px solid #E2E8F0;border-radius:12px;margin:6px 0 12px;font-size:15px}
.btn{background:var(--p);color:#fff;border:0;width:100%;padding:14px;border-radius:12px;font-weight:800;font-size:15px}
.slots{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px}
.slots label{border:1.5px solid #E2E8F0;border-radius:10px;padding:8px 12px;background:#fff;font-weight:700}
.slots input{display:none;width:auto;margin:0}
.err{background:#FEF2F2;color:#B91C1C;padding:10px;border-radius:10px;margin-bottom:12px}
</style></head><body>
<div class="wrap">
<a href="/agendar" style="text-decoration:none;color:#0F172A">← Voltar</a>
<h1 style="font-size:18px">{{ $servico->nome }}</h1>
<p>{{ $servico->tempo_servico ?? 30 }} min · R$ {{ number_format($servico->valor ?? 0, 2, ',', '.') }}</p>
@if(session('erro'))<div class="err">{{ session('erro') }}</div>@endif
<form method="post" action="/agendar/confirmar">
@csrf
<input type="hidden" name="servico_id" value="{{ $servico->id }}">
<label>Data</label>
<select name="data" required>
@foreach(($dias ?? []) as $d)
<option value="{{ $d }}">{{ \Carbon\Carbon::parse($d)->format('d/m/Y') }}</option>
@endforeach
</select>
<label>Horário</label>
<div class="slots">
@foreach(($horarios ?? []) as $h)
<label><input type="radio" name="hora" value="{{ $h }}" required> {{ $h }}</label>
@endforeach
</div>
<label>Nome</label>
<input type="text" name="nome" required placeholder="Seu nome">
<label>Telefone</label>
<input type="tel" name="telefone" required placeholder="(00) 00000-0000">
<label>E-mail (opcional)</label>
<input type="email" name="email">
<label>Observação</label>
<textarea name="observacao" rows="2"></textarea>
<button class="btn" type="submit">Confirmar agendamento</button>
</form>
</div></body></html>
