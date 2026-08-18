<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConfigEcommerce;
use App\Models\CategoriaProdutoEcommerce;
use App\Models\CarrosselEcommerce;
use App\Models\ProdutoEcommerce;
use App\Models\PostBlogEcommerce;
use App\Models\CategoriaPostBlogEcommerce;
use App\Models\ContatoEcommerce;
use App\Models\InformativoEcommerce;
use App\Models\PedidoEcommerce;
use App\Models\ItemPedidoEcommerce;
use App\Models\ClienteEcommerce;
use App\Models\EnderecoEcommerce;
use App\Models\CurtidaProdutoEcommerce;
use App\Rules\ValidaDocumento;
use App\Helpers\PedidoEcommerceHelper;
use Illuminate\Support\Str;
use Mail;

class EcommerceController extends Controller
{

	public function __construct(){

		$config = ConfigEcommerce::first();
		if($config == null){
			return redirect('/login');
		}

	}
	public function index(){

		$dadosDefault = $this->getDadosDefault();
		$carrossel = CarrosselEcommerce::
		all();

		$produtosEmDestaque = $this->produtosEmDestaque();
		$categoriasEmDestaque = $this->categoriaDestesProdutos($produtosEmDestaque);

		$categorias = CategoriaProdutoEcommerce::
		inRandomOrder()
		->get();

		return view($this->temaView('home', $dadosDefault))
		->with('categorias', $categorias)
		->with('carrossel', $carrossel)
		->with('default', $dadosDefault)
		->with('produtosEmDestaque', $produtosEmDestaque)
		->with('categoriasEmDestaque', $categoriasEmDestaque)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Home');
	}

	private function produtosEmDestaque(){
		$produtos = ProdutoEcommerce::
		with(['produto', 'galeria', 'categoria'])
		->where(function($q){ $q->where('destaque', true)->orWhere('destaque', 1); })
		->where(function($q){ $q->where('status', true)->orWhere('status', 1); })
		->orderBy('id', 'desc')
		->get();

		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$user = $produtoEcommerceHelper->getUserLogado();

		foreach($produtos as $p){
			if($user){
				$c = CurtidaProdutoEcommerce::
				where('produto_id', $p->id)
				->where('cliente_id', $user['cliente_id'])
				->first();

				$p->curtido = $c != null;
			}else{
				$p->curtido = false;
			}
		}

		return $this->limitaEstoque($produtos);
	}

	private function limitaEstoque($produtos){
		$temp = [];
		foreach($produtos as $p){
			if($p->controlar_estoque){
				$prod = $p->produto;
				if($prod && $prod->estoque && $prod->estoque->quantidade > 0){
					array_push($temp, $p);
				} elseif($prod && !$prod->estoque){
					// controla estoque mas sem registro: ainda exibe
					array_push($temp, $p);
				}
			}else{
				array_push($temp, $p);
			}
		}
		return $temp;
	}

	private function categoriaDestesProdutos($produtos){
		$categorias = [];

		foreach($produtos as $p){
			if(!in_array($p->categoria_id, $categorias)){
				array_push($categorias, $p->categoria_id);
			}
		}

		$objeto = [];
		foreach($categorias as $c){
			$categoria = CategoriaProdutoEcommerce::find($c);
			array_push($objeto, $categoria);
		}
		return $objeto;
	}

	private function getConfig(){
		$config = ConfigEcommerce::
		first();

		return $config;
	}

	private function getConfigEmpresaId(){
		$config = ConfigEcommerce::
		first();

		return $config;
	}

	private function getActive(){
		$uri = $_SERVER['REQUEST_URI'];
		$uri = explode("/", $uri);

		$active = "";
		if(isset($uri[3])){
			if($uri[3] == 'categorias') $active = 'categorias';
			elseif($uri[3] == '1') $active = 'categorias';
			elseif($uri[3] == '2') $active = 'categorias';
			// elseif($uri[3] == 'carrinho') $active = 'categorias';
			elseif($uri[3] == 'contato') $active = 'contato';
			elseif($uri[3] == 'blog') $active = 'blog';

			// echo $uri[3];
		}else{
			$active = "home";
		}

		return $active;
	}

		
	/** Resolve view do tema com fallback profissional */
	private function temaView($page, $dadosDefault){
		$tpl = $dadosDefault['template'];
		$candidates = [
			$tpl.'/'.$page,
			'temas/_base/'.$page,
			'ecommerce/'.$page,
		];
		foreach ($candidates as $v) {
			if (view()->exists($v)) {
				return $v;
			}
		}
		return $tpl.'/'.$page;
	}

	private function getDadosDefault(){

		$config = $this->getConfig();

		$categorias = CategoriaProdutoEcommerce::
		all();

		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$carrinho = $produtoEcommerceHelper->getCarrinho();
		$curtidas = $produtoEcommerceHelper->getProdutosCurtidos();

		$postBlogExists = PostBlogEcommerce::
		exists();

		$active = $this->getActive();

		$tema = $config->tema_ecommerce ?? 'minimal';
		if ($tema === 'ecommerce' || $tema === '') {
			$tema = 'minimal';
		}
		if ($tema === 'ecommerce_one_tech') {
			$tema = 'marketplace';
		}

		// Pasta do tema profissional
		$templateFolder = 'temas/'.$tema;
		if (!is_dir(resource_path('views/'.$templateFolder))) {
			// fallback legado
			if (is_dir(resource_path('views/ecommerce'))) {
				$templateFolder = 'ecommerce';
			} else {
				$templateFolder = 'temas/minimal';
			}
		}

		return [
			'config' => $config,
			'template' => $templateFolder,
			'theme_key' => $tema,
			'categorias' => $categorias,
			'curtidas' => $curtidas,
			'active' => $active,
			'carrinho' => $carrinho,
			'postBlogExists' => $postBlogExists,
			'rota' => '/loja'
		];
	}

	public function categorias(){

		$dadosDefault = $this->getDadosDefault();

		$categorias = CategoriaProdutoEcommerce::
		all();

		return view($this->temaView('categorias', $dadosDefault))
		->with('default', $dadosDefault)
		->with('categorias', $categorias)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Categorias');
	}

	public function produtosDaCategoria($id){

		$dadosDefault = $this->getDadosDefault();

		$produtos = ProdutoEcommerce::
		with(['produto', 'galeria', 'categoria'])
		->where('categoria_id', $id)
		->where(function($q){
			$q->where('status', 1)->orWhere('status', true);
		})
		->orderBy('id', 'desc')
		->get();

		$produtos = $this->limitaEstoque($produtos);

		$categoria = CategoriaProdutoEcommerce::find($id);

		return view($this->temaView('produtos_categoria', $dadosDefault))
		->with('default', $dadosDefault)
		->with('produtos', $produtos)
		->with('categoria', $categoria)
		->with('shop', true)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Produtos por categoria');
	}

	public function blog(){
		$config = $this->getConfig();
		$dadosDefault = $this->getDadosDefault();

		$categoriasPost = CategoriaPostBlogEcommerce::
		all();

		$posts = PostBlogEcommerce::
		orderBy('id', 'desc')
		->limit(6)
		->get();

		$postsRecentes = PostBlogEcommerce::
		orderBy('id', 'desc')
		->limit(6)
		->get();

		return view($this->temaView('blog_index', $dadosDefault))
		->with('default', $dadosDefault)
		->with('posts', $posts)
		->with('blog', true)
		->with('postsRecentes', $postsRecentes)
		->with('rota', $dadosDefault['rota'])
		->with('categoriasPost', $categoriasPost)
		->with('title', 'Blog');
	}

