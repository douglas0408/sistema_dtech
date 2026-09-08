<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PedidoAutoatendimento;
use App\Models\ConfigAutoatendimento;

class AutoatendimentoPagamentoController extends Controller
{
	public function tela(){
		$comanda = session('comanda');
		if(!is_array($comanda) || empty($comanda['comanda'])){
			return redirect('/atendimento');
		}
		$pedido = !empty($comanda['pedido_id']) ? PedidoAutoatendimento::find($comanda['pedido_id']) : null;
		if(!$pedido){
			$pedido = PedidoAutoatendimento::where('comanda', (string)$comanda['comanda'])->first();
		}
		if(!$pedido){
			session()->flash('message_erro', 'Pedido nao encontrado');
			return redirect('/atendimento');
		}
		$pedido->load(['itens.produto']);
		$cfg = ConfigAutoatendimento::atual();
		$total = method_exists($pedido, 'somaItems') ? $pedido->somaItems() : 0;
		$tto = (int)($cfg->pix_timeout_seg ?? 120);
		if($tto < 30) $tto = 120;
		return view('auto_atendimento/pagamento')
			->with('title', 'Pagamento')
			->with('pedido', $pedido)
			->with('autoConfig', $cfg)
			->with('pixTimeout', $tto)
			->with('total', $total)
			->with('tela_inicio', false)
			->with('aaPausaInatividade', true)
			->with('config', null);
	}

	public function confirmar(Request $request){
		$forma = strtolower(trim((string)$request->input('forma', '')));
		$cfg = ConfigAutoatendimento::atual();
		$ok = [
			'dinheiro' => (int)($cfg->paga_dinheiro ?? 1),
			'cartao' => (int)($cfg->paga_cartao ?? 1),
			'pix' => (int)($cfg->paga_pix ?? 1),
		];
		if($forma === 'pix' && empty($ok['pix'])) $forma = '';
		if($forma === 'dinheiro' && empty($ok['dinheiro'])) $forma = '';
		if($forma === 'cartao' && empty($ok['cartao'])) $forma = '';
		if($forma === ''){
			return redirect('/atendimento/pagamento')->with('message_erro', 'Escolha uma forma de pagamento.');
		}
		if($forma === 'pix' && (int)($cfg->pix_qrcode ?? 0) === 1){
			return redirect('/atendimento/pagamento')->with('message_erro', 'Conclua o PIX pelo QR Code.');
		}
		session(['aa_pagamento_ok' => ['forma' => $forma, 'pix_id' => $request->input('pix_id')]]);
		return redirect('/atendimento/finalizar');
	}

	public function pixCriar(Request $request){
		$cfg = ConfigAutoatendimento::atual();
		if(!(int)($cfg->paga_pix ?? 0) || !(int)($cfg->pix_qrcode ?? 0)){
			return response()->json(['erro' => 'PIX QR nao habilitado'], 400);
		}
		$token = $this->token();
		if($token === ''){
			return response()->json(['erro' => 'MERCADOPAGO_ACCESS_TOKEN vazio no .env'], 400);
		}
		$comanda = session('comanda');
		$pedido = !empty($comanda['pedido_id']) ? PedidoAutoatendimento::find($comanda['pedido_id']) : null;
		$valor = $pedido && method_exists($pedido,'somaItems') ? (float)$pedido->somaItems() : (float)$request->input('valor', 0);
		if($valor < 0.01){
			return response()->json(['erro' => 'Valor invalido'], 422);
		}
		$payload = [
			'transaction_amount' => round($valor, 2),
			'description' => 'Autoatendimento',
			'payment_method_id' => 'pix',
			'payer' => [
				'email' => $this->emailPagador(),
				'first_name' => 'Cliente',
				'last_name' => 'Totem',
			],
		];
		$res = $this->mp('POST', '/v1/payments', $payload, $token);
		if(empty($res['id'])){
			return response()->json(['erro' => $res['erro'] ?? 'Falha PIX'], 400);
		}
		$poi = $res['point_of_interaction']['transaction_data'] ?? [];
		return response()->json([
			'ok' => true,
			'payment_id' => $res['id'],
			'qr_code' => $poi['qr_code'] ?? '',
			'qr_code_base64' => $poi['qr_code_base64'] ?? '',
			'valor' => round($valor, 2),
		]);
	}

