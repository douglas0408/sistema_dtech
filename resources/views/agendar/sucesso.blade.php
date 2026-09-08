<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Confirmado</title>
<style>body{margin:0;font-family:system-ui,sans-serif;background:#F8FAFC}.box{max-width:480px;margin:40px auto;padding:24px;background:#ECFDF5;border-radius:16px;text-align:center;color:#047857}
a{display:inline-block;margin-top:16px;background:#2563EB;color:#fff;text-decoration:none;padding:12px 20px;border-radius:10px;font-weight:800}</style>
</head><body>
<div class="box">
<div style="font-size:40px">✓</div>
<h1>Agendamento recebido!</h1>
<p>Número #{{ $agendamento->id ?? '-' }}</p>
@if($agendamento)
<p>{{ \Carbon\Carbon::parse($agendamento->data)->format('d/m/Y') }} às {{ substr($agendamento->inicio,0,5) }}</p>
@endif
<a href="/agendar">Voltar ao início</a>
</div></body></html>