	public function contato(){
		$config = $this->getConfig();
		$dadosDefault = $this->getDadosDefault();

		return view($this->temaView('contato', $dadosDefault))
		->with('default', $dadosDefault)
		->with('contato', true)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Contato');
	}

	public function verPost($postId){
		$config = $this->getConfig();
		$dadosDefault = $this->getDadosDefault();

		$post = PostBlogEcommerce::find($postId);
		$categoriasPost = CategoriaPostBlogEcommerce::
		all();

		$postsRecentes = PostBlogEcommerce::
		orderBy('id', 'desc')
		->limit(6)
		->get();

		return view($this->temaView('blog_view_post', $dadosDefault))
		->with('default', $dadosDefault)
		->with('post', $post)
		->with('blog', true)
		->with('postsRecentes', $postsRecentes)
		->with('rota', $dadosDefault['rota'])
		->with('categoriasPost', $categoriasPost)
		->with('title', 'Blog - ' . $post->titulo);
	}

	public function saveContato(Request $request){
		$this->_validate($request);

		$contato = ContatoEcommerce::create(
			$request->all()
		);
		if($contato){
			session()->flash('mensagem_sucesso', 'Obrigado por entrar em contato, em breve retornaremos!');
		}else{
			session()->flash('mensagem_erro', 'Erro!');
		}

		return redirect()->back();
	}

	private function _validate(Request $request){
		$doc = $request->cpf_cnpj;

		$rules = [
			'nome' => 'required|max:50',
			'email' => 'required|max:100|email',
			'texto' => 'required',
		];

		$messages = [
			'nome.required' => 'O campo nome é obrigatório.',
			'nome.max' => '50 caracteres maximos permitidos.',
			'email.required' => 'O campo email é obrigatório.',
			'email.max' => '100 caracteres maximos permitidos.',
			'email.email' => 'Email inválido.',
			'texto.required' => 'O campo texto é obrigatório.',

		];

		$this->validate($request, $rules, $messages);
	}

	public function saveInformativo(Request $request){

		$this->_validateInfo($request);

		$c = InformativoEcommerce::where('email', $request->email_info)
		->first();

		if($c != null){
			session()->flash('mensagem_sucesso', 'Seu email já está includo, brigado por se inscrever!');
			return redirect()->back();
		}

		$contato = InformativoEcommerce::create(
			[
				'email' => $request->email_info
			]
		);
		if($contato){
			session()->flash('mensagem_sucesso', 'Obrigado por se inscrever!');
		}else{
			session()->flash('mensagem_erro', 'Erro!');
		}

		return redirect()->back();
	}

	private function _validateInfo(Request $request){
		$doc = $request->cpf_cnpj;

		$rules = [
			'email_info' => 'required|max:100|email'
		];

		$messages = [
			'email_info.required' => 'O campo email é obrigatório.',
			'email_info.max' => '100 caracteres maximos permitidos.',
			'email_info.email' => 'Email inválido.'
		];

		$this->validate($request, $rules, $messages);
	}

	public function verProduto($produtoId){
		$config = $this->getConfig();
		$dadosDefault = $this->getDadosDefault();

		$produto = ProdutoEcommerce::find($produtoId);

		$curtida = false;
		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$user = $produtoEcommerceHelper->getUserLogado();

		if($user){
			$curtida = CurtidaProdutoEcommerce::
			where('produto_id', $produtoId)
			->where('cliente_id', $user['cliente_id'])
			->first();

			if($curtida != null){
				$curtida = true;
			}
		}

		$variacoes = [];

		$categoria = CategoriaProdutoEcommerce::find($produto->categoria_id);

		if($produto->produto->grade){
			$variacoes = ProdutoEcommerce::
			select('produto_ecommerces.*')
			->join('produtos', 'produtos.id', '=', 'produto_ecommerces.produto_id')
			->where('produtos.referencia_grade', $produto->produto->referencia_grade)
			->get();
			
			return view($this->temaView('produto_view_grade', $dadosDefault))
			->with('default', $dadosDefault)
			->with('produto', $produto)
			->with('variacoes', $variacoes)
			->with('curtida', $curtida)
			->with('categoria', $categoria)
			->with('rota', $dadosDefault['rota'])
			->with('title', $produto->produto->nome);

		}else{

			return view($this->temaView('produto_view', $dadosDefault))
			->with('default', $dadosDefault)
			->with('categoria', $categoria)
			->with('produto', $produto)
			->with('variacoes', $variacoes)
			->with('product', true)
			->with('curtida', $curtida)
			->with('rota', $dadosDefault['rota'])
			->with('title', $produto->produto->nome);
		}
		
	}

	public function addProduto(Request $request, $id = null){

		$produtoId = $request->produto_id ?: $id;
		$quantidade = $request->quantidade ?: 1;
		if (!$produtoId) {
			session()->flash('mensagem_erro', 'Produto não informado.');
			return redirect()->back();
		}
		$request->merge(['produto_id' => $produtoId, 'quantidade' => $quantidade]);

		$temEstoque = $this->temEstoqueItem($produtoId, $quantidade);

		if($temEstoque){
			$data = [
				'produto_id' => $request->produto_id,
				'quantidade' => $request->quantidade
			];
			$produtoEcommerceHelper = new PedidoEcommerceHelper();
			try{
				$produtoEcommerceHelper->addProduto($data);
				session()->flash('mensagem_sucesso', 'Item adicionado!!');

			}catch(\Exception $e){
				session()->flash('mensagem_erro', 'Erro ' . $e->getMessage());
			}

			$config = ConfigEcommerce::
			first();

			return redirect('/loja/carrinho');
		}else{
			session()->flash('mensagem_erro', 'Quantidade em estoque insuficiente!!');
			return redirect()->back();
		}
	}

	private function temEstoqueItem($produtoId, $quantidade){

		$p = ProdutoEcommerce::find($produtoId);
		if (!$p) {
			return false;
		}
		if ($p->controlar_estoque) {
			$estoque = optional(optional($p->produto)->estoque)->quantidade;
			if ($estoque === null) {
				return true; // sem registro de estoque: permite
			}
			return ((float) $estoque) >= ((float) $quantidade);
		}
		return true;
	}

	public function carrinho(){
		$config = $this->getConfig();
		$dadosDefault = $this->getDadosDefault();

		$carrinho = $dadosDefault['carrinho'];

		if($carrinho){
			$carrinho->valor_frete = 0;
			$carrinho->observacao = "";
			$carrinho->save();
		}

		return view($this->temaView('carrinho', $dadosDefault))
		->with('default', $dadosDefault)
		->with('carrinhoJs', true)
		->with('cart', true)

		->with('rota', $dadosDefault['rota'])
		->with('title', 'Carrinho');
	}

	public function curtidas(){
		$config = $this->getConfig();
		$dadosDefault = $this->getDadosDefault();

		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$user = $produtoEcommerceHelper->getUserLogado();

		if($user == null){
			session()->flash('mensagem_erro', 'Faça o login!!');
			return redirect()->back();
		}

		$curtidas = CurtidaProdutoEcommerce::
		where('cliente_id', $user['cliente_id'])
		->get();

		

		return view($this->temaView('curtidas', $dadosDefault))
		->with('default', $dadosDefault)
		->with('curtidas', $curtidas)
		->with('cart', true)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Produtos Favoritos');
	}