	public function pixStatus($id){
		$token = $this->token();
		if($token === '') return response()->json(['erro' => 'token'], 400);
		$res = $this->mp('GET', '/v1/payments/'.$id, null, $token);
		$st = $res['status'] ?? '';
		if($st === 'approved'){
			session(['aa_pagamento_ok' => ['forma' => 'pix', 'pix_id' => $id]]);
		}
		return response()->json(['ok' => true, 'status' => $st, 'approved' => $st === 'approved']);
	}

	private function emailPagador(){
		$cands = [
			$this->lerEnv('MAIL_FROM_ADDRESS'),
			$this->lerEnv('MERCADOPAGO_PAYER_EMAIL'),
			'pdv@dtechinformatica.com.br',
		];
		foreach($cands as $e){
			$e = trim((string)$e);
			if($e !== '' && filter_var($e, FILTER_VALIDATE_EMAIL)) return $e;
		}
		return 'pdv@dtechinformatica.com.br';
	}

	private function token(){
		foreach(['MERCADOPAGO_ACCESS_TOKEN','MERCADO_PAGO_ACCESS_TOKEN','MP_ACCESS_TOKEN'] as $k){
			$t = $this->lerEnv($k);
			if($t !== '') return $t;
		}
		return '';
	}

	private function lerEnv($key){
		$cands = [];
		try { $cands[] = env($key); } catch (\Throwable $e) {}
		$cands[] = getenv($key);
		if(isset($_ENV[$key])) $cands[] = $_ENV[$key];
		if(isset($_SERVER[$key])) $cands[] = $_SERVER[$key];
		foreach($cands as $t){
			$n = $this->limpaToken($t);
			if($n !== '') return $n;
		}
		$file = base_path('.env');
		if(is_file($file)){
			$lines = @file($file, FILE_IGNORE_NEW_LINES);
			if(is_array($lines)){
				foreach($lines as $line){
					$line = trim($line);
					if($line === '' || (isset($line[0]) && $line[0] === '#')) continue;
					if(strpos($line, $key.'=') === 0){
						return $this->limpaToken(substr($line, strlen($key)+1));
					}
				}
			}
		}
		return '';
	}

	private function limpaToken($t){
		if(!is_string($t)) return '';
		$t = trim($t);
		$t = str_replace(['"', "'"], '', $t);
		if($t === '' || strtoupper($t) === 'NULL') return '';
		return $t;
	}

	private function mp($method, $path, $body, $token){
		$url = 'https://api.mercadopago.com'.$path;
		$ch = curl_init($url);
		$headers = [
			'Authorization: Bearer '.$token,
			'Content-Type: application/json',
			'X-Idempotency-Key: pdv-'.uniqid('', true),
		];
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_TIMEOUT, 25);
		if($method === 'POST'){
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
		}elseif($method === 'PUT'){
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body ?: new \stdClass()));
		}
		$raw = curl_exec($ch);
		$err = curl_error($ch);
		$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);
		if($raw === false){
			return ['erro' => $err ?: 'Falha Mercado Pago'];
		}
		$j = json_decode($raw, true);
		if(!is_array($j)){
			return ['erro' => 'Resposta invalida do Mercado Pago'];
		}
		if($code >= 400){
			$msg = $j['message'] ?? ($j['error'] ?? 'Erro Mercado Pago');
			if(!empty($j['cause'][0]['description'])) $msg = $j['cause'][0]['description'];
			$j['erro'] = $msg;
		}
		return $j;
	}
}
