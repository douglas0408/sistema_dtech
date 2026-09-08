<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormaPagamentoCaixa;

class PdvPixController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			if(!session('user_logged')){
				if($request->expectsJson() || $request->ajax()){
					return response()->json(['erro' => 'login'], 401);
				}
				return redirect('/login');
			}
			return $next($request);
		});
	}

	public function config(){
		$uid = function_exists('get_id_user') ? get_id_user() : 0;
		$f = class_exists(FormaPagamentoCaixa::class) ? FormaPagamentoCaixa::pixAtivo($uid) : null;
		$token = $this->token();
		return response()->json([
			'ok' => true,
			'mp_ok' => $token !== '',
			'pix_qrcode' => $f ? (int)$f->pix_qrcode : 0,
			'pix_timeout_seg' => $f ? max(30, (int)($f->pix_timeout_seg ?: 120)) : 120,
			'forma_id' => $f ? $f->id : 0,
		]);
	}

	public function salvar(Request $request){
		$uid = function_exists('get_id_user') ? get_id_user() : 0;
		$id = (int)$request->input('id', 0);
		$f = FormaPagamentoCaixa::where('usuario_id', $uid)->where('id', $id)->first();
		if(!$f){
			$f = FormaPagamentoCaixa::pixAtivo($uid);
		}
		if(!$f){
			return response()->json(['erro' => 'Forma PIX nao encontrada'], 404);
		}
		$f->pix_qrcode = $request->input('pix_qrcode') ? 1 : 0;
		$t = (int)$request->input('pix_timeout_seg', 120);
		if($t < 30) $t = 30;
		if($t > 600) $t = 600;
		$f->pix_timeout_seg = $t;
		$f->save();
		return response()->json(['ok' => true, 'pix_qrcode' => (int)$f->pix_qrcode, 'pix_timeout_seg' => (int)$f->pix_timeout_seg]);
	}

	public function criar(Request $request){
		$token = $this->token();
		if($token === ''){
			return response()->json(['erro' => 'Token Mercado Pago vazio. Preencha MERCADOPAGO_ACCESS_TOKEN no .env e rode php artisan config:clear'], 400);
		}
		$valor = $request->input('valor', $request->input('transaction_amount', 0));
		if($valor === null || $valor === ''){ $valor = data_get($request->json()->all(), 'valor', 0); }
		$valor = (float)str_replace(',', '.', (string)$valor);
		if($valor < 0.01){
			return response()->json(['erro' => 'Valor invalido'], 422);
		}
		$payload = [
			'transaction_amount' => round($valor, 2),
			'description' => 'Venda PDV',
			'payment_method_id' => 'pix',
			'payer' => [
				'email' => $this->emailPagador(),
				'first_name' => 'Cliente',
				'last_name' => 'PDV',
			],
		];
		$res = $this->mp('POST', '/v1/payments', $payload, $token);
		if(empty($res['id'])){
			return response()->json(['erro' => $res['erro'] ?? 'Falha ao criar PIX'], 400);
		}
		$poi = $res['point_of_interaction']['transaction_data'] ?? [];
		return response()->json([
			'ok' => true,
			'payment_id' => $res['id'],
			'status' => $res['status'] ?? '',
			'qr_code' => $poi['qr_code'] ?? '',
			'qr_code_base64' => $poi['qr_code_base64'] ?? '',
			'valor' => round($valor, 2),
		]);
	}

	public function status($id){
		$token = $this->token();
		if($token === ''){
			return response()->json(['erro' => 'token'], 400);
		}
		$res = $this->mp('GET', '/v1/payments/'.$id, null, $token);
		return response()->json([
			'ok' => true,
			'payment_id' => $res['id'] ?? $id,
			'status' => $res['status'] ?? '',
			'status_detail' => $res['status_detail'] ?? '',
		]);
	}

	public function cancelar($id){
		$token = $this->token();
		if($token === ''){
			return response()->json(['erro' => 'token'], 400);
		}
		$res = $this->mp('PUT', '/v1/payments/'.$id, ['status' => 'cancelled'], $token);
		return response()->json([
			'ok' => true,
			'status' => $res['status'] ?? 'cancelled',
		]);
	}

	private function emailPagador(){
		$cands = [
			$this->lerEnv('MAIL_FROM_ADDRESS'),
			$this->lerEnv('MERCADOPAGO_PAYER_EMAIL'),
			'pdv@dtechinformatica.com.br',
		];
		foreach($cands as $e){
			$e = trim((string)$e);
			if($e !== '' && filter_var($e, FILTER_VALIDATE_EMAIL)){
				return $e;
			}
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