	public function deleteItemCarrinho($id){
		try{
			$item = ItemPedidoEcommerce::
			find($id)->delete();
			session()->flash('mensagem_sucesso', 'Item removido!!');

		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro ao remover item!!');
		}

		return redirect()->back();
	}

	public function atualizaItem(Request $request){
		$id = $request->id;
		$quantidade = $request->quantidade;

		try{
			$item = ItemPedidoEcommerce::
			find($id);

			$item->quantidade = $quantidade;
			$item->save();
			return response()->json($item, 200);
		}catch(\Exception $e){
			return response()->json($e->getMessage(), 401);
		}
	}


	/**
	 * Consulta o WS dos Correios com timeout e sem estourar Exception para o cliente.
	 * Retorna SimpleXMLElement ou null.
	 */
	private function fetchCorreiosXml($url)
	{
		$ctx = stream_context_create([
			'http' => [
				'timeout' => 8,
				'ignore_errors' => true,
				'header' => "Connection: close\r\nUser-Agent: DTechEcommerce/1.0\r\n"
			],
			'ssl' => [
				'verify_peer' => false,
				'verify_peer_name' => false,
			],
		]);

		$raw = @file_get_contents($url, false, $ctx);
		if ($raw === false || $raw === null || trim((string)$raw) === '') {
			return null;
		}
		$xml = @simplexml_load_string($raw);
		return $xml ?: null;
	}

	private function freteErroPadrao($msg = null)
	{
		return [
			'preco_sedex' => '0,00',
			'prazo_sedex' => '-',
			'preco' => '0,00',
			'prazo' => '-',
			'erro' => $msg ?: 'Não foi possível calcular o frete com os Correios no momento. Tente novamente em instantes.',
		];
	}


	private function anexarTransportadorasAlternativas(array $retorno)
	{
		try {
			if (!class_exists('App\Models\EcommerceTransportadora')) {
				return $retorno;
			}
			$lista = \App\Models\EcommerceTransportadora::where('ativo', 1)->orderBy('ordem')->orderBy('nome')->get();
			$alts = [];
			foreach ($lista as $t) {
				$alts[] = [
					'id' => $t->id,
					'nome' => $t->nome,
					'preco' => number_format((float)$t->valor, 2, ',', '.'),
					'prazo' => (string)$t->prazo_dias,
				];
			}
			$retorno['transportadoras'] = $alts;
		} catch (\Throwable $e) {
			$retorno['transportadoras'] = [];
		}
		return $retorno;
	}


	private function parseMoney($valor)
	{
		if ($valor === null || $valor === '') {
			return 0.0;
		}
		if (is_numeric($valor)) {
			return (float) $valor;
		}
		$v = trim((string) $valor);
		// 1.234,56 -> 1234.56
		if (strpos($v, ',') !== false) {
			$v = str_replace('.', '', $v);
			$v = str_replace(',', '.', $v);
		}
		return (float) $v;
	}

	/**
	 * Frete fixo por padrão.
	 * API Correios só se modo=correios_api E houver usuário + código de acesso.
	 */
	private function resolverModoFrete($config)
	{
		$modo = strtolower(trim((string)($config->modo_frete ?? 'fixo')));
		if ($modo === '') {
			$modo = 'fixo';
		}

		$user = trim((string)($config->correios_usuario ?? ''));
		$pass = trim((string)($config->correios_codigo_acesso ?? ''));
		$temContrato = ($user !== '' && $pass !== '');

		if ($modo === 'correios_api' && $temContrato) {
			return 'correios_api';
		}

		// Sem contrato ou modo fixo: sempre valores cadastrados
		return 'fixo';
	}

	public function calculaFrete(Request $request){

		try {
			$config = ConfigEcommerce::first();
			$modo = $this->resolverModoFrete($config);

			if ($modo === 'correios_api') {
				$retorno = $this->calculaFreteApiCorreios($request, $config);
				// Se API falhar e houver frete fixo cadastrado, usa o fixo
				if (!empty($retorno['erro'])) {
					$fixo = $this->calculaFreteFixo($request, $config);
					if ($this->parseMoney($fixo['preco'] ?? 0) > 0 || $this->parseMoney($fixo['preco_sedex'] ?? 0) > 0) {
						$fixo['aviso'] = $retorno['erro'];
						$retorno = $fixo;
					}
				}
			} else {
				$retorno = $this->calculaFreteFixo($request, $config);
			}
			if (!empty($retorno['erro'])) {
				return response()->json($retorno, 200);
			}
			$retorno = $this->anexarTransportadorasAlternativas($retorno);
			return response()->json($retorno, 200);
		} catch (\Throwable $e) {
			return response()->json($this->freteErroPadrao(
				'Falha ao calcular frete: ' . $e->getMessage()
			), 200);
		}
	}

	private function calculaFreteFixo($request, $config = null)
	{
		$config = $config ?: ConfigEcommerce::first();
		$pedidoId = $request->pedido_id ?? null;
		$pedido = $pedidoId ? PedidoEcommerce::find($pedidoId) : null;

		$valorPac = $this->parseMoney($config->frete_fixo_valor ?? 0);
		$valorSedex = $this->parseMoney($config->frete_fixo_sedex_valor ?? 0);
		// Se só preencheu um dos dois, replica para o outro (evita SEDEX/PAC zerado)
		if ($valorPac <= 0 && $valorSedex > 0) {
			$valorPac = $valorSedex;
		}
		if ($valorSedex <= 0 && $valorPac > 0) {
			$valorSedex = $valorPac;
		}

		$prazoPac = (int)($config->frete_fixo_prazo ?? 7);
		$prazoSedex = (int)($config->frete_fixo_sedex_prazo ?? 3);
		if ($prazoPac < 1) $prazoPac = 7;
		if ($prazoSedex < 1) $prazoSedex = 3;

		$retorno = [
			'preco' => number_format($valorPac, 2, ',', '.'),
			'prazo' => (string)$prazoPac,
			'preco_sedex' => number_format($valorSedex, 2, ',', '.'),
			'prazo_sedex' => (string)$prazoSedex,
			'modo' => 'fixo',
		];

		$limiteGratis = $this->parseMoney($config->frete_gratis_valor ?? 0);
		if ($pedido && $limiteGratis > 0 && $pedido->somaItens() >= $limiteGratis) {
			$retorno['frete_gratis'] = true;
			$retorno['preco'] = '0,00';
			$retorno['preco_sedex'] = '0,00';
		}
		return $this->anexarTransportadorasAlternativas($retorno);
	}

	private function correiosApiBase($config)
	{
		$amb = $config->correios_ambiente ?? 'producao';
		return ($amb === 'homologacao')
			? 'https://apihom.correios.com.br'
			: 'https://api.correios.com.br';
	}

