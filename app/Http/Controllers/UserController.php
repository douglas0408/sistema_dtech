<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\ConfigNota;

class UserController extends Controller
{

  public function newAccess(){
    // Já autenticado no painel: não pedir login de novo
    if(session('user_logged')){
      $rota = getenv('ROTA_INICIAL') ?: env('ROTA_INICIAL', 'graficos');
      $rota = ltrim((string)$rota, '/');
      if($rota === '' || $rota === 'login'){
        $rota = 'graficos';
      }
      return redirect('/' . $rota);
    }
    return view('login/access_2');
  }

  public function request(Request $request){

    $login = $request->input('login');
    $senha = $request->input('senha');
    $lembrar = $request->input('lembrar') ? true : false;

    $user = new Usuario();

    $usr = $user
    ->where('login', $login)
    ->where('senha', md5($senha))
    ->first();

    if($usr != null){

      if($usr->ativo == 0){
        session()->flash('mensagem_login', 'Usuário desativado');
        return redirect('/login');
      }

      $config = ConfigNota::first();
      $ambiente = 'Não configurado';
      if($config != null){
        $ambiente = $config->ambiente == 1 ? 'Produção' : 'Homologação';
      }

      $session = [
        'id' => $usr->id,
        'nome' => $usr->nome,
        'adm' => $usr->adm,
        'ambiente' => $ambiente,
        'delivery' => (getenv("DELIVERY") == 1 || getenv("DELIVERY_MERCADO") == 1) ? true : false,
        'acesso_cliente' => $usr->acesso_cliente,
        'acesso_fornecedor' => $usr->acesso_fornecedor,
        'acesso_produto' => $usr->acesso_produto,
        'acesso_financeiro' => $usr->acesso_financeiro,
        'acesso_caixa' => $usr->acesso_caixa,
        'acesso_estoque' => $usr->acesso_estoque,
        'acesso_compra' => $usr->acesso_compra,
        'acesso_fiscal' => $usr->acesso_fiscal,
      ];

      // Evita fixação de sessão e grava de forma explícita
      try { $request->session()->regenerate(); } catch (\Throwable $e) {}
      session(['user_logged' => $session]);
      try { $request->session()->save(); } catch (\Throwable $e) {}

      // Lembrar-me: estende cookie da sessão (dias)
      if($lembrar){
        try {
          $minutos = (int) (env('SESSION_REMEMBER_LIFETIME', 10080)); // 7 dias padrão
          if($minutos < 120) $minutos = 10080;
          config(['session.lifetime' => $minutos]);
          // regrava para aplicar lifetime quando possível
          session(['user_logged' => $session]);
          $request->session()->save();
        } catch (\Throwable $e) {}
      }

      $rota = getenv('ROTA_INICIAL') ?: env('ROTA_INICIAL', 'graficos');
      $rota = ltrim((string)$rota, '/');
      if($rota === '' || $rota === 'login'){
        $rota = 'graficos';
      }
      return redirect('/' . $rota);
    }else{
      if(function_exists('__set')){
        try { __set($request); } catch (\Throwable $e) {}
      }
      session()->flash('mensagem_login', 'Credencial(s) incorreta(s)!');
      return redirect('/login');
    }
  }

  public function logoff(){
    session()->forget('user_logged');
    try { session()->invalidate(); } catch (\Throwable $e) {}
    try { session()->regenerateToken(); } catch (\Throwable $e) {}
    session()->flash('mensagem_login', 'Logoff realizado.');
    return redirect("/login");
  }

}
