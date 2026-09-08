<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Push;
use App\Models\TokenClienteDelivery;
use App\Models\ClienteDelivery;
use App\Models\TokenWeb;
use App\Models\ProdutoDelivery;
use App\Support\OneSignalToken;

class PushController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if(!$value){
				return redirect("/login");
			}else{
				if($value['acesso_produto'] == 0){
					return redirect("/sempermissao");
				}
			}
			return $next($request);
		});
	}

	public function index(){
		$pushes = Push::orderBy('id', 'desc')->get();
		return view('push/index')
			->with('pushes', $pushes)
			->with('title', 'Push');
	}

	public function new(){
		$clientes = ClienteDelivery::orderBy('nome')->get();
		return view('push/new')
			->with('pushJs', true)
			->with('clientes', $clientes)
			->with('title', 'Nova Push');
	}

	public function save(Request $request){
		$this->_validate($request);
		$cli = 0;
		if(!$request->todos && !empty($request->cli)){
			$parts = explode("-", $request->cli);
			$cli = (int) trim($parts[0]);
		}

		$res = Push::create([
			'titulo' => $request->titulo,
			'texto' => $request->texto,
			'path_img' => $request->path_img ?? '',
			'cliente_id' => $request->todos ? null : ($cli > 0 ? $cli : null),
			'referencia_produto' => $request->referencia_produto ?? 0,
			'status' => false
		]);

		if($res){
			session()->flash('mensagem_sucesso', 'Push adicionado!');
		}else{
			session()->flash('mensagem_erro', 'Erro!');
		}
		return redirect('/push');
	}

	private function _validate(Request $request){
		$rules = [
			'cli' => ($request->id > 0) ? '' : ($request->todos ? '' : 'required'),
			'titulo' => 'required|max:50',
			'texto' => 'required|max:100'
		];

		$messages = [
			'titulo.required' => 'O campo titulo e obrigatorio.',
			'titulo.max' => '50 caracteres maximos permitidos.',
			'texto.required' => 'O campo texto e obrigatorio.',
			'texto.max' => '100 caracteres maximos permitidos.',
			'cli.required' => 'O campo cliente e obrigatorio.'
		];
		$this->validate($request, $rules, $messages);
	}

	public function edit($id){
		$push = Push::where('id', $id)->first();
		return view('push/new')
			->with('pushJs', true)
			->with('push', $push)
			->with('title', 'Editar Push');
	}

	public function update(Request $request){
		$this->_validate($request);
		$push = Push::where('id', $request->id)->first();
		if(!$push){
			session()->flash('mensagem_erro', 'Push nao encontrado!');
			return redirect('/push');
		}

		$push->titulo = $request->titulo;
		$push->texto = $request->texto;
		$push->path_img = $request->path_img ?? '';
		$push->referencia_produto = $request->referencia_produto ?? 0;
		$push->save();

		session()->flash('mensagem_sucesso', 'Push atualizado!');
		return redirect('/push');
	}

	/**
	 * Coleta IDs validos do OneSignal (player/subscription).
	 * Corrige o bug de enviar user_id interno em vez do token OneSignal.
	 */
	private function coletarTokensOneSignal($clienteId = null){
		$ids = [];

		$qApp = TokenClienteDelivery::query();
		if($clienteId){
			$qApp->where('cliente_id', $clienteId);
		}
		foreach($qApp->get() as $t){
			if(!empty($t->token)){
				$ids[] = trim($t->token);
			}
			if(!empty($t->user_id) && is_string($t->user_id)){
				$ids[] = trim($t->user_id);
			}
		}

		$qWeb = TokenWeb::query();
		if($clienteId){
			$qWeb->where('cliente_id', $clienteId);
		}
		foreach($qWeb->get() as $t){
			if(!empty($t->token)){
				$ids[] = trim($t->token);
			}
		}

		// Validacao de formato — descarta IDs lixo / incompletos
		return OneSignalToken::filter($ids);
	}

	private function enviarParaTokens($data, array $tokens){
		$tokens = OneSignalToken::filter($tokens);
		$ultimo = [null, '', ''];
		if(count($tokens) === 0){
			return $ultimo;
		}
		foreach(['subscription', 'player'] as $modo){
			$response = $this->sendMessageOneSignal($data, $tokens, $modo);
			$json = json_decode($response, true);
			// Remove do banco tokens que o OneSignal rejeitou
			$invalid = OneSignalToken::extractInvalidFromResponse($json);
			if(count($invalid) > 0){
				$purged = OneSignalToken::purgeInvalid($invalid);
				\Log::info('OneSignal: removidos '.$purged.' token(s) invalido(s)');
				// tenta de novo so com tokens restantes
				$tokens = array_values(array_diff($tokens, $invalid));
				if(count($tokens) === 0){
					$ultimo = [$json, $modo, $response];
					break;
				}
				continue;
			}
			$ultimo = [$json, $modo, $response];
			if(is_array($json) && !empty($json['id'])){
				$rec = isset($json['recipients']) ? (int)$json['recipients'] : -1;
				if($rec !== 0){
					return $ultimo;
				}
			}
		}
		return $ultimo;
	}

	public function send($id){
		$push = Push::where('id', $id)->first();
		if(!$push){
			session()->flash('mensagem_erro', 'Push nao encontrado!');
			return redirect('/push');
		}

		$appId = getenv('ONE_SIGNAL_APP_ID');
		$apiKey = getenv('ONE_SIGNAL_KEY');
		if(empty($appId) || empty($apiKey)){
			session()->flash('mensagem_erro', 'Configure ONE_SIGNAL_APP_ID e ONE_SIGNAL_KEY no .env (REST API Key do painel OneSignal).');
			return redirect('/push');
		}

		$data = [
			'heading' => ["en" => $push->titulo],
			'content' => ["en" => $push->texto],
			'image' => $push->path_img ?? '',
			'referencia_produto' => (int)($push->referencia_produto ?? 0),
		];

		$tokens = null;
		if($push->cliente_id){
			$tokens = $this->coletarTokensOneSignal($push->cliente_id);
			if(count($tokens) === 0){
				session()->flash('mensagem_erro', 'Cliente #'.$push->cliente_id.' sem token. No celular: 1) faca login no webapp 2) permita notificacoes 3) atualize a pagina. Depois confira na tabela token_webs se existe registro com esse cliente_id.');
				return redirect('/push');
			}

			list($json, $modoUsado, $response) = $this->enviarParaTokens($data, $tokens);

			if(is_array($json) && !empty($json['id'])){
				$recipients = isset($json['recipients']) ? (int)$json['recipients'] : -1;
				if($recipients === 0){
					$preview = implode(', ', array_map(function($t){ return substr($t, 0, 8).'...'; }, array_slice($tokens, 0, 3)));
					session()->flash('mensagem_erro', '0 destinatarios para este cliente. Tokens encontrados ('.count($tokens).'): '.$preview.'. O token pode estar invalido/expirado. No celular, revogue a permissao do site, abra o webapp logado e permita de novo.');
					return redirect('/push');
				}
				$push->status = true;
				$push->save();
				session()->flash('mensagem_sucesso', 'Push enviado! Destinatarios: '.$recipients.' (modo: '.$modoUsado.')');
				return redirect('/push');
			}

			$erro = 'Falha ao enviar para o cliente.';
			if(is_array($json) && !empty($json['errors'])){
				$erro .= ' '.json_encode($json['errors'], JSON_UNESCAPED_UNICODE);
			}elseif(is_string($response) && strlen($response)){
				$erro .= ' '.substr($response, 0, 300);
			}
			session()->flash('mensagem_erro', $erro);
			return redirect('/push');
		}

		// Envio para todos
		$response = $this->sendMessageOneSignal($data, null, 'subscription');
		$json = json_decode($response, true);
		if(is_array($json) && !empty($json['errors'])){
			$response = $this->sendMessageOneSignal($data, null, 'all');
			$json = json_decode($response, true);
		}

		if(is_array($json) && !empty($json['id'])){
			$recipients = isset($json['recipients']) ? (int)$json['recipients'] : -1;
			if($recipients === 0){
				session()->flash('mensagem_erro', 'OneSignal aceitou, mas 0 destinatarios no segmento. Ninguem inscrito no app ou App ID diferente.');
			}else{
				$push->status = true;
				$push->save();
				$msg = 'Push enviado com sucesso!';
				if($recipients > 0){ $msg .= ' Destinatarios: '.$recipients; }
				session()->flash('mensagem_sucesso', $msg);
			}
		}else{
			$erro = 'Falha ao enviar push.';
			if(is_array($json) && !empty($json['errors'])){
				$erro .= ' '.json_encode($json['errors'], JSON_UNESCAPED_UNICODE);
			}elseif(is_string($response) && strlen($response)){
				$erro .= ' '.substr($response, 0, 300);
			}
			session()->flash('mensagem_erro', $erro);
		}

		return redirect('/push');
	}

	public function sendMessageOneSignal($data, $tokens = null, $modo = 'subscription'){
		$fields = [
			'app_id' => getenv('ONE_SIGNAL_APP_ID'),
			'contents' => $data['content'],
			'headings' => $data['heading'],
			'large_icon' => rtrim(getenv('PATH_URL') ?: '', '/').'/imgs/logo.png',
			'small_icon' => 'notification_icon'
		];

		if(!empty($data['image'])){
			$fields['big_picture'] = $data['image'];
			$fields['chrome_web_image'] = $data['image'];
		}

		if($tokens === null){
			if($modo === 'all'){
				$fields['included_segments'] = ['All'];
			}else{
				$fields['included_segments'] = ['Subscribed Users'];
			}
		}else{
			$lista = array_values(array_slice($tokens, 0, 2000));
			if($modo === 'player'){
				$fields['include_player_ids'] = $lista;
			}else{
				$fields['include_subscription_ids'] = $lista;
			}
		}

		if(!empty($data['referencia_produto']) && $data['referencia_produto'] > 0){
			$fields['web_url'] = rtrim(getenv('PATH_URL') ?: '', '/').'/cardapio/verProduto/'.$data['referencia_produto'];
			$produtoDelivery = ProdutoDelivery::find($data['referencia_produto']);
			if($produtoDelivery != null){
				$produtoDelivery->pizza;
				$produtoDelivery->galeria;
				$produtoDelivery->categoria;
				$produtoDelivery->produto;
				$fields['data'] = ['referencia' => $produtoDelivery];
			}
		}

		$payload = json_encode($fields);

		$apiKey = trim((string) getenv('ONE_SIGNAL_KEY'));
		$authHeader = (stripos($apiKey, 'Basic ') === 0 || stripos($apiKey, 'Key ') === 0)
			? $apiKey
			: ('Key '.$apiKey);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json; charset=utf-8',
			'Authorization: '.$authHeader
		]);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		$response = curl_exec($ch);
		if($response === false){
			$response = json_encode(['errors' => [curl_error($ch)]]);
		}
		curl_close($ch);
		return $response;
	}

	public function delete($id){
		$res = Push::where('id', $id)->delete();
		if($res){
			session()->flash('mensagem_sucesso', 'Push removido!');
		}else{
			session()->flash('mensagem_erro', 'Erro!');
		}
		return redirect('/push');
	}
}