	private function obterTokenCorreios($config)
	{
		$cacheKey = 'correios_token_' . md5(($config->correios_usuario ?? '') . ($config->correios_cartao_postagem ?? ''));
		$cached = cache()->get($cacheKey);
		if ($cached) {
			return $cached;
		}

		$user = trim((string)($config->correios_usuario ?? ''));
		$pass = trim((string)($config->correios_codigo_acesso ?? ''));
		$cartao = trim((string)($config->correios_cartao_postagem ?? ''));

		if ($user === '' || $pass === '') {
			throw new \Exception('Configure usuário e código de acesso dos Correios em /configEcommerce.');
		}

		$base = $this->correiosApiBase($config);
		$url = $base . '/token/v1/autentica' . ($cartao !== '' ? '/cartaopostagem' : '');

		$headers = [
			'Authorization: Basic ' . base64_encode($user . ':' . $pass),
			'Content-Type: application/json',
			'Accept: application/json',
		];
		$body = null;
		if ($cartao !== '') {
			$body = json_encode(['numero' => $cartao]);
		}

		$ctx = stream_context_create([
			'http' => [
				'method' => 'POST',
				'header' => implode("\r\n", $headers),
				'content' => $body ?: '',
				'timeout' => 12,
				'ignore_errors' => true,
			],
			'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
		]);
		$raw = @file_get_contents($url, false, $ctx);
		if ($raw === false || $raw === '') {
			throw new \Exception('Não foi possível autenticar na API dos Correios (token).');
		}
		$json = json_decode($raw, true);
		$token = $json['token'] ?? ($json['access_token'] ?? null);
		if (!$token) {
			$msg = $json['msgs'][0] ?? ($json['message'] ?? 'Resposta sem token');
			throw new \Exception('Token Correios: ' . (is_array($msg) ? json_encode($msg) : $msg));
		}
		// token costuma valer ~24h — cache 20h
		cache()->put($cacheKey, $token, 60 * 60 * 20);
		return $token;
	}

	private function consultaPrecoPrazoApi($config, $coProduto, $cepOrigem, $cepDestino, $pesoG, $dim)
	{
		$token = $this->obterTokenCorreios($config);
		$base = $this->correiosApiBase($config);
		$cepOrigem = preg_replace('/\D/', '', $cepOrigem);
		$cepDestino = preg_replace('/\D/', '', $cepDestino);
		$pesoG = max(1, (int)ceil((float)$pesoG));
		if ($pesoG < 1) $pesoG = 1;

		$comp = max(16, (float)($dim['comprimento'] ?? 16));
		$larg = max(11, (float)($dim['largura'] ?? 11));
		$alt  = max(2, (float)($dim['altura'] ?? 2));

		$query = http_build_query([
			'cepOrigem' => $cepOrigem,
			'cepDestino' => $cepDestino,
			'psObjeto' => (string)$pesoG,
			'tpObjeto' => '2',
			'comprimento' => (string)$comp,
			'largura' => (string)$larg,
			'altura' => (string)$alt,
		]);

		$urlPreco = $base . '/preco/v1/nacional/' . rawurlencode($coProduto) . '?' . $query;
		$urlPrazo = $base . '/prazo/v1/nacional/' . rawurlencode($coProduto) . '?' . http_build_query([
			'cepOrigem' => $cepOrigem,
			'cepDestino' => $cepDestino,
		]);

		$headers = "Authorization: Bearer {$token}\r\nAccept: application/json\r\n";
		$ctx = stream_context_create([
			'http' => [
				'method' => 'GET',
				'header' => $headers,
				'timeout' => 12,
				'ignore_errors' => true,
			],
			'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
		]);

		$rawPreco = @file_get_contents($urlPreco, false, $ctx);
		$rawPrazo = @file_get_contents($urlPrazo, false, $ctx);

		$precoJson = $rawPreco ? json_decode($rawPreco, true) : null;
		$prazoJson = $rawPrazo ? json_decode($rawPrazo, true) : null;

		$pcFinal = null;
		if (is_array($precoJson)) {
			$pcFinal = $precoJson['pcFinal'] ?? ($precoJson['pcBase'] ?? null);
			if (isset($precoJson[0]['pcFinal'])) {
				$pcFinal = $precoJson[0]['pcFinal'];
			}
		}
		$prazo = null;
		if (is_array($prazoJson)) {
			$prazo = $prazoJson['prazoEntrega'] ?? ($prazoJson['prazo'] ?? null);
			if (isset($prazoJson[0]['prazoEntrega'])) {
				$prazo = $prazoJson[0]['prazoEntrega'];
			}
		}

		if ($pcFinal === null) {
			$msg = is_array($precoJson) ? json_encode($precoJson) : 'sem preço';
			throw new \Exception('API Preço Correios não retornou valor (' . $coProduto . ').');
		}

		return [
			'preco' => is_numeric(str_replace(',', '.', $pcFinal))
				? number_format((float)str_replace(',', '.', $pcFinal), 2, ',', '.')
				: (string)$pcFinal,
			'prazo' => $prazo !== null ? (string)$prazo : '-',
		];
	}

	private function calculaFreteApiCorreios($request, $config = null)
	{
		$config = $config ?: ConfigEcommerce::first();
		$cepDestino = preg_replace('/\D/', '', (string)$request->cep);
		$pedidoId = $request->pedido_id;
		$pedido = PedidoEcommerce::find($pedidoId);
		if (!$pedido) {
			return $this->freteErroPadrao('Pedido não encontrado para cálculo de frete.');
		}
		if (strlen($cepDestino) !== 8) {
			return $this->freteErroPadrao('CEP de destino inválido.');
		}

		$cepOrigem = preg_replace('/\D/', '', (string)$config->cep);
		$peso = $pedido->somaPeso();
		// somaPeso no sistema pode estar em kg — converter se parecer kg
		$pesoG = ((float)$peso < 30) ? ((float)$peso * 1000) : (float)$peso;
		$dim = $pedido->somaDimensoes();

		$codPac = $config->correios_servico_pac ?: '03298';
		$codSedex = $config->correios_servico_sedex ?: '03220';

		try {
			$pac = $this->consultaPrecoPrazoApi($config, $codPac, $cepOrigem, $cepDestino, $pesoG, $dim);
			$sedex = $this->consultaPrecoPrazoApi($config, $codSedex, $cepOrigem, $cepDestino, $pesoG, $dim);
		} catch (\Throwable $e) {
			return $this->freteErroPadrao('API Correios: ' . $e->getMessage());
		}

		$retorno = [
			'preco' => $pac['preco'],
			'prazo' => $pac['prazo'],
			'preco_sedex' => $sedex['preco'],
			'prazo_sedex' => $sedex['prazo'],
			'modo' => 'correios_api',
		];

		if ($config->frete_gratis_valor > 0 && $pedido->somaItens() > $config->frete_gratis_valor) {
			$retorno['frete_gratis'] = true;
		}
		return $retorno;
	}


