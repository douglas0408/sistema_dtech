<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesa;
use App\Models\Pedido;
use LaravelQRCode\Facades\QRCode;

class MesaController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if(!$value){
				return redirect("/login");
			}else{
				if(isset($value['acesso_produto']) && $value['acesso_produto'] == 0){
					return redirect("/sempermissao");
				}
			}
			return $next($request);
		});
	}

	public function index(){
		$mesas = Mesa::orderBy('nome')->get();
		return view('mesas/list')
			->with('mesas', $mesas)
			->with('title', 'Mesas');
	}

	public function emAberto(){
		try{
			$pedidos = Pedido::
			where('desativado', false)
			->where('mesa_id', '!=', NULL)
			->groupBy('mesa_id')
			->get();

			$mesas = [];

			foreach($pedidos as $p){
				$this->somaTotal($p->mesa->pedidos);
				$p->mesa->soma = $p->mesa->somaItens();
				array_push($mesas, $p->mesa);
			}

			foreach($mesas as $m){
				$temp = [];
				foreach($m->pedidos as $t){
					if($t->desativado == 0){
						array_push($temp, $t);
					}
				}
				$m->pedidosTemp = $temp;
			}

			return response()->json($mesas, 200);

		}catch(\Exception $e){
			return response()->json($e->getMessage(), 401);
		}
	}

	private function somaTotal($pedidos){
		foreach($pedidos as $p){
			$p->mesa;
			$p['soma'] = $p->somaItems();
		}
		return $pedidos;
	}

	public function new(){
		return view('mesas/register')
			->with('title', 'Cadastrar Mesa');
	}

	public function save(Request $request){
		$mesa = new Mesa();
		$this->_validate($request);

		$result = $mesa->create($request->all());

		if($result){
			session()->flash("mensagem_sucesso", "Mesa cadastrada com sucesso.");
		}else{
			session()->flash('mensagem_erro', 'Erro ao cadastrar mesa.');
		}

		return redirect('/mesas');
	}

	public function edit($id){
		$resp = Mesa::where('id', $id)->first();
		if(!$resp){
			session()->flash('mensagem_erro', 'Mesa não encontrada.');
			return redirect('/mesas');
		}

		return view('mesas/register')
			->with('mesa', $resp)
			->with('title', 'Editar Mesa');
	}

	public function update(Request $request){
		$id = $request->input('id');
		$resp = Mesa::where('id', $id)->first();
		if(!$resp){
			session()->flash('mensagem_erro', 'Mesa não encontrada.');
			return redirect('/mesas');
		}

		$this->_validate($request);

		$resp->nome = $request->input('nome');
		$result = $resp->save();
		if($result){
			session()->flash('mensagem_sucesso', 'Mesa editada com sucesso!');
		}else{
			session()->flash('mensagem_erro', 'Erro ao editar mesa!');
		}

		return redirect('/mesas');
	}

	public function delete($id){
		$resp = Mesa::where('id', $id)->first();
		if($resp){
			try{
				$resp->delete();
				session()->flash('mensagem_sucesso', 'Mesa removida!');
			}catch(\Exception $e){
				session()->flash('mensagem_erro', 'Erro ao remover: '.$e->getMessage());
			}
		}
		return redirect('/mesas');
	}

	private function _validate(Request $request){
		$rules = [
			'nome' => 'required|max:50',
		];
		$messages = [
			'nome.required' => 'O campo nome é obrigatório.',
			'nome.max' => '50 caracteres maximos permitidos.',
		];
		$this->validate($request, $rules, $messages);
	}

	/** Compatibilidade: antiga tela de QR redireciona para a lista unificada */
	public function gerarQrCode(){
		return redirect('/mesas');
	}

	public function issue($id){
		$path = getenv('PATH_URL') ?: url('/');
		$path = rtrim($path, '/');
		return QRCode::url($path . '/pedido/open/'.$id)->png();
	}

	public function issue2($id){
		$path = getenv('PATH_URL') ?: url('/');
		$path = rtrim($path, '/');
		$tamanho = (int) (getenv('TAMANHO_QRCODE') ?: 8);
		if($tamanho < 4) $tamanho = 8;
		return QRCode::url($path . '/pedido/open/'.$id)
			->setSize($tamanho)
			->setMargin(2)
			->png();
	}

	/** Impressão A4 de uma mesa */
	public function imprimirQrCode($id){
		$mesa = Mesa::find($id);
		if(!$mesa){
			session()->flash('mensagem_erro', 'Mesa não encontrada.');
			return redirect('/mesas');
		}
		return view('mesas/imprimirQrCode')
			->with('mesas', collect([$mesa]))
			->with('titulo', 'QR Code — '.$mesa->nome)
			->with('title', 'Imprimir QR Code');
	}

	/** Impressão A4 de todas as mesas */
	public function imprimirTodosQrCode(){
		$mesas = Mesa::orderBy('nome')->get();
		return view('mesas/imprimirQrCode')
			->with('mesas', $mesas)
			->with('titulo', 'QR Codes das Mesas')
			->with('title', 'Imprimir QR Codes');
	}
}
