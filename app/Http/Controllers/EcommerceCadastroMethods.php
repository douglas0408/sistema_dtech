<?php
/**
 * Cole estes métodos dentro da classe App\Http\Controllers\EcommerceController
 * (antes do fechamento final da classe).
 */

	public function cadastro()
	{
		$dadosDefault = $this->getDadosDefault();

		if (session('user_ecommerce')) {
			return redirect($dadosDefault['rota'] . '/login');
		}

		return view($dadosDefault['template'] . '/cadastro')
			->with('default', $dadosDefault)
			->with('contato', true)
			->with('rota', $dadosDefault['rota'])
			->with('title', 'Criar conta');
	}

	public function cadastroPost(Request $request)
	{
		$this->_validateCadastro($request);

		$emailExiste = \App\Models\ClienteEcommerce::where('email', $request->email)->first();
		if ($emailExiste) {
			session()->flash('mensagem_erro', 'Este e-mail já está cadastrado. Faça login ou recupere a senha.');
			return redirect()->back()->withInput();
		}

		$cpf = preg_replace('/\D/', '', (string) $request->cpf);
		$cpfExiste = \App\Models\ClienteEcommerce::where('cpf', $request->cpf)
			->orWhere('cpf', $cpf)
			->first();
		if ($cpfExiste) {
			session()->flash('mensagem_erro', 'Este CPF já está cadastrado.');
			return redirect()->back()->withInput();
		}

		$cliente = \App\Models\ClienteEcommerce::create([
			'nome' => $request->nome,
			'sobre_nome' => $request->sobre_nome,
			'cpf' => $request->cpf,
			'email' => $request->email,
			'senha' => md5($request->senha),
			'status' => 1,
			'telefone' => $request->telefone ?? '',
		]);

		// vincula carrinho aberto, se houver
		try {
			$produtoEcommerceHelper = new \App\Helpers\PedidoEcommerceHelper();
			$pedido = $produtoEcommerceHelper->getCarrinho();
			if ($pedido) {
				$pedido->cliente_id = $cliente->id;
				$pedido->save();
			}
			$produtoEcommerceHelper->setUserEcommerce($cliente->id);
		} catch (\Throwable $e) {
			// ainda assim deixa logado se possível
			try {
				(new \App\Helpers\PedidoEcommerceHelper())->setUserEcommerce($cliente->id);
			} catch (\Throwable $e2) {}
		}

		session()->flash('mensagem_sucesso', 'Conta criada com sucesso! Bem-vindo(a), ' . $cliente->nome . '!');

		$config = $this->getConfigEmpresaId();
		return redirect('/loja/' . strtolower($config->link));
	}

	private function _validateCadastro(Request $request)
	{
		$rules = [
			'nome' => 'required|max:50',
			'sobre_nome' => 'required|max:50',
			'cpf' => 'required|max:20',
			'email' => 'required|email|max:80',
			'senha' => 'required|min:4|max:30',
			'senha_confirmation' => 'required|same:senha',
			'telefone' => 'nullable|max:20',
		];
		$messages = [
			'nome.required' => 'Informe o nome.',
			'sobre_nome.required' => 'Informe o sobrenome.',
			'cpf.required' => 'Informe o CPF.',
			'email.required' => 'Informe o e-mail.',
			'email.email' => 'E-mail inválido.',
			'senha.required' => 'Informe a senha.',
			'senha.min' => 'A senha deve ter ao menos 4 caracteres.',
			'senha_confirmation.required' => 'Confirme a senha.',
			'senha_confirmation.same' => 'A confirmação da senha não confere.',
		];
		$this->validate($request, $rules, $messages);
	}