	private function calculaFreteNormal($request){
		$cepDestino = str_replace("-", "", $request->cep);
		$pedidoId = $request->pedido_id;

		$pedido = PedidoEcommerce::find($pedidoId);

		$config = ConfigEcommerce::
		first();

		$cepOrigem = str_replace("-", "", $config->cep);

		$somaPeso = $pedido->somaPeso();
		$dimensoes = $pedido->somaDimensoes();

		$stringUrl = "&sCepOrigem=$cepOrigem&sCepDestino=$cepDestino&nVlPeso=$somaPeso";

		$stringUrl .= "&nVlComprimento=".$dimensoes['comprimento']."&nVlAltura=".$dimensoes['altura']."&nVlLargura=".$dimensoes['largura']."&nCdServico=04510";


		$url = "http://ws.correios.com.br/calculador/CalcPrecoPrazo.aspx?nCdEmpresa=&sDsSenha=&sCdAvisoRecebimento=n&sCdMaoPropria=n&nVlValorDeclarado=0&nVlDiametro=0&StrRetorno=xml&nIndicaCalculo=3&nCdFormato=1" . $stringUrl;

		$parsedResult = $this->fetchCorreiosXml($url);

		$stringUrl = "&sCepOrigem=$cepOrigem&sCepDestino=$cepDestino&nVlPeso=$somaPeso";

		$stringUrl .= "&nVlComprimento=".$dimensoes['comprimento']."&nVlAltura=".$dimensoes['altura']."&nVlLargura=".$dimensoes['largura']."&nCdServico=04014";

		$url = "http://ws.correios.com.br/calculador/CalcPrecoPrazo.aspx?nCdEmpresa=&sDsSenha=&sCdAvisoRecebimento=n&sCdMaoPropria=n&nVlValorDeclarado=0&nVlDiametro=0&StrRetorno=xml&nIndicaCalculo=3&nCdFormato=1" . $stringUrl;

		$parsedResultSedex = $this->fetchCorreiosXml($url);

		if (!$parsedResult || !$parsedResultSedex || !isset($parsedResult->cServico) || !isset($parsedResultSedex->cServico)) {
			return $this->freteErroPadrao('Não foi possível calcular o frete com os Correios (PAC/SEDEX). Verifique o CEP ou tente novamente em alguns minutos.');
		}

		$retorno = array(
			'preco_sedex' => strval($parsedResultSedex->cServico->Valor),
			'prazo_sedex' => strval($parsedResultSedex->cServico->PrazoEntrega),

			'preco' => strval($parsedResult->cServico->Valor),
			'prazo' => strval($parsedResult->cServico->PrazoEntrega)
		);

		if($pedido->somaItens() > $config->frete_gratis_valor){
			$retorno['frete_gratis'] = true;
		}
		return $retorno;
	}

	private function calculaFreteCepProduto($request){
		$cepDestino = str_replace("-", "", $request->cep);
		$pedidoId = $request->pedido_id;

		$pedido = PedidoEcommerce::find($pedidoId);
		$config = ConfigEcommerce::
		first();

		$ceps = $pedido->getCepsDoPedido($config->cep);

		$retorno = [
			'preco_sedex' => 0,
			'prazo_sedex' => 0,
			'preco' => 0,
			'prazo' => 0
		];
		if(sizeof($ceps) > 0){
			for($i=0; $i < sizeof($ceps); $i++){
				$cepOrigem = str_replace("-", "", $ceps[$i]);

				$somaPeso = $pedido->somaPesoPorCep($ceps[$i]);
				$dimensoes = $pedido->somaDimensoesPorCep($ceps[$i]);

				$stringUrl = "&sCepOrigem=$cepOrigem&sCepDestino=$cepDestino&nVlPeso=$somaPeso";

				$stringUrl .= "&nVlComprimento=".$dimensoes['comprimento']."&nVlAltura=".$dimensoes['altura']."&nVlLargura=".$dimensoes['largura']."&nCdServico=04510";


				$url = "http://ws.correios.com.br/calculador/CalcPrecoPrazo.aspx?nCdEmpresa=&sDsSenha=&sCdAvisoRecebimento=n&sCdMaoPropria=n&nVlValorDeclarado=0&nVlDiametro=0&StrRetorno=xml&nIndicaCalculo=3&nCdFormato=1" . $stringUrl;

				$parsedResult = $this->fetchCorreiosXml($url);

				$stringUrl = "&sCepOrigem=$cepOrigem&sCepDestino=$cepDestino&nVlPeso=$somaPeso";

				$stringUrl .= "&nVlComprimento=".$dimensoes['comprimento']."&nVlAltura=".$dimensoes['altura']."&nVlLargura=".$dimensoes['largura']."&nCdServico=04014";

				$url = "http://ws.correios.com.br/calculador/CalcPrecoPrazo.aspx?nCdEmpresa=&sDsSenha=&sCdAvisoRecebimento=n&sCdMaoPropria=n&nVlValorDeclarado=0&nVlDiametro=0&StrRetorno=xml&nIndicaCalculo=3&nCdFormato=1" . $stringUrl;

				$parsedResultSedex = $this->fetchCorreiosXml($url);

				// $retorno = array(
				// 	'preco_sedex' => strval($parsedResult->cServico->Valor),
				// 	'prazo_sedex' => strval($parsedResult->cServico->PrazoEntrega),

				// 	'preco' => strval($parsedResultSedex->cServico->Valor),
				// 	'prazo' => strval($parsedResultSedex->cServico->PrazoEntrega)
				// );

				if (!$parsedResult || !$parsedResultSedex || !isset($parsedResult->cServico) || !isset($parsedResultSedex->cServico)) {
					return $this->freteErroPadrao('Não foi possível calcular o frete com os Correios no momento. Tente novamente.');
				}
				$valorSedex = (strval($parsedResultSedex->cServico->Valor));
				$valorSedex = (float)str_replace(",", ".", $valorSedex);

				$retorno['preco_sedex'] += $valorSedex;

				$valorPac = (strval($parsedResult->cServico->Valor));
				$valorPac = (float)str_replace(",", ".", $valorPac);

				$retorno['preco'] += $valorPac;

				if($retorno['prazo_sedex'] < strval($parsedResultSedex->cServico->PrazoEntrega)){
					$retorno['prazo_sedex'] = strval($parsedResultSedex->cServico->PrazoEntrega);
				}

				if($retorno['prazo'] < strval($parsedResult->cServico->PrazoEntrega)){
					$retorno['prazo'] = strval($parsedResult->cServico->PrazoEntrega);
				}
				// $retorno['prazo_sedex'] = strval($parsedResult->cServico->PrazoEntrega);


			}

			$retorno['preco_sedex'] = number_format($retorno['preco_sedex'], 2, ',', '.') . "";
			$retorno['preco'] = number_format($retorno['preco'], 2, ',', '.') . "";

			return $retorno;

		}else{
			return $this->calculaFreteNormal($request);
		}
	}

	public function setaFrete(Request $request){
		$pedidoId = $request->pedido_id;
		$tipo = $request->tipo;
		$valor = $request->valor;
		$cep = $request->cep;
		try{
			$pedido = PedidoEcommerce::find($pedidoId);
			$pedido->tipo_frete = $tipo;
			$pedido->observacao = $cep;
			$pedido->valor_frete = __replace($valor);

			$pedido->save();
			return response()->json($pedido, 200);
		}catch(\Exception $e){
			return response()->json($e->getMessage(), 401);
		}

	}

	public function checkout(Request $request){
		$config = $this->getConfig();
		$dadosDefault = $this->getDadosDefault();

		$tipoFrete = $request->tp_frete;

		if(!session('user_ecommerce')){
			if( $dadosDefault['carrinho']== null){
				return redirect($dadosDefault['rota']);
			}

			$cep = preg_replace("/[^0-9]/", "", $dadosDefault['carrinho']->observacao);
			if($cep != ""){
				$url = "http://viacep.com.br/ws/$cep/xml/";
				$enderecoCep = simplexml_load_file($url);
			}else{
				$enderecoCep = null;
			}

			return view($this->temaView('checkout', $dadosDefault))
			->with('default', $dadosDefault)
			->with('carrinhoJs', true)
			->with('cart', true)
			->with('contato', true)
			->with('enderecoCep', $enderecoCep)
			->with('rota', $dadosDefault['rota'])
			->with('title', 'Checkout');
		}else{
			return redirect($dadosDefault['rota'] . '/endereco?tipo_frete='.$tipoFrete);
		}
	}

