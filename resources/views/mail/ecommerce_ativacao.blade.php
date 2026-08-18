<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Ativação de conta</title></head>
<body style="font-family:Arial,sans-serif;line-height:1.5;color:#222">
  <p>Olá, <strong>{{ $nome }}</strong>!</p>
  <p>Bem-vindo(a) à <strong>{{ $empresa }}</strong>.</p>
  <p>Para ativar sua conta e fazer login na loja, clique no botão abaixo:</p>
  <p style="margin:24px 0">
    <a href="{{ $link }}" style="background:#0d9488;color:#fff;padding:12px 20px;border-radius:8px;text-decoration:none;font-weight:bold">
      Ativar minha conta
    </a>
  </p>
  <p style="font-size:13px;color:#666">Se o botão não funcionar, copie e cole este link no navegador:<br>{{ $link }}</p>
  <p style="font-size:12px;color:#999">Se você não criou esta conta, ignore este e-mail.</p>
</body>
</html>
