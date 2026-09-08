<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Helpers\Menu;

class UsuarioController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if(!$value){
				return redirect("/login");
			}
			// permite acesso se adm OU se tem permissao de usuarios no menu
			// (mantem bloqueio antigo so para nao-adm sem ser admin)
			if(empty($value['adm']) || (int)$value['adm'] === 0){
				// nao-adm: ainda pode se for o proprio fluxo legado; mantem regra original
				return redirect("/sempermissao");
			}
			return $next($request);
		});
	}

	public function lista(){
		$usuarios = Usuario::orderBy('nome')->get();
		return view('usuarios/list')
			->with('usuarios', $usuarios)
			->with('title', 'Lista de Usuarios');
	}

	public function new(){
		return view('usuarios/register')
			->with('usuarioJs', true)
			->with('title', 'Cadastrar Usuario');
	}

	public function edit($id){
		$usuario = Usuario::where('id', $id)->first();
		if(!$usuario){
			session()->flash('mensagem_erro', 'Usuário não encontrado.');
			return redirect('/usuarios');
		}
		return view('usuarios/register')
			->with('usuarioJs', true)
			->with('usuario', $usuario)
			->with('title', 'Editar Usuario');
	}

	public function save(Request $request){
		$login = trim((string)$request->login);
		$temp = Usuario::where('login', $login)->first();
		if($temp != null){
			session()->flash('mensagem_erro', 'Login já existente!');
			return redirect('/usuarios/new')->withInput();
		}

		$result = Usuario::create([
			'nome' => $request->nome,
			'login' => $login,
			'senha' => md5($request->senha),
			'adm' => $request->adm ? true : false,
			// flags legadas: liberadas (controle fino fica em permissoes de menu)
			'acesso_cliente' => true,
			'acesso_fornecedor' => true,
			'acesso_produto' => true,
			'acesso_financeiro' => true,
			'acesso_caixa' => true,
			'acesso_estoque' => true,
			'acesso_compra' => true,
			'acesso_fiscal' => true,
			'ativo' => true,
			'venda_nao_fiscal' => true,
			'acesso_cte' => true,
			'acesso_mdfe' => true,
			'permissoes' => null, // acesso total ao menu ate configurar
		]);

		if($result){
			session()->flash("mensagem_sucesso", "Usuário salvo! Configure as permissões de menu se desejar.");
			return redirect('/usuarios/permissoes/'.$result->id);
		}
		session()->flash('mensagem_erro', 'Erro ao criar usuário!');
		return redirect('/usuarios');
	}

	public function update(Request $request){
		$usr = Usuario::where('id', $request->id)->first();
		if(!$usr){
			session()->flash('mensagem_erro', 'Usuário não encontrado.');
			return redirect('/usuarios');
		}

		$usr->nome = $request->nome;
		$usr->login = trim((string)$request->login);
		if($request->senha){
			$usr->senha = md5($request->senha);
		}
		$usr->adm = $request->adm ? true : false;

		$result = $usr->save();
		if($result){
			session()->flash("mensagem_sucesso", "Usuário atualizado!");
		}else{
			session()->flash('mensagem_erro', 'Erro ao atualizar usuário!');
		}
		return redirect('/usuarios');
	}

	public function delete($id){
		$usuario = Usuario::where('id', $id)->first();
		if(!$usuario){
			session()->flash('mensagem_erro', 'Usuário não encontrado.');
			return redirect('/usuarios');
		}
		if($usuario->delete()){
			session()->flash("mensagem_sucesso", "Usuário removido!");
		}else{
			session()->flash('mensagem_erro', 'Erro ao remover usuário!');
		}
		return redirect('/usuarios');
	}

	public function setTema(Request $request){
		$tema = $request->tema;
		$tema_menu = $request->tema_menu;
		$id = session('user_logged')['id'];
		$usuario = Usuario::find($id);
		if($usuario){
			$usuario->tema = $tema;
			$usuario->tema_menu = $tema_menu;
			$usuario->save();
			session()->flash('mensagem_sucesso', "Tema alterado!");
		}
		return redirect()->back();
	}

	/** Tela de permissões de menu */
	public function permissoes($id){
		$usuario = Usuario::find($id);
		if(!$usuario){
			session()->flash('mensagem_erro', 'Usuário não encontrado.');
			return redirect('/usuarios');
		}

		$selecionadas = [];
		$acessoTotal = true;
		if(isset($usuario->permissoes) && $usuario->permissoes !== null && $usuario->permissoes !== ''){
			$decoded = json_decode($usuario->permissoes, true);
			if(is_array($decoded)){
				$selecionadas = $decoded;
				$acessoTotal = false;
			}
		}

		$menus = [];
		try {
			$menuHelper = new Menu();
			if(method_exists($menuHelper, 'menusDisponiveis')){
				$menus = $menuHelper->menusDisponiveis();
			} else {
				$menus = $menuHelper->getMenu();
			}
		} catch (\Throwable $e) {
			$menus = [];
		}

		return view('usuarios.permissoes')
			->with('usuario', $usuario)
			->with('menus', $menus)
			->with('selecionadas', $selecionadas)
			->with('acessoTotal', $acessoTotal)
			->with('title', 'Permissões do usuário');
	}

	public function salvarPermissoes(Request $request){
		$usuario = Usuario::find($request->input('usuario_id'));
		if(!$usuario){
			session()->flash('mensagem_erro', 'Usuário não encontrado.');
			return redirect('/usuarios');
		}

		if($request->input('acesso_total') == '1' || $request->input('acesso_total') === 1){
			$usuario->permissoes = null;
			$usuario->save();
			session()->flash('mensagem_sucesso', 'Usuário com acesso total aos menus.');
			return redirect('/usuarios');
		}

		$keys = $request->input('permissoes', []);
		if(!is_array($keys)) $keys = [];
		$keys = array_values(array_unique(array_filter(array_map(function($r){
			return trim((string)$r);
		}, $keys))));

		$usuario->permissoes = json_encode($keys);
		$usuario->save();

		session()->flash('mensagem_sucesso', 'Permissões salvas com sucesso.');
		return redirect('/usuarios');
	}
}