	public function checkoutStore(Request $request){
		$this->_validateCheckout($request);

		$pedido = PedidoEcommerce::find($request->pedido_id);

		$dataCliente = [
			'nome' => $request->nome,
			'sobre_nome' => $request->sobre_nome,
			'cpf' => $request->cpf,
			'email' => $request->email,
			'senha' => md5($request->senha),
			'status' => 1,
		];

		$cliente = ClienteEcommerce::create($dataCliente);

		$dataEndereco = [
			'rua' => $request->rua,
			'numero' => $request->numero,
			'bairro' => $request->bairro,
			'cep' => $request->cep,
			'cidade' => $request->cidade,
			'uf' => $request->uf,
			'complemento' => $request->complemento ?? '',
			'cliente_id' => $cliente->id
		];

		$endereco = EnderecoEcommerce::create($dataEndereco);

		$pedido->observacao = $request->observacao ?? '';
		$pedido->cliente_id = $cliente->id;
		$pedido->endereco_id = $endereco->id;

		$pedido->save();

		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$produtoEcommerceHelper->setUserEcommerce($cliente->id);

		$config = $this->getConfigEmpresaId();

		return redirect('/loja/endereco');
	}

	private function _validateCheckout(Request $request){
		$doc = $request->cpf_cnpj;

		$rules = [
			'nome' => 'required|max:30',
			'sobre_nome' => 'required|max:30',
			'cpf' => ['required', \Illuminate\Validation\Rule::unique('cliente_ecommerces')->ignore($request->id), new ValidaDocumento],
			'email' => ['required', 'max:60', 'email', \Illuminate\Validation\Rule::unique('cliente_ecommerces')->ignore($request->id)],
			'senha' => 'required|min:6',

			'rua' => 'required|max:60',
			'numero' => 'required|max:10',
			'bairro' => 'required|max:30',
			'cidade' => 'required|max:30',

			'uf' => 'required|max:2|min:2',
			'cep' => 'required|max:9|min:9',
			'complemento' => 'max:30'
		];

		$messages = [
			'nome.required' => 'O campo nome é obrigatório.',
			'nome.max' => '30 caracteres maximos permitidos.',
			'sobre_nome.required' => 'O campo sobre nome é obrigatório.',
			'sobre_nome.max' => '30 caracteres maximos permitidos.',
			'cpf.required' => 'O campo CPF é obrigatório.',
			'cpf.unique' => 'CPF já cadastrado no sistema.',
			'email.required' => 'O campo email é obrigatório.',
			'email.max' => '60 caracteres maximos permitidos.',
			'email.unique' => 'email já cadastrado no sistema.',
			'senha.required' => 'O campo senha é obrigatório.',
			'senha.min' => 'Use uma senha com no minímo 6 caracteres.',

			'rua.required' => 'O campo rua é obrigatório.',
			'rua.max' => '60 caracteres maximos permitidos.',
			'numero.required' => 'O campo número é obrigatório.',
			'numero.max' => '10 caracteres maximos permitidos.',
			'bairro.required' => 'O campo bairro é obrigatório.',
			'bairro.max' => '30 caracteres maximos permitidos.',
			'cidade.required' => 'O campo cidade é obrigatório.',
			'cidade.max' => '30 caracteres maximos permitidos.',

			'uf.required' => 'O campo uf é obrigatório.',
			'uf.max' => 'UF inválido.',
			'uf.min' => 'UF inválido.',

			'cep.required' => 'O campo CEP é obrigatório.',
			'cep.max' => 'CEP inválido.',
			'cep.min' => 'CEP inválido.',

			'complemento.max' => '30 caracteres maximos permitidos.',
		];

		$this->validate($request, $rules, $messages);
	}

	public function logoff(){
		$dadosDefault = $this->getDadosDefault();
		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$produtoEcommerceHelper->logoff();

		session()->flash('mensagem_sucesso', 'Logoff realizado!!');
		return redirect($dadosDefault['rota']);
	}

	// public function pagamento($link){
	// 	$dadosDefault = $this->getDadosDefault($link);
	// 	$carrinho = $dadosDefault['carrinho'];

	// 	$descricao = $this->getDescricao($carrinho);

	// 	$total = $carrinho->somaItens();

	// 	return view('ecommerce/pay')
	// 	->with('default', $dadosDefault)
	// 	->with('carrinho', $carrinho)
	// 	->with('descricao', $descricao)
	// 	->with('total', $total)
	// 	->with('payJs', true)
	// 	->with('rota', $dadosDefault['rota'])
	// 	->with('title', 'Pagamento do Pedido');
	// }

	public function pagamento(Request $request){

		$pedido_id = $request->pedido_id;
		$tipo = $request->tipo;

		if(!$request->endereco ){
			session()->flash('mensagem_erro', 'Selecione o endereço');
			return redirect()->back();
		}


		$endereco = json_decode($request->endereco);

		$valorFrete = 0;

		if (is_object($endereco) && !empty($endereco->frete_gratis)) {
			$valorFrete = 0;
		} elseif ($tipo == 'sedex') {
			$valorFrete = __replace($endereco->preco_sedex ?? 0);
		} else {
			// pac (padrão) ou tipo vazio
			$valorFrete = __replace($endereco->preco ?? 0);
		}
		$pedidoUpdateTipo = $tipo ?: 'pac';
		$id = session('user_ecommerce')['cliente_id'];
		$pedido = PedidoEcommerce::
		where('id', $pedido_id)
		->where('cliente_id', $id)
		->first();

		if($pedido == null){
			session()->flash('mensagem_erro', 'Erro inesperado!');
			return redirect('/loja');
		}

		$pedido->endereco_id = $endereco->id;

		$total = $pedido->somaItens();
		$total = $pedido->somaItens() + $valorFrete;

		$pedido->valor_frete = $valorFrete;
		$pedido->valor_total = $total;
		try { $pedido->tipo_frete = $pedidoUpdateTipo; } catch (\Throwable $e) {}

		$pedido->save();

		$config = $this->getConfigEmpresaId();
		$dadosDefault = $this->getDadosDefault();

		$descricao = $this->getDescricao($pedido);


		return view($this->temaView('pay', $dadosDefault))
		->with('default', $dadosDefault)
		->with('carrinho', $pedido)
		->with('cliente', $pedido->cliente)
		->with('descricao', $descricao)
		->with('total', $total)
		->with('payJs', true)
		->with('cart', true)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Pagamento do Pedido');
	}

	private function getDescricao($carrinho){
		$descricao = "";

		foreach($carrinho->itens as $i){
			$descricao .= "$i->quantidade x " . $i->produto->produto->nome . " ";
		}

		return $descricao;
	}

	public function login(){
		$dadosDefault = $this->getDadosDefault();

		if(!session('user_ecommerce')){
			return view($this->temaView('login', $dadosDefault))
			->with('default', $dadosDefault)
			->with('contato', true)
			->with('rota', $dadosDefault['rota'])
			->with('title', 'Login');
		}else{
			$id = session('user_ecommerce')['cliente_id'];
			$cliente = ClienteEcommerce::find($id);
			return view($this->temaView('area_cliente', $dadosDefault))
			->with('default', $dadosDefault)
			->with('cliente', $cliente)
			->with('contato', true)
			
			->with('rota', $dadosDefault['rota'])
			->with('title', 'Area do Cliente');
		}
	}

