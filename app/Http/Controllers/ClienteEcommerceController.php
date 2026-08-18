<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClienteEcommerce;
use App\Models\EnderecoEcommerce;

class ClienteEcommerceController extends Controller
{
	public function __construct()
	{
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if (!$value) {
				return redirect('/login');
			}
			return $next($request);
		});
	}

	public function index(Request $request)
	{
		$q = trim((string) $request->get('pesquisa', ''));
		$query = ClienteEcommerce::orderBy('id', 'desc');
		if ($q !== '') {
			$query->where(function ($w) use ($q) {
				$w->where('nome', 'like', "%{$q}%")
					->orWhere('sobre_nome', 'like', "%{$q}%")
					->orWhere('email', 'like', "%{$q}%")
					->orWhere('cpf', 'like', "%{$q}%")
					->orWhere('telefone', 'like', "%{$q}%");
			});
		}
		$clientes = $query->get();

		return view('clienteEcommerce/list')
			->with('clientes', $clientes)
			->with('pesquisa', $q)
			->with('title', 'Clientes Ecommerce');
	}

	public function new()
	{
		return view('clienteEcommerce/register')
			->with('title', 'Cadastrar Cliente Ecommerce');
	}

	public function edit($id)
	{
		$cliente = ClienteEcommerce::find($id);
		if (!$cliente) {
			session()->flash('mensagem_erro', 'Cliente não encontrado!');
			return redirect('/clienteEcommerce');
		}
		return view('clienteEcommerce/register')
			->with('cliente', $cliente)
			->with('title', 'Editar Cliente Ecommerce');
	}

	public function save(Request $request)
	{
		$this->_validate($request);

		$email = strtolower(trim($request->email));
		$cpf = preg_replace('/\D/', '', (string) $request->cpf);

		if (ClienteEcommerce::where('email', $email)->exists()) {
			session()->flash('mensagem_erro', 'Este e-mail já está cadastrado.');
			return redirect()->back()->withInput();
		}
		$cpfExiste = ClienteEcommerce::where(function ($q) use ($request, $cpf) {
			$q->where('cpf', $request->cpf)->orWhere('cpf', $cpf);
		})->exists();
		if ($cpfExiste) {
			session()->flash('mensagem_erro', 'Este CPF já está cadastrado.');
			return redirect()->back()->withInput();
		}

		// Admin cria já ativo (pode logar sem e-mail). Opcional: status do form.
		$status = $request->has('status') ? (int) $request->status : 1;

		$result = ClienteEcommerce::create([
			'nome' => trim($request->nome),
			'sobre_nome' => trim($request->sobre_nome),
			'telefone' => $request->telefone ?? '',
			'email' => $email,
			'cpf' => $request->cpf,
			'senha' => md5($request->senha),
			'status' => $status ? 1 : 0,
		]);

		if ($result) {
			session()->flash('mensagem_sucesso', 'Cliente salvo!');
		} else {
			session()->flash('mensagem_erro', 'Erro ao criar cliente!');
		}
		return redirect('/clienteEcommerce');
	}

	public function update(Request $request)
	{
		$this->_validate($request, true);

		$cliente = ClienteEcommerce::find($request->id);
		if (!$cliente) {
			session()->flash('mensagem_erro', 'Cliente não encontrado!');
			return redirect('/clienteEcommerce');
		}

		$email = strtolower(trim($request->email));
		$cpf = preg_replace('/\D/', '', (string) $request->cpf);

		$emailExiste = ClienteEcommerce::where('email', $email)->where('id', '!=', $cliente->id)->exists();
		if ($emailExiste) {
			session()->flash('mensagem_erro', 'Este e-mail já está em uso por outro cliente.');
			return redirect()->back()->withInput();
		}
		$cpfExiste = ClienteEcommerce::where(function ($q) use ($request, $cpf) {
			$q->where('cpf', $request->cpf)->orWhere('cpf', $cpf);
		})->where('id', '!=', $cliente->id)->exists();
		if ($cpfExiste) {
			session()->flash('mensagem_erro', 'Este CPF já está em uso por outro cliente.');
			return redirect()->back()->withInput();
		}

		$cliente->nome = trim($request->nome);
		$cliente->sobre_nome = trim($request->sobre_nome);
		$cliente->telefone = $request->telefone ?? '';
		$cliente->email = $email;
		$cliente->cpf = $request->cpf;
		if ($request->filled('senha')) {
			$cliente->senha = md5($request->senha);
		}
		if ($request->has('status')) {
			$cliente->status = (int) $request->status ? 1 : 0;
		}

		if ($cliente->save()) {
			session()->flash('mensagem_sucesso', 'Cliente atualizado!');
		} else {
			session()->flash('mensagem_erro', 'Erro ao atualizar cliente!');
		}
		return redirect('/clienteEcommerce');
	}

	public function delete($id)
	{
		$cliente = ClienteEcommerce::find($id);
		if (!$cliente) {
			session()->flash('mensagem_erro', 'Cliente não encontrado!');
			return redirect('/clienteEcommerce');
		}

		try {
			// remove endereços vinculados
			EnderecoEcommerce::where('cliente_id', $cliente->id)->delete();
			$nome = $cliente->nome;
			$cliente->delete();
			session()->flash('mensagem_sucesso', "Cliente {$nome} removido!");
		} catch (\Throwable $e) {
			session()->flash('mensagem_erro', 'Não foi possível remover: cliente pode ter pedidos vinculados. Desative o cadastro em vez de excluir.');
		}
		return redirect('/clienteEcommerce');
	}

	/** Ativa / desativa (mesmo padrão de clientesDelivery) */
	public function alterarStatus($id)
	{
		$cliente = ClienteEcommerce::find($id);
		if (!$cliente) {
			session()->flash('mensagem_erro', 'Cliente não encontrado!');
			return redirect('/clienteEcommerce');
		}
		// 1 = ativo (pode logar na loja) | 0 = inativo / aguardando
		$cliente->status = ((int) $cliente->status === 1) ? 0 : 1;
		if ($cliente->save()) {
			$lbl = ((int) $cliente->status === 1) ? 'ATIVADO' : 'DESATIVADO';
			session()->flash('mensagem_sucesso', "Cliente {$cliente->nome} {$lbl} com sucesso!");
		} else {
			session()->flash('mensagem_erro', 'Erro ao alterar status!');
		}
		return redirect('/clienteEcommerce');
	}

	public function alterarSenha($id)
	{
		$cliente = ClienteEcommerce::find($id);
		if (!$cliente) {
			session()->flash('mensagem_erro', 'Cliente não encontrado!');
			return redirect('/clienteEcommerce');
		}
		return view('clienteEcommerce/alterar_senha')
			->with('cliente', $cliente)
			->with('title', 'Alterar senha do cliente');
	}

	public function alterarSenhaStore(Request $request)
	{
		$senha = (string) ($request->senha ?? '');
		$repita = (string) ($request->repita_senha ?? '');

		if (strlen($senha) < 4) {
			session()->flash('mensagem_erro', 'Digite a senha (mínimo 4 caracteres)!');
			return redirect()->back();
		}
		if ($senha !== $repita) {
			session()->flash('mensagem_erro', 'Senhas não coincidem!');
			return redirect()->back();
		}

		$cliente = ClienteEcommerce::find($request->id);
		if (!$cliente) {
			session()->flash('mensagem_erro', 'Cliente não encontrado!');
			return redirect('/clienteEcommerce');
		}

		$cliente->senha = md5($senha);
		$cliente->save();
		session()->flash('mensagem_sucesso', "Senha de {$cliente->nome} alterada! O cliente já pode entrar na loja com a nova senha.");
		return redirect('/clienteEcommerce');
	}

	/** Reenvia e-mail de ativação (quando status = 0) */
	public function reenviarAtivacao($id)
	{
		$cliente = ClienteEcommerce::find($id);
		if (!$cliente) {
			session()->flash('mensagem_erro', 'Cliente não encontrado!');
			return redirect('/clienteEcommerce');
		}
		if ((int) $cliente->status === 1) {
			session()->flash('mensagem_erro', 'Cliente já está ativo.');
			return redirect('/clienteEcommerce');
		}

		try {
			$ecom = app(\App\Http\Controllers\EcommerceController::class);
			// usa método público se existir; senão token local
			if (method_exists($ecom, 'reenviarAtivacaoCliente')) {
				$ecom->reenviarAtivacaoCliente($cliente);
			} else {
				$this->_enviarAtivacao($cliente);
			}
			session()->flash('mensagem_sucesso', 'E-mail de ativação reenviado para ' . $cliente->email);
		} catch (\Throwable $e) {
			session()->flash('mensagem_erro', 'Falha ao reenviar e-mail: ' . $e->getMessage());
		}
		return redirect('/clienteEcommerce');
	}

	private function _enviarAtivacao($cliente)
	{
		$config = \App\Models\ConfigEcommerce::first();
		$secret = env('APP_KEY', 'dtech-ecommerce');
		$token = hash_hmac('sha256', $cliente->id . '|' . strtolower($cliente->email) . '|ativacao', $secret);
		$link = url('/loja/ativar/' . $cliente->id . '/' . $token);
		$nomeLoja = $config ? ($config->nome ?? 'Loja') : 'Loja';

		\Mail::send('mail.ecommerce_ativacao', [
			'nome' => $cliente->nome,
			'link' => $link,
			'empresa' => $nomeLoja,
		], function ($m) use ($cliente, $nomeLoja) {
			$from = env('MAIL_USERNAME', 'noreply@localhost');
			$m->from($from, $nomeLoja);
			$m->subject('Ative sua conta - ' . $nomeLoja);
			$m->to($cliente->email);
		});
	}

	private function _validate(Request $request, $update = false)
	{
		$rules = [
			'nome' => 'required|max:50',
			'sobre_nome' => 'required|max:50',
			'email' => 'required|email|max:80',
			'telefone' => 'required|max:20',
			'cpf' => 'required|max:20',
			'senha' => $update ? 'nullable|min:4|max:30' : 'required|min:4|max:30',
		];
		if (class_exists(\App\Rules\ValidaDocumento::class)) {
			$rules['cpf'] = ['required', 'max:20', new \App\Rules\ValidaDocumento];
		}
		$messages = [
			'nome.required' => 'O campo nome é obrigatório.',
			'sobre_nome.required' => 'O campo sobrenome é obrigatório.',
			'senha.required' => 'O campo senha é obrigatório.',
			'senha.min' => 'A senha deve ter ao menos 4 caracteres.',
			'email.required' => 'O campo e-mail é obrigatório.',
			'email.email' => 'E-mail inválido.',
			'telefone.required' => 'O campo telefone é obrigatório.',
			'cpf.required' => 'O campo documento é obrigatório.',
		];
		$this->validate($request, $rules, $messages);
	}
}