	public function loginPost(Request $request){

		$cliente = ClienteEcommerce::
		where('email', $request->email)
		->where('senha', md5($request->senha))
		->first();

		if($cliente == null){
			session()->flash('mensagem_erro', 'Email e/ou senha não encontrado!');
			return redirect()->back();
		}

		if((int)$cliente->status !== 1){
			session()->flash('mensagem_erro', 'Sua conta ainda não foi ativada. Verifique o e-mail de confirmação.');
			return redirect()->back();
		}

		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$pedido = $produtoEcommerceHelper->getCarrinho();
		if($pedido){
			
			$pedido->cliente_id = $cliente->id;
			$pedido->save();
		}
		$produtoEcommerceHelper->setUserEcommerce($cliente->id);

		$config = $this->getConfigEmpresaId();

		session()->flash('mensagem_sucesso', "Bem vindo(a) $cliente->nome!");
		return redirect('/loja/' . strtolower($config->link));

	}

	public function esquecisenha(){
		$dadosDefault = $this->getDadosDefault();

		return view($this->temaView('esquecisenha', $dadosDefault))
		->with('default', $dadosDefault)
		->with('contato', true)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Login');
	}

	public function esquecisenhaPost(Request $request){

		$cliente = ClienteEcommerce::
		where('email', $request->email)
		->first();

		session()->flash('mensagem_sucesso', 'Se o email existir foi enviado uma nova senha para você!');


		if($cliente != null){
			$this->sendEmail($cliente);

			$config = ConfigEcommerce::
			first();

			return redirect("/loja/$config->link");
		}else{
			return redirect()->back();
		}

		
	}

	private function sendEmail($cliente){

		$senha = Str::random(4);
		$cliente->senha = md5($senha);
		$cliente->save();
		$config = ConfigEcommerce::
		first();

		Mail::send('mail.esqueci_senha', ['senha' => $senha, 'nome' => $cliente->nome, 
			'empresa' => $config->nome], function($m) use ($cliente, $config){

				$nomeEmail = $config->nome;
				$m->from(getenv('MAIL_USERNAME'), $nomeEmail);
				$m->subject('Recuperação de senha');
				$m->to($cliente->email);
			});
	}

	public function ecommerceUpdateCliente(Request $request){
		$cliente = ClienteEcommerce::find($request->id);
		$cliente->nome = $request->nome;
		$cliente->sobre_nome = $request->sobre_nome;
		$cliente->telefone = $request->telefone;
		$cliente->email = $request->email;

		$cliente->save();
		session()->flash('mensagem_sucesso', 'Dados alterados!');
		return redirect()->back();
	}

	public function ecommerceUpdateSenha(Request $request){

		if($request->senha != $request->repita_senha){
			session()->flash('mensagem_erro', 'Senhas digitas não coincidem!');
		}else{
			$cliente = ClienteEcommerce::find($request->id);
			$cliente->senha = md5($request->senha);
			$cliente->save();
			session()->flash('mensagem_sucesso', 'Senha alterada!');
		}
		return redirect()->back();
	}

	public function ecommerceSaveEndereco(Request $request){

		try{

			if($request->endereco_id == 0){
				$data = [
					'rua' => $request->rua,
					'numero' => $request->numero,
					'bairro' => $request->bairro,
					'cep' => $request->cep,
					'cidade' => $request->cidade,
					'uf' => $request->uf,
					'complemento' => $request->complemento ?? '',
					'cliente_id' => $request->id
				];

				$endereco = EnderecoEcommerce::create($data);

				session()->flash('mensagem_sucesso', 'Endereço cadastrado!');
			}else{

				$endereco = EnderecoEcommerce::find($request->endereco_id);

				$endereco->rua = $request->rua;
				$endereco->numero = $request->numero;
				$endereco->bairro = $request->bairro;
				$endereco->cep = $request->cep;
				$endereco->cidade = $request->cidade;
				$endereco->uf = $request->uf;
				$endereco->complemento = $request->complemento ?? '';

				$endereco->save();
				session()->flash('mensagem_sucesso', 'Endereço atualizado!');

			}

		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro ao cadastrar endereço!');
		}

		return redirect()->back();
	}

	public function endereco(Request $request){
		$dadosDefault = $this->getDadosDefault();
		$carrinho = $dadosDefault['carrinho'];

		$tipoFrete = $request->tipo_frete;

		if(!$carrinho){
			session()->flash('mensagem_erro', 'Adicione um item ao carrinho!');
			return redirect()->back();
		}

		if(!$carrinho->cliente){
			session()->flash('mensagem_erro', 'Realize o login para continuar!');
			return redirect($dadosDefault['rota'] . '/login');
		}

		$cliente = $carrinho->cliente;
		$total = $carrinho->somaItens();

		$enderecos = $cliente->enderecos;

		// print_r($enderecos);

		$freteFalhou = false;
		$msgFrete = null;
		foreach($enderecos as $e){
			try {
				$calc = $this->calculaFreteEnderecos($e, $carrinho);
			} catch (\Throwable $ex) {
				$calc = $this->freteErroPadrao('Não foi possível calcular o frete com os Correios no momento. Tente novamente em instantes.');
			}

			$e->preco_sedex = $calc['preco_sedex'] ?? '0,00';
			$e->prazo_sedex = $calc['prazo_sedex'] ?? '-';
			$e->preco = $calc['preco'] ?? '0,00';
			$e->prazo = $calc['prazo'] ?? '-';
			$e->frete_erro = !empty($calc['erro']);

			if (!empty($calc['erro'])) {
				$freteFalhou = true;
				$msgFrete = $calc['erro'];
			}

			$limiteGratis = $this->parseMoney($dadosDefault['config']->frete_gratis_valor ?? 0);
			if($limiteGratis > 0 && $total >= $limiteGratis){
				$e->frete_gratis = 1;
				$e->preco = '0,00';
				$e->preco_sedex = '0,00';
			} else {
				$e->frete_gratis = 0;
			}
		}
		if ($freteFalhou && $msgFrete) {
			session()->flash('mensagem_erro', $msgFrete);
		}


		return view($this->temaView('selecionar_endereco', $dadosDefault))
		->with('default', $dadosDefault)
		->with('carrinho', $carrinho)
		->with('enderecos', $enderecos)
		->with('cliente', $cliente)
		->with('total', $total)
		->with('contato', true)
		->with('tipoFrete', $tipoFrete)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Selecionar o Endereço');
	}

	private function calculaFreteEnderecos($endereco, $carrinho){

		$config = ConfigEcommerce::first();
		$modo = $this->resolverModoFrete($config);

		$req = new \Illuminate\Http\Request();
		$req->merge([
			'pedido_id' => $carrinho->id,
			'cep' => $endereco->cep ?? '',
		]);

		if ($modo === 'correios_api') {
			$retorno = $this->calculaFreteApiCorreios($req, $config);
			if (!empty($retorno['erro'])) {
				$fixo = $this->calculaFreteFixo($req, $config);
				if ($this->parseMoney($fixo['preco'] ?? 0) > 0 || $this->parseMoney($fixo['preco_sedex'] ?? 0) > 0) {
					$fixo['aviso'] = $retorno['erro'];
					return $fixo;
				}
			}
			return $retorno;
		}

		return $this->calculaFreteFixo($req, $config);
	}

	public function curtirProduto($id){
		// $link = strtolower($link);
		$dadosDefault = $this->getDadosDefault();

		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$user = $produtoEcommerceHelper->getUserLogado();

		if($user == null){
			session()->flash('mensagem_erro', 'Faça o login para adicionar aos favoritos!');
			return redirect('/loja/login');
		}

		try{
			$produto = ProdutoEcommerce::find($id);

			$c = CurtidaProdutoEcommerce::
			where('produto_id', $produto->id)
			->where('cliente_id', $user['cliente_id'])
			->first();

			if($c != null){
				$c->delete();
				session()->flash('mensagem_erro', $produto->produto->nome . " removido da sua lista de favoritos!");
			}else{
				$data = [
					'produto_id' => $produto->id,
					'cliente_id' => $user['cliente_id']
				];
				CurtidaProdutoEcommerce::create($data);
				session()->flash('mensagem_sucesso', $produto->produto->nome . " adicionado a sua lista de favoritos!");
			}

		}catch(\Exception $e){
			session()->flash('mensagem_erro', 'Erro: ' . $e->getMessage());
		}
		return redirect()->back();
	}

	public function pedidoDetalhe($id){
		$produtoEcommerceHelper = new PedidoEcommerceHelper();
		$user = $produtoEcommerceHelper->getUserLogado();
		$pedido = PedidoEcommerce::
		where('id', $id)
		->where('cliente_id', $user['cliente_id'])
		->first();

		$dadosDefault = $this->getDadosDefault();

		$config = $this->getConfig();

		$default = $this->getDadosDefault();

		return view($this->temaView('pedido_detalhe', $dadosDefault))
		->with('pedido', $pedido)
		->with('default', $default)
		->with('cart', true)
		->with('rota', $default['rota'])
		->with('title', 'Pedido finalizado');
	}

	public function pesquisa(Request $request){

		$dadosDefault = $this->getDadosDefault();

		$produtos = ProdutoEcommerce::
		select('produto_ecommerces.*')
		->join('produtos', 'produtos.id' , '=', 'produto_ecommerces.produto_id')
		->where('produtos.nome', 'LIKE', "%$request->pesquisa%")
		->join('categoria_produto_ecommerces', 'categoria_produto_ecommerces.id' , '=', 
			'produto_ecommerces.categoria_id')
		->where('produto_ecommerces.status', 1)
		->paginate(15);

		return view($this->temaView('produtos_categoria', $dadosDefault))
		->with('default', $dadosDefault)
		->with('produtos', $produtos)
		->with('pesquisa', $request->pesquisa)
		->with('categoria', null)
		->with('shop', true)
		->with('rota', $dadosDefault['rota'])
		->with('title', 'Pesquisa');
	}

	public function cadastro()
	{
		$dadosDefault = $this->getDadosDefault();
		if (session('user_ecommerce')) {
			return redirect($dadosDefault['rota'] . '/login');
		}
		return view($this->temaView('cadastro', $dadosDefault))
			->with('default', $dadosDefault)
			->with('contato', true)
			->with('rota', $dadosDefault['rota'])
			->with('title', 'Criar conta');
	}

	public function cadastroPost(Request $request)
	{
		$this->_validateCadastro($request);

		$email = strtolower(trim($request->email));
		$cpf = preg_replace('/\D/', '', (string) $request->cpf);

		if (\App\Models\ClienteEcommerce::where('email', $email)->exists()) {
			session()->flash('mensagem_erro', 'Este e-mail já está cadastrado. Faça login ou recupere a senha.');
			return redirect()->back()->withInput();
		}

		// CPF único (com ou sem máscara)
		$cpfExiste = \App\Models\ClienteEcommerce::where(function ($q) use ($request, $cpf) {
			$q->where('cpf', $request->cpf)->orWhere('cpf', $cpf);
		})->exists();
		if ($cpfExiste) {
			session()->flash('mensagem_erro', 'Este CPF já está cadastrado.');
			return redirect()->back()->withInput();
		}

		$cliente = \App\Models\ClienteEcommerce::create([
			'nome' => trim($request->nome),
			'sobre_nome' => trim($request->sobre_nome),
			'cpf' => $request->cpf,
			'email' => $email,
			'senha' => md5($request->senha),
			'status' => 0, // aguardando confirmação de e-mail
			'telefone' => $request->telefone ?? '',
		]);

		$this->enviarEmailAtivacao($cliente);

		session()->flash(
			'mensagem_sucesso',
			'Conta criada! Enviamos um e-mail para ' . $email . ' com o link de ativação. Confirme antes de fazer login.'
		);
		return redirect($this->getDadosDefault()['rota'] . '/login');
	}

	private function _validateCadastro(Request $request)
	{
		$rules = [
			'nome' => 'required|max:50',
			'sobre_nome' => 'required|max:50',
			'cpf' => ['required', 'max:20', new \App\Rules\ValidaDocumento],
			'email' => 'required|email|max:80|unique:cliente_ecommerces,email',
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
			'email.unique' => 'Este e-mail já está cadastrado.',
			'senha.required' => 'Informe a senha.',
			'senha.min' => 'A senha deve ter ao menos 4 caracteres.',
			'senha_confirmation.required' => 'Confirme a senha.',
			'senha_confirmation.same' => 'A confirmação da senha não confere.',
		];
		$this->validate($request, $rules, $messages);
	}

	private function tokenAtivacao($cliente)
	{
		$secret = env('APP_KEY', 'dtech-ecommerce');
		return hash_hmac('sha256', $cliente->id . '|' . strtolower($cliente->email) . '|ativacao', $secret);
	}

	private function enviarEmailAtivacao($cliente)
	{
		$config = \App\Models\ConfigEcommerce::first();
		$token = $this->tokenAtivacao($cliente);
		$link = url('/loja/ativar/' . $cliente->id . '/' . $token);
		$nomeLoja = $config ? ($config->nome ?? 'Loja') : 'Loja';

		try {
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
		} catch (\Throwable $e) {
			\Log::warning('Falha e-mail ativação ecommerce: ' . $e->getMessage());
		}
	}

	public function ativarConta($id, $token)
	{
		$cliente = \App\Models\ClienteEcommerce::find($id);
		$dadosDefault = $this->getDadosDefault();

		if (!$cliente) {
			session()->flash('mensagem_erro', 'Link de ativação inválido.');
			return redirect($dadosDefault['rota'] . '/login');
		}

		if ((int) $cliente->status === 1) {
			session()->flash('mensagem_sucesso', 'Sua conta já estava ativa. Faça login.');
			return redirect($dadosDefault['rota'] . '/login');
		}

		if (!hash_equals($this->tokenAtivacao($cliente), (string) $token)) {
			session()->flash('mensagem_erro', 'Link de ativação inválido ou expirado.');
			return redirect($dadosDefault['rota'] . '/login');
		}

		$cliente->status = 1;
		$cliente->save();

		session()->flash('mensagem_sucesso', 'E-mail confirmado! Sua conta está ativa. Faça login para continuar.');
		return redirect($dadosDefault['rota'] . '/login');
	}

}
