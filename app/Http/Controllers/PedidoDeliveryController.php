<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PedidoDelivery;
use App\Models\ItemPedidoDelivery;
use App\Models\DeliveryConfig;
use App\Models\ClienteDelivery;
use NFePHP\DA\NFe\PedidoPrint;
use App\Models\VendaCaixa;
use App\Models\ConfigNota;
use Comtele\Services\CreditService;
use Comtele\Services\TextMessageService;
use App\Models\EnderecoDelivery;
use App\Models\ProdutoDelivery;
use App\Models\Produto;
use App\Models\Usuario;
use App\Models\ItemPizzaPedido;
use App\Models\ComplementoDelivery;
use App\Models\Certificado;
use App\Models\ItemPedidoComplementoDelivery;
use App\Models\BairroDelivery;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\CategoriaProdutoDelivery;
use App\Models\TamanhoPizza;
use App\Models\Motoboy;
use App\Models\ConfigCaixa;
use App\Models\PedidoMotoboy;

class PedidoDeliveryController extends Controller
{
	public function __construct(){
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if(!$value){
				if(!$request->ajax()){
					return redirect("/login");
				}
			}
			return $next($request);
		});
	}

	public function today(){
		
		$pedidosNovo = $this->filtroPedidos(date("Y-m-d"),
			date('Y-m-d', strtotime('+1 day')), 'nv');

		$pedidosAprovado = $this->filtroPedidos(date("Y-m-d"),
			date('Y-m-d', strtotime('+1 day')), 'ap');

		$pedidosRecusado = $this->filtroPedidos(date("Y-m-d"),
			date('Y-m-d', strtotime('+1 day')), 'rc');

		$pedidosReprovaco = $this->filtroPedidos(date("Y-m-d"),
			date('Y-m-d', strtotime('+1 day')), 'rp');

		$pedidosFinalizado = $this->filtroPedidos(date("Y-m-d"),
			date('Y-m-d', strtotime('+1 day')), 'fz');

		$pedidosFaturado = $this->pedidosFaturadosNoCaixa(date("Y-m-d"),
			date('Y-m-d', strtotime('+1 day')));

		$carrinho = $this->filtroPedidos(date("Y-m-d"),
			date('Y-m-d', strtotime('+1 day')), 'nv', '=');
		$rota = "/pedidosDelivery/mapa";

		return view('pedidosDelivery/list')
		->with('tipo', 'Pedidos de Hoje')
		->with('pedidosNovo', $pedidosNovo)
		->with('rota', $rota)
		->with('pedidosAprovado', $pedidosAprovado)
		->with('pedidosRecusado', $pedidosRecusado)
		->with('pedidosReprovaco', $pedidosReprovaco)
		->with('pedidosFinalizado', $pedidosFinalizado)
		->with('pedidosFaturado', $pedidosFaturado)
		->with('carrinho', $carrinho)
		->with('somaNovos', $this->somaPedidos($pedidosNovo))
		->with('somaAprovados', $this->somaPedidos($pedidosAprovado))
		->with('somaRecusados', $this->somaPedidos($pedidosRecusado))
		->with('somaReprovados', $this->somaPedidos($pedidosReprovaco))
		->with('somaFinalizados', $this->somaPedidos($pedidosFinalizado))
		->with('somaFaturados', $this->somaPedidos($pedidosFaturado))
		->with('carrinho', $this->somaCarrinho($carrinho))
		->with('title', 'Pedidos de Delivery');

	}

	private function somaPedidos($arr){
		$v = 0;
		foreach($arr as $r){

			$v += $r->somaItens();
		}
		return $v;
	}

	private function somaCarrinho($arr){
		$v = 0;
		foreach($arr as $r){
			$v += $r->somaCarrinho();
		}
		return $v;
	}

	public function filtro(Request $request){
		$pedidoId = (int) $request->pedido_id;
		if($pedidoId > 0){
			return $this->filtroPorNumero($pedidoId);
		}

		$dataInicial = $request->data_inicial;
		$dataFinal = $request->data_final;

		$pedidosNovo = $this->filtroPedidos($this->parseDate($dataInicial),
			$this->parseDate($dataFinal, true), 'nv');

		$pedidosAprovado = $this->filtroPedidos($this->parseDate($dataInicial),
			$this->parseDate($dataFinal, true), 'ap');

		$pedidosRecusado = $this->filtroPedidos($this->parseDate($dataInicial),
			$this->parseDate($dataFinal, true), 'rc');

		$pedidosReprovaco = $this->filtroPedidos($this->parseDate($dataInicial),
			$this->parseDate($dataFinal, true), 'rp');

		$pedidosFinalizado = $this->filtroPedidos($this->parseDate($dataInicial),
			$this->parseDate($dataFinal, true), 'fz');

		$pedidosFaturado = $this->pedidosFaturadosNoCaixa($this->parseDate($dataInicial),
			$this->parseDate($dataFinal, true));

		$carrinho = $this->filtroPedidos($this->parseDate($dataInicial),
			$this->parseDate($dataFinal, true), 'nv', '=');

		$rota = "/pedidosDelivery/mapa?data_inicial=$dataInicial&data_final=$dataFinal";

		return view('pedidosDelivery/list')
		->with('tipo', "Pedidos filtrados $dataInicial até $dataFinal")
		->with('pedidosNovo', $pedidosNovo)
		->with('rota', $rota)
		->with('pedidosAprovado', $pedidosAprovado)
		->with('pedidosRecusado', $pedidosRecusado)
		->with('pedidosReprovaco', $pedidosReprovaco)
		->with('pedidosFinalizado', $pedidosFinalizado)
		->with('pedidosFaturado', $pedidosFaturado)
		->with('somaNovos', $this->somaPedidos($pedidosNovo))
		->with('somaAprovados', $this->somaPedidos($pedidosAprovado))
		->with('somaRecusados', $this->somaPedidos($pedidosRecusado))
		->with('somaReprovados', $this->somaPedidos($pedidosReprovaco))
		->with('somaFinalizados', $this->somaPedidos($pedidosFinalizado))
		->with('somaFaturados', $this->somaPedidos($pedidosFaturado))
		->with('carrinho', $this->somaCarrinho($carrinho))
		->with('dataInicial', $dataInicial)
		->with('dataFinal', $dataFinal)
		->with('title', 'Pedidos de Delivery periodo '. $dataInicial . ' até ' . $dataFinal);
	}

	private function filtroPorNumero($pedidoId){
		$pedido = PedidoDelivery::find($pedidoId);
		$pedidosNovo = collect();
		$pedidosAprovado = collect();
		$pedidosRecusado = collect();
		$pedidosReprovaco = collect();
		$pedidosFinalizado = collect();
		$pedidosFaturado = collect();
		$aba = 'novos';
		$achou = false;

		if($pedido){
			$achou = true;
			$estado = (string) $pedido->estado;
			if($estado === 'ap'){
				$pedidosAprovado = collect([$pedido]);
				$aba = 'aprovados';
			}elseif($estado === 'rc'){
				$pedidosRecusado = collect([$pedido]);
				$aba = 'recusados';
			}elseif($estado === 'rp'){
				$pedidosReprovaco = collect([$pedido]);
				$aba = 'reprovados';
			}elseif($estado === 'fz'){
				$pedidosFinalizado = collect([$pedido]);
				$aba = 'finalizados';
			}elseif($estado === 'fd'){
				$pedidosFaturado = collect([$pedido]);
				$aba = 'faturados';
			}else{
				$pedidosNovo = collect([$pedido]);
				$aba = 'novos';
			}
		}

		return view('pedidosDelivery/list')
		->with('tipo', $achou ? 'Pedido #'.$pedidoId : 'Pedido #'.$pedidoId.' não encontrado')
		->with('pedidosNovo', $pedidosNovo)
		->with('rota', '/pedidosDelivery/mapa')
		->with('pedidosAprovado', $pedidosAprovado)
		->with('pedidosRecusado', $pedidosRecusado)
		->with('pedidosReprovaco', $pedidosReprovaco)
		->with('pedidosFinalizado', $pedidosFinalizado)
		->with('pedidosFaturado', $pedidosFaturado)
		->with('somaNovos', $this->somaPedidos($pedidosNovo))
		->with('somaAprovados', $this->somaPedidos($pedidosAprovado))
		->with('somaRecusados', $this->somaPedidos($pedidosRecusado))
		->with('somaReprovados', $this->somaPedidos($pedidosReprovaco))
		->with('somaFinalizados', $this->somaPedidos($pedidosFinalizado))
		->with('somaFaturados', $this->somaPedidos($pedidosFaturado))
		->with('carrinho', 0)
		->with('pedidoId', $pedidoId)
		->with('abaInicial', $aba)
		->with('pedidoNaoEncontrado', !$achou)
		->with('title', 'Pedido Delivery #'.$pedidoId);
	}

	public function verCarrinhos(){
		$pedidos = PedidoDelivery::
		where('estado', 'nv')
		->where('valor_total', 0)
		->get();

		return view('pedidosDelivery/carrinhos')
		->with('pedidos', $pedidos)
		->with('title', 'Carrinhos em Aberto');
	}

	public function verCarrinho($id){
		$pedido = PedidoDelivery::
		where('id', $id)
		->first();

		return view('pedidosDelivery/verCarrinho')
		->with('pedido', $pedido)
		->with('title', 'Itens do Carrinho Aberto');
	}

	public function push($id){
		$pedido = PedidoDelivery::
		where('id', $id)
		->first();

		return view('push/new')
		->with('pushJs', true)
		->with('titulo', $this->randomTitles())
		->with('mensagem', $this->randomMensagem($pedido))
		->with('title', 'Nova Push');
	}

	private function randomTitles(){
		$titles = [
			'Fecha seu carrinho conosco',
			'Vamos finaizar o pedido',
			'Não perca isso',
			'Não deixe de finalizar'
		];
		return $titles[rand(0,3)];
	}

	private function randomMensagem($pedido){
		$messages = [
			'Seu carrinho esta em, R$ '. number_format($pedido->somaItens(), 2),
			'Vamos fechar este pedido preparamos um desconto para você',
			'Finalize já este carrinho conosco, preparamos o melhor para você :)',
		];
		return $messages[rand(0,2)];
	}

	public function gerarQrCode($pedido){
		try{
			if(getenv("QRCODE_MAPS") == 1 && $pedido->endereco_id != null){
				$linkDeEntrega = getenv("PATH_URL") . "/rotaEntrega/$pedido->id";

				\QrCode::size(250)
				->format('png')
				->generate($linkDeEntrega, public_path('rotas/'.$pedido->id.'.png'));
			}
		}catch(\Exception $e){
			
		}
	}

	public function verPedido($id){
		$pedido = PedidoDelivery
		::where('id', $id)
		->first();

		$finazalido = ($pedido->estado == 'fd') || VendaCaixa::
		where('pedido_delivery_id', $id)
		->exists();

		$saldoSms = 0;
		$this->gerarQrCode($pedido);

		$smsKey = trim((string)(getenv('SMS_KEY') ?: ''));
		$smsAtivo = $smsKey !== '';

		// SMS so consulta saldo se chave configurada — nao quebra a tela se API falhar
		if($smsAtivo){
			try {
				$creditService = new CreditService($smsKey);
				$saldoSms = $creditService->get_my_credits();
			} catch (\Throwable $e) {
				$saldoSms = 0;
			}
		}

		$impressoraNome = '';
		$impressoraModelo = 80;
		try {
			$uid = function_exists('get_id_user') ? get_id_user() : null;
			$cfgCaixa = $uid ? \App\Models\ConfigCaixa::where('usuario_id', $uid)->first() : null;
			if(!$cfgCaixa){ $cfgCaixa = \App\Models\ConfigCaixa::first(); }
			if($cfgCaixa){
				$impressoraNome = $cfgCaixa->impressora_nome ?? '';
				$impressoraModelo = (int)($cfgCaixa->impressora_modelo ?? 80);
			}
		} catch (\Throwable $e) {}

		return view('pedidosDelivery/detalhe')
			->with('tipo', 'Detalhes do Pedido')
			->with('pedido', $pedido)
			->with('finazalido', $finazalido)
			->with('saldoSms', $saldoSms)
			->with('smsAtivo', $smsAtivo)
			->with('pedidoDeliveryJs', true)
			->with('impressora_nome', $impressoraNome)
			->with('impressora_modelo', $impressoraModelo)
			->with('title', 'Pedidos de Delivery');
	}

	public function alterarStatus($id){
		$item = ItemPedidoDelivery
		::where('id', $id)
		->first();

		$item->status = true;
		$item->save();
		return redirect("/pedidosDelivery/verPedido/".$item->pedido->id);
	}

	public function alterarPedido(Request $request){
		$id = $request->id;
		$tipo = $request->tipo;

		$pedido = PedidoDelivery
		::where('id', $id)
		->first();

		$valorRepasse = 0;

		$motoboys = Motoboy::all();
		if($pedido->endereco){
			if($pedido->endereco->bairro_id){
				$bairro = BairroDelivery::find($pedido->endereco->bairro_id);
				$valorRepasse = $bairro->valor_repasse;
			}
		}

		return view('pedidosDelivery/alterarEstado')
		->with('tipo', 'Detalhes do Pedido')
		->with('pedido', $pedido)
		->with('tipo', $tipo)
		->with('motoboys', $motoboys)
		->with('valorRepasse', $valorRepasse)
		->with('title', 'Pedidos de Delivery');
	}

	public function emAberto(){
		$value = session('user_logged');
		if(!$value){
			return response()->json("Erro", 401);
		}
		$pedidos = PedidoDelivery::
		where('estado', 'nv')
		->where('valor_total', '>', 0)
		->get();

		return response()->json(sizeof($pedidos), 200);
	}

	public function confirmarAlteracao(Request $request){
		$config = ConfigNota::first();

		if($config == null){

			session()->flash('mensagem_erro', 'Defina a configuração do emitente para continuar!');
			return redirect()->back();
		}

		$id = $request->id;
		$tipo = $request->tipo;

		$pedido = PedidoDelivery
		::where('id', $id)
		->first();

		if(!$pedido){
			session()->flash('mensagem_erro', 'Pedido nao encontrado.');
			return redirect('/pedidosDelivery');
		}

		// Regras de transicao de status
		// nv -> ap | rp  |  ap -> fz  |  fz -> rc | fd (fd so via caixa)
		// rc so apos finalizado (fz). fd nao aparece na listagem principal.
		$estadoAtual = $pedido->estado;
		if($tipo == 'cancelar'){
			if($estadoAtual == 'fd'){
				session()->flash('mensagem_erro', 'Pedido ja faturado no caixa. Nao e possivel cancelar.');
				return redirect()->back();
			}
			$pedido->estado = 'rp';
			$pedido->motivoEstado = $request->motivoEstado ?: 'Cancelado no caixa';
			$pedido->save();
			try {
				\DB::table('item_pedido_deliveries')->where('pedido_id', $pedido->id)->update(['status' => 1]);
			} catch (\Throwable $e) {}
			if($request->ajax() || $request->wantsJson()){
				return response()->json(['ok' => true, 'estado' => 'rp']);
			}
			session()->flash('mensagem_sucesso', 'Pedido cancelado.');
			return redirect()->back();
		}
		if($tipo == 'rc' && $estadoAtual != 'fz'){
			session()->flash('mensagem_erro', 'Recusa permitida apenas apos o pedido estar Finalizado (fz). Para pedidos novos use Reprovar.');
			return redirect()->back();
		}
		if($tipo == 'rp' && $estadoAtual != 'nv'){
			session()->flash('mensagem_erro', 'Reprovar e permitido apenas para pedidos Novos.');
			return redirect()->back();
		}
		if($tipo == 'fd'){
			session()->flash('mensagem_erro', 'Status Faturado (fd) e definido automaticamente ao concluir a venda no caixa.');
			return redirect()->back();
		}
		if($estadoAtual == 'fd'){
			session()->flash('mensagem_erro', 'Pedido ja faturado no caixa. Nao e possivel alterar o status.');
			return redirect()->back();
		}

		$valorEntrega = 0;
		// if($pedido->endereco_id != NULL){
		// 	$config = DeliveryConfig::first();
		// 	$valorEntrega = $config->valor_entrega;
		// }


		// Push ao cliente (webapp / app) — mensagens configuraveis no .env
		$msg = '';
		if($tipo == 'ap'){
			$msg = getenv('Mensagem_Pedido_Aprovado') ?: 'Seu pedido foi aprovado, esta sendo preparado para envio.';
		}
		if($tipo == 'rp'){
			$msg = getenv('Mensagem_Pedido_Reprovado') ?: 'Seu pedido foi reprovado por algum motivo :(';
		}
		if($tipo == 'fz'){
			$msg = getenv('Mensagem_Pedido_Finalizado') ?: 'Seu pedido foi finalizado. Obrigado!';
		}

		if(strlen($msg) > 0 && $pedido->cliente){
			try{
				$this->sendPushAlteracao($msg, $pedido->cliente);
			}catch(\Exception $e){
				\Log::warning('Falha push alteracao pedido '.$pedido->id.': '.$e->getMessage());
			}
		}


		$pedido->estado = $tipo;
		$pedido->motivoEstado = $request->motivoEstado ?? '';

		// Estorno automatico Mercado Pago (cartao/PIX) ao recusar/reprovar
		if(in_array($tipo, ['rp', 'rc'], true)){
			$forma = strtolower((string)($pedido->forma_pagamento ?? ''));
			if(in_array($forma, ['cartao', 'credito', 'debito', 'pix'], true) && !empty($pedido->mp_payment_id)){
				try{
					$mp = app(\App\Http\Controllers\MercadoPagoDeliveryController::class);
					$res = $mp->estornarPedido($pedido, $request->motivoEstado ?? 'Pedido recusado');
					if(!empty($res['ok'])){
						session()->flash('mensagem_sucesso', 'Pedido recusado/reprovado. A devolucao do valor pago (cartao/PIX) foi solicitada no Mercado Pago.');
						\Log::info('Estorno MP pedido '.$pedido->id.': '.json_encode($res));
					}else{
						session()->flash('mensagem_erro', 'Pedido atualizado, mas a devolucao automatica falhou: '.($res['message'] ?? 'erro').'. Verifique no Mercado Pago.');
						\Log::warning('Falha estorno MP pedido '.$pedido->id.': '.json_encode($res));
					}
				}catch(\Exception $e){
					\Log::error('Excecao estorno MP pedido '.$pedido->id.': '.$e->getMessage());
					session()->flash('mensagem_erro_extra', 'Erro ao estornar: '.$e->getMessage());
				}
			}
		}

		$pedido->save();

		// Ao APROVAR: itens ficam pendentes para a cozinha (status = 0)
		if($tipo == 'ap'){
			foreach($pedido->itens as $item){
				$item->status = false;
				$item->save();
			}
		}

		$observacao = "Pedido: " . $pedido->id . ", Cliente: " . $pedido->cliente->nome . " " 
		.$pedido->cliente->sobre_nome .
		($pedido->endereco_id !=  NULL ? 
			" - Endereço: " . $pedido->endereco->rua .", " . $pedido->endereco->numero ." - "
			.$pedido->endereco->bairro() . " | " . $pedido->endereco->referencia : '');

		if(isset($request->motoboy_id) && isset($request->valor_repasse)){
			PedidoMotoboy::create([
				'motoboy_id' => $request->motoboy_id, 
				'pedido_id' => $pedido->id,
				'valor' => $request->valor_repasse,
				'status' => 0
			]);
		}

		if($tipo == 'fz'){
			// Apenas altera status para Finalizado (fz). NAO abre o PDV.
			session()->flash('mensagem_sucesso', 'Pedido #'.$pedido->id.' marcado como Finalizado.');
			return redirect('/pedidosDelivery/verPedido/'.$pedido->id);
		}else{

			session()->flash('mensagem_sucesso', 'Pedido Alterado!');
			return redirect('/pedidosDelivery');
		}

	}


	public function sendPushAlteracao($msg, $cliente){
		if(!$cliente){
			return;
		}

		$tokens = [];

		// App (TokenClienteDelivery)
		foreach($cliente->tokens as $t){
			if(!empty($t->token) && strlen(trim($t->token)) > 8){
				$tokens[] = trim($t->token);
			}
			if(!empty($t->user_id) && is_string($t->user_id) && strlen($t->user_id) > 20){
				$tokens[] = trim($t->user_id);
			}
		}

		// Webapp (TokenWeb)
		foreach($cliente->tokensWeb as $t){
			if(!empty($t->token) && strlen(trim($t->token)) > 8){
				$tokens[] = trim($t->token);
			}
		}

		$tokens = array_values(array_unique($tokens));
		if(count($tokens) === 0){
			\Log::info('Push alteracao: cliente '.$cliente->id.' sem tokens');
			return;
		}

		$data = [
			'heading' => [
				'en' => getenv('Mensagem_Push_Pedido_Titulo') ?: 'Atualizacao do pedido'
			],
			'content' => [
				'en' => $msg
			],
			'image' => '',
			'referencia_produto' => 0,
		];

		$this->sendMessageOneSignal($data, $tokens);
	}

	private function addAtributes($itens){
		$temp = [];
		foreach($itens as $i){
			$i->produto;

			$valorAdicional = 0;

			foreach($i->itensAdicionais as $ad){
				$valorAdicional += $ad->adicional->valor;
			}

			$i->valorAdicional = $valorAdicional;
			$somaValores = 0;
			if(sizeof($i->sabores) > 0){
				$i->sabores;

				$maiorValor = 0;

				foreach($i->sabores as $sb){

					
					$sb->produto->produto;
					
					$v = $sb->maiorValor($sb->sabor_id, $i->tamanho_id);
					$somaValores += $v;
					if($v > $maiorValor) $maiorValor = $v;


				}
				if(getenv("DIVISAO_VALOR_PIZZA") == 1){
					$maiorValor = $somaValores/sizeof($i->sabores);
				}

				$i->maiorValor = $maiorValor;
			}else{
				$i->produto->valor_venda = $i->produto->valor;
			}
			try {
				if($i->produto && $i->produto->produto){
					$i->produto_id = $i->produto->produto->id;
					$i->produto_id_pdv = $i->produto->produto->id;
					$i->produto->nome = $i->produto->produto->nome;
					if(!isset($i->produto->valor_venda) || $i->produto->valor_venda === null){
						$i->produto->valor_venda = $i->produto->valor;
					}
				} elseif($i->produto && !empty($i->produto->produto_id)) {
					$i->produto_id = (int)$i->produto->produto_id;
					$i->produto_id_pdv = (int)$i->produto->produto_id;
				}
			} catch (\Exception $e) {}
			try {
				if(!isset($i->valor) || $i->valor === null || $i->valor === ''){
					$base = 0;
					if(isset($i->maiorValor)) $base = (float)$i->maiorValor;
					elseif(isset($i->produto->valor_venda)) $base = (float)$i->produto->valor_venda;
					elseif(isset($i->produto->valor)) $base = (float)$i->produto->valor;
					$i->valor = $base + (float)($i->valorAdicional ?? 0);
				}
			} catch (\Exception $e) {}
			$i->quantidade = (float) str_replace(',', '.', (string)($i->quantidade ?? 1));
			if($i->quantidade <= 0) $i->quantidade = 1;
			array_push($temp, $i);
		}
    	// echo json_encode($temp);
		return $temp;
	}

	public function irParaFrenteCaixa($id){

		$pedido = PedidoDelivery
		::where('id', $id)
		->first();

		$config = ConfigNota::first();
		$tiposPagamento = VendaCaixa::tiposPagamento();

		$observacao = "Pedido: " . $pedido->id . ", Cliente: " . $pedido->cliente->nome . " " 
		.$pedido->cliente->sobre_nome .
		($pedido->endereco_id !=  NULL ? 
			" - Endereço: " . $pedido->endereco->rua .", " . $pedido->endereco->numero ." - "
			.$pedido->endereco->bairro() : '');

		// if($pedido)
		$certificado = Certificado::first();
		$usuario = Usuario::find(get_id_user());

		$produtos = Produto::orderBy('nome')->get();
		foreach($produtos as $p){
			$p->listaPreco;
		}
		$categorias = Categoria::orderBy('nome')->get();
		$clientes = Cliente::orderBy('razao_social')->get();
		$tiposPagamentoMulti = VendaCaixa::tiposPagamentoMulti();

		$atalhos = ConfigCaixa::
		where('usuario_id', get_id_user())
		->first();
		
		return view('frontBox/main')
		->with('itens', $this->addAtributes($pedido->itens))
		->with('valor_total', $pedido->valor_total)
		->with('delivery_id', $pedido->id)
		->with('frenteCaixa', true)
		->with('tiposPagamento', $tiposPagamento)
		->with('usuario', $usuario)
		->with('atalhos', $atalhos)
		->with('produtos', $produtos)
		->with('categorias', $categorias)
		->with('tiposPagamentoMulti', $tiposPagamentoMulti)
		->with('clientes', $clientes)
		->with('certificado', $certificado)
		->with('config', $config)
		->with('observacao', $observacao)
		->with('title', 'Finalizar Comanda '.$id);
		
	}

	private function parseDate($date, $plusDay = false){
		if($plusDay == false)
			return date('Y-m-d', strtotime(str_replace("/", "-", $date)));
		else
			return date('Y-m-d', strtotime("+1 day",strtotime(str_replace("/", "-", $date))));
	}

	private function filtroPedidos($dataInicial, $dataFinal, $estado, $sinal = '>'){
		$pedidos = PedidoDelivery::
		whereBetween('data_registro', [$dataInicial, 
			$dataFinal])
		->where('estado', $estado)
		->where('valor_total', $sinal, 0)
		->get();
		return $pedidos;
	}

	private function pedidosFaturadosNoCaixa($dataInicial, $dataFinal){
		$ids = PedidoDelivery::where('estado', 'fd')
			->whereBetween('data_registro', [$dataInicial, $dataFinal])
			->where('valor_total', '>', 0)
			->pluck('id')
			->all();

		try {
			$vendas = VendaCaixa::whereBetween('data_registro', [$dataInicial, $dataFinal])
				->get(['id', 'pedido_delivery_id', 'observacao']);
			foreach ($vendas as $v) {
				$pid = (int) $v->pedido_delivery_id;
				if ($pid <= 0 && preg_match('/Pedido:\s*(\d+)/', (string) $v->observacao, $m)) {
					$pid = (int) $m[1];
					if ($pid > 0) {
						try {
							\DB::table('venda_caixas')->where('id', $v->id)->update(['pedido_delivery_id' => $pid]);
						} catch (\Throwable $e) {}
					}
				}
				if ($pid <= 0) continue;
				$ids[] = $pid;
				try {
					\DB::table('pedido_deliveries')->where('id', $pid)->where('estado', 'fz')->update([
						'estado' => 'fd',
						'updated_at' => date('Y-m-d H:i:s'),
					]);
				} catch (\Throwable $e) {}
			}
		} catch (\Throwable $e) {}

		$ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
		if (!$ids) {
			return collect();
		}
		return PedidoDelivery::whereIn('id', $ids)
			->where('estado', 'fd')
			->orderBy('id', 'desc')
			->get();
	}

	public function print($id){
		$pedido = PedidoDelivery::where('id', $id)->first();
		if(!$pedido){
			return response('Pedido nao encontrado', 404)
				->header('Content-Type', 'text/plain; charset=utf-8');
		}
		try {
			$pedido->load(['itens.produto.produto', 'cliente', 'endereco']);
		} catch (\Throwable $e) {
			try { $pedido->load(['itens', 'cliente', 'endereco']); } catch (\Throwable $e2) {}
		}
		$ped = new PedidoPrint($pedido);
		$body = method_exists($ped, 'renderEscPos') ? $ped->renderEscPos() : $ped->render();
		$body = $this->viaNaOrdem($body);
		return response($body)
			->header('Content-Type', 'text/plain; charset=utf-8');
	}

	private function textoDaVia($body){
		$out = '';
		$len = strlen($body);
		for ($i = 0; $i < $len; $i++) {
			$o = ord($body[$i]);
			if ($o === 0x1B) {
				$n = ($i + 1 < $len) ? ord($body[$i + 1]) : 0;
				if ($n === 0x40) { $i += 1; continue; }
				$umByte = [0x21, 0x32, 0x33, 0x45, 0x47, 0x4A, 0x4D, 0x61, 0x64, 0x74, 0x7B];
				if (in_array($n, $umByte, true)) { $i += 2; continue; }
				if ($n >= 0x20 && $n <= 0x2F) { $i += 3; continue; }
				$i += 1;
				continue;
			}
			if ($o === 0x1D) {
				$n = ($i + 1 < $len) ? ord($body[$i + 1]) : 0;
				if ($n === 0x56) {
					$m = ($i + 2 < $len) ? ord($body[$i + 2]) : 0;
					$i += ($m === 0x41 || $m === 0x42) ? 3 : 2;
					continue;
				}
				$i += 2;
				continue;
			}
			if ($o === 0x1C) { $i += 2; continue; }
			if ($o === 0x0A || $o === 0x0D || ($o >= 0x20 && $o <= 0x7E)) {
				$out .= $body[$i];
			}
		}
		return $out;
	}

	private function viaNaOrdem($body){
		$body = (string) $body;
		if ($body === '' || strncmp($body, '%PDF', 4) === 0) {
			return $body;
		}
		$clean = $this->textoDaVia($body);
		if (stripos($clean, 'PEDIDO DELIVERY') === false) {
			return $body;
		}
		$brutas = preg_split('/\r\n|\r|\n/', $clean);
		$linhas = [];
		foreach ($brutas as $l) {
			$l = preg_replace('/^[@aMV]+(?=(?:PEDIDO|CLIENTE|DATA|ITENS|QTD|PRODUTOS|TAXA|TOTAL|OBS|PAGAMENTO|ENDERECO|BAIRRO|REF|OBRIGADO|\+|-|\d))/i', '', $l);
			if (trim($l) === '' || preg_match('/^[@aMV]+$/', trim($l))) continue;
			$linhas[] = rtrim($l, " \t");
		}

		$titulo = '';
		$data = '';
		$cliente = '';
		$telefone = '';
		$addr = [];
		$meio = [];
		$totais = [];
		$pagamentos = [];
		$obs = '';
		$obrigado = 'OBRIGADO PELA PREFERENCIA!';
		$pegandoEndereco = false;

		$eSecao = function ($u) {
			return (bool) preg_match('/^(DATA|CLIENTE|TELEFONE|OBS|PAGAMENTO|DINHEIRO|CARTAO|PIX|CREDITO|DEBITO|NAO INFORMADO|TROCO|ITENS|QTD ITENS|PRODUTOS|TAXA|TOTAL|DESCONTO|ACRESCIMO)\b/', $u)
				|| strpos($u, 'PEDIDO DELIVERY') !== false
				|| strpos($u, 'OBRIGADO') !== false
				|| preg_match('/^-{6,}$/', $u);
		};

		foreach ($linhas as $l) {
			$u = strtoupper(trim($l));
			if ($pegandoEndereco) {
				if ($eSecao($u)) {
					$pegandoEndereco = false;
				} else {
					$addr[] = trim($l);
					continue;
				}
			}
			if (strpos($u, 'PEDIDO DELIVERY') !== false) {
				$titulo = trim($l);
			} elseif (preg_match('/^DATA\b/', $u)) {
				$data = trim($l);
			} elseif (preg_match('/^CLIENTE\b/', $u)) {
				$cliente = trim($l);
			} elseif (preg_match('/^TELEFONE\b/', $u)) {
				$telefone = trim($l);
			} elseif (preg_match('/^ENDERECO\b/', $u)) {
				if (preg_match('/^ENDERECO\s*:\s*(.+)$/i', trim($l), $m)) {
					$addr[] = trim($m[1]);
				}
				$pegandoEndereco = true;
			} elseif (preg_match('/^OBS\b/', $u)) {
				$obs = rtrim($l);
			} elseif (preg_match('/^(PAGAMENTO|DINHEIRO|CARTAO|PIX|CREDITO|DEBITO|NAO INFORMADO|TROCO)\b/', $u)) {
				$pagamentos[] = rtrim($l);
			} elseif (strpos($u, 'OBRIGADO') !== false) {
				$obrigado = trim($l);
			} elseif (preg_match('/^(QTD ITENS|PRODUTOS|TAXA|TOTAL|DESCONTO|ACRESCIMO)\b/', $u)) {
				$totais[] = rtrim($l);
			} else {
				$meio[] = rtrim($l);
			}
		}

		if ($data !== '' && preg_match('/^DATA\s*:?\s*(.+)$/i', $data, $m)) {
			$valor = trim($m[1]);
			if (preg_match('/(\d{2}\/\d{2}\/\d{4})\s+(\d{2}:\d{2})/', $valor, $dh)) {
				$data = 'DATA:'.$dh[1].' - HORA:'.$dh[2];
			} else {
				$data = 'DATA:'.$valor;
			}
		}

		$blocoEnd = [];
		$temRua = false;
		foreach ($addr as $a) {
			$au = strtoupper($a);
			if (!$temRua && !preg_match('/^(BAIRRO|REF|COMPLEMENTO|CIDADE|CEP)\b/', $au)) {
				$blocoEnd[] = 'ENDERECO:'.$a;
				$temRua = true;
			} else {
				$blocoEnd[] = $a;
			}
		}

		$out = [];
		if ($data !== '') $out[] = $data;
		if ($cliente !== '') $out[] = $cliente;
		if ($telefone !== '') $out[] = $telefone;
		foreach ($blocoEnd as $e) $out[] = $e;
		foreach ($meio as $m) $out[] = $m;
		foreach ($totais as $t) $out[] = $t;
		foreach ($pagamentos as $p) $out[] = $p;
		if ($obs !== '') $out[] = $obs;

		$tituloEsc = '';
		if ($titulo !== '') {
			$tituloEsc = "\x1B\x61\x01"."\x1B\x21\x10".$titulo."\n"."\x1B\x21\x00"."\x1B\x61\x00";
		}
		$rodape = "\n"."\x1B\x61\x01".$obrigado."\n"."\x1B\x61\x00";
		// Epson: a guilhotina fica acima da cabeca. Avanca o papel para nao cortar o agradecimento.
		$avanco = "\x1B\x64".chr(8);

		return "\x1B\x40".$tituloEsc.implode("\n", $out).$rodape.$avanco."\x1D\x56".chr(0);
	}

	public function reimprimir($id){
		$pedido = PedidoDelivery::where('id', $id)->first();
		if(!$pedido){
			session()->flash('mensagem_erro', 'Pedido nao encontrado');
			return redirect('/pedidosDelivery');
		}

		$atalhos = \App\Models\ConfigCaixa::where('usuario_id', get_id_user())->first();
		if(!$atalhos || empty($atalhos->impressora_nome)){
			$atalhos = \App\Models\ConfigCaixa::where('impressora_nome', '!=', '')->first();
		}
		$impressora = ($atalhos && !empty($atalhos->impressora_nome)) ? $atalhos->impressora_nome : '';
		$papel = ($atalhos && !empty($atalhos->impressora_modelo)) ? (int)$atalhos->impressora_modelo : 80;
		$urlPrint = url('/pedidosDelivery/print/'.$pedido->id.'?raw=1');
		$voltar = url('/pedidosDelivery/verPedido/'.$pedido->id);

		$html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Imprimindo...</title>';
		$html .= '<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>';
		$html .= '<script src="'.url('/js/qz-pdv.js').'?v=frente2"></script>';
		$html .= '</head><body style="font-family:sans-serif;padding:24px;">';
		$html .= '<p id="msg">Reimprimindo via do pedido #'.(int)$pedido->id.'...</p>';
		$html .= '<script>';
		$html .= 'var impressora = '.json_encode($impressora).';';
		$html .= 'var papel = '.json_encode($papel).';';
		$html .= 'var pdfUrl = '.json_encode($urlPrint).';';
		$html .= 'var voltar = '.json_encode($voltar).';';
		$html .= 'function done(){ setTimeout(function(){ window.location.href = voltar; }, 800); }';
		$html .= 'if(!impressora || typeof QzPdv === "undefined"){ document.getElementById("msg").innerText = "Impressora/QZ indisponivel. Voltando..."; done(); }';
		$html .= 'else { QzPdv.printPdfUrl(impressora, pdfUrl, papel).then(function(){ document.getElementById("msg").innerText = "Impresso!"; done(); }).catch(function(err){ console.error(err); document.getElementById("msg").innerText = "Falha QZ. Voltando..."; done(); }); }';
		$html .= '</script>';
		$html .= '<p><a href="'.$voltar.'">Voltar ao pedido</a></p>';
		$html .= '</body></html>';
		return response($html);
	}

	public function sendSms(Request $request){

		$phone = $request['telefone'];
		$msg = $request['texto'];
		$res = $this->sendGo($phone, $msg);
		echo json_encode($res);
	}

	private function sendGo($phone, $msg){
		$nomeEmpresa = getenv('SMS_NOME_EMPRESA');
		$nomeEmpresa = str_replace("_", " ",  $nomeEmpresa);
		$nomeEmpresa = str_replace("_", " ",  $nomeEmpresa);
		$content = $msg . " Att, $nomeEmpresa";
		$textMessageService = new TextMessageService(getenv('SMS_KEY'));
		$res = $textMessageService->send("Sender", $content, [$phone]);
		return $res;
	}

	public function sendPush(Request $request){
		$cliente = ClienteDelivery::where('id', $request->cliente)
		->first();
		$tkTemp = [];
		if(count($cliente->tokens) > 0){
			foreach($cliente->tokens as $t){
				if(!in_array($t->token, $tkTemp)){

					array_push($tkTemp, $t->user_id);
				}
			}

			$data = [
				'heading' => [
					"en" => $request->titulo
				],
				'content' => [
					"en" => $request->texto
				],
				'image' => $request->imagem ?? '',
				'referencia_produto' => 0,
			];

			$this->sendMessageOneSignal($data, $tkTemp);
		}
		echo json_encode('sucesso');

	}

	public function sendPushWeb(Request $request){
		$cliente = ClienteDelivery::where('id', $request->cliente)
		->first();
		$tkTemp = [];
		if(sizeof($cliente->tokensWeb) > 0){
			foreach($cliente->tokensWeb as $t){
				if(!in_array($t->token, $tkTemp)){

					array_push($tkTemp, $t->token);
				}
			}

			$data = [
				'heading' => [
					"en" => $request->titulo
				],
				'content' => [
					"en" => $request->texto
				],
				'image' => $request->imagem ?? '',
				'referencia_produto' => 0,
			];

			$this->sendMessageOneSignal($data, $tkTemp);
		}
		echo json_encode('sucesso');

	}

	public function sendMessageOneSignal($data, $tokens = null){
		$appId = getenv('ONE_SIGNAL_APP_ID');
		$apiKey = trim((string) getenv('ONE_SIGNAL_KEY'));
		if(empty($appId) || empty($apiKey)){
			\Log::warning('OneSignal: ONE_SIGNAL_APP_ID ou ONE_SIGNAL_KEY ausente no .env');
			return json_encode(['errors' => ['keys missing']]);
		}

		$authHeader = (stripos($apiKey, 'Basic ') === 0 || stripos($apiKey, 'Key ') === 0)
			? $apiKey
			: ('Key '.$apiKey);

		$base = [
			'app_id' => $appId,
			'contents' => $data['content'],
			'headings' => $data['heading'],
			'large_icon' => rtrim(getenv('PATH_URL') ?: '', '/').'/imgs/logo.png',
			'small_icon' => 'notification_icon'
		];

		if(!empty($data['image'])){
			$base['big_picture'] = $data['image'];
			$base['chrome_web_image'] = $data['image'];
		}

		if(!empty($data['referencia_produto']) && $data['referencia_produto'] > 0){
			$base['web_url'] = rtrim(getenv('PATH_URL') ?: '', '/').'/cardapio/verProduto/'.$data['referencia_produto'];
		}

		$tentativas = [];
		if($tokens === null){
			$tentativas[] = array_merge($base, ['included_segments' => ['Subscribed Users']]);
			$tentativas[] = array_merge($base, ['included_segments' => ['All']]);
		}else{
			$lista = array_values(array_slice($tokens, 0, 2000));
			$tentativas[] = array_merge($base, ['include_subscription_ids' => $lista]);
			$tentativas[] = array_merge($base, ['include_player_ids' => $lista]);
		}

		$last = null;
		foreach($tentativas as $fields){
			$payload = json_encode($fields);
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
			$last = $response;
			$json = json_decode($response, true);
			if(is_array($json) && !empty($json['id'])){
				$rec = isset($json['recipients']) ? (int)$json['recipients'] : -1;
				if($rec !== 0){
					return $response;
				}
			}
		}
		\Log::info('OneSignal resposta final: '.$last);
		return $last;
	}

	public function frente(){

		$itens = ItemPedidoDelivery::
		selectRaw('count(*) as qtd, produto_id')
		->groupBy('produto_id')
		->orderBy('qtd', 'desc')
		->limit(12)
		->get();

		$destaques = [];
		foreach($itens as $i){
			$p = ProdutoDelivery::find($i->produto_id);
			array_push($destaques, $p);
		}

		$config = DeliveryConfig::first();
		$bairros = BairroDelivery::orderBy('nome')->get();
		$clientes = ClienteDelivery::orderBy('nome')->get();
		$produtos = ProdutoDelivery::all();
		foreach($produtos as $p){
			$p->produto;
		}
		$tamanhos = TamanhoPizza::all();
		$adicionais = ComplementoDelivery::all();
		foreach($adicionais as $a){
			$a->nome = $a->nome();
		}

		$pizzas = [];

		foreach($produtos as $p){
			if($p->delivery){
				$p->delivery->pizza;

				foreach($p->delivery->pizza as $pz){
					$pz->tamanho;
				}
				if(sizeof($p->delivery->pizza) > 0){
					array_push($pizzas, $p);
				}

			} 
		}

		$categorias = CategoriaProdutoDelivery::all();
		if($config != null){
			return view('pedidosDelivery/frente')
			->with('frentePedidoDeliveryJs', true)
			->with('config', $config)
			->with('bairros', $bairros)
			->with('produtos', $produtos)
			->with('pizzas', $pizzas)
			->with('clientes', $clientes)
			->with('categorias', $categorias)
			->with('tamanhos', $tamanhos)
			->with('destaques', $destaques)
			->with('adicionais', $adicionais)
			->with('title', 'Frente de Pedido');
		}else{

			session()->flash('mensagem_erro', 'Defina as configurações!');
			return redirect('/configDelivery');
		}

	}

	public function clientes(){
		$clientes = ClienteDelivery::all();
		$arr = array();
		foreach($clientes as $c){
			$t = str_replace(" ", "", $c->celular);
			$t = str_replace("-", "", $t);
			$arr[$c->id. ' - ' .$c->nome . ' | ' . $t ] = null;
                //array_push($arr, $temp);
		}
		return response()->json($arr, 200);
	}

	public function abrirPedidoCaixa(Request $request){

		if(isset($request->cliente)){
			$pedidoEmAberto = PedidoDelivery::where('estado', 'nv')
			->where('cliente_id', $request->cliente)
			->first();
			if($pedidoEmAberto == null){
				$pedido = PedidoDelivery::create([
					'cliente_id' => $request->cliente,
					'valor_total' => 0,
					'telefone' => '',
					'observacao' => '',
					'forma_pagamento' => '',
					'estado'=> 'nv',
					'motivoEstado'=> '',
					'endereco_id' => NULL,
					'troco_para' => 0,
					'desconto' => 0,
					'cupom_id' => NULL,
					'app' => false
				]);
				return response()->json($pedido, 200);

			}else{
				session()->flash('mensagem_erro', 'Este cliente possui um pedido em aberto, PEDIDO ' . $pedidoEmAberto->id. '!');
				return response()->json($pedidoEmAberto, 200);

			}
		}
		return response()->json(false, 403);

	}

	public function novoClienteDeliveryCaixa(Request $request){
		$cli = ClienteDelivery::create(
			[
				'nome' => $request->nome,
				'sobre_nome' => $request->sobre_nome,
				'celular' => $request->celular ?? '',
				'email' => '',
				'token' => '',
				'ativo' => 1,
				'senha' => md5($request->senha),
				'referencia' => $request->referencia ?? ''
			]
		);
		if($cli){
			// novo cliente renderiza nova view caixa
			$cliente = ClienteDelivery::find($cli->id);
			$pedido = PedidoDelivery::create([
				'cliente_id' => $cliente->id,
				'valor_total' => 0,
				'telefone' => '',
				'observacao' => '',
				'forma_pagamento' => '',
				'estado'=> 'nv',
				'motivoEstado'=> '',
				'endereco_id' => NULL,
				'troco_para' => 0,
				'desconto' => 0,
				'cupom_id' => NULL,
				'app' => false
			]);
			// criou o pedido
			if($pedido){
				return redirect('pedidosDelivery/frenteComPedido/'.$pedido->id);
			}
		}else{
			return redirect('pedidosDelivery/frenteErro');
		}
	}

	public function frenteComPedido($id){
		$pedido = PedidoDelivery::find($id);

		$clientes = ClienteDelivery::orderBy('nome')->get();
		if($pedido->estado == 'ap' || $pedido->valor_total > 0){
			return redirect('/pedidosDelivery/verPedido/' . $pedido->id);
		}
		$config = DeliveryConfig::first();
		$bairros = BairroDelivery::orderBy('nome')->get();

		$produtos = ProdutoDelivery::
		select('produto_deliveries.*')
		->join('produtos', 'produtos.id', '=', 'produto_deliveries.produto_id')
		->orderBy('produtos.nome')
		->get();
		foreach($produtos as $p){
			$p->produto;
		}
		$tamanhos = TamanhoPizza::all();
		$adicionais = ComplementoDelivery::all();
		foreach($adicionais as $a){
			$a->nome = $a->nome();
		}

		$valorEntrega = 0;

		if($pedido->endereco){
			if($config->usar_bairros){
				$bairro = BairroDelivery::find($pedido->endereco->bairro_id);
				$valorEntrega = $bairro->valor_entrega;
			}else{
				$valorEntrega = $config->valor_entrega;
			}
		}

		$pizzas = [];

		foreach($produtos as $p){

			$p->pizza;
			$p->produto;

			foreach($p->pizza as $pz){
				$pz->tamanho;
			}
			if(sizeof($p->pizza) > 0){
				array_push($pizzas, $p);
			}


		}

		$itens = ItemPedidoDelivery::
		selectRaw('count(*) as qtd, produto_id')
		->groupBy('produto_id')
		->orderBy('qtd', 'desc')
		->limit(12)
		->get();

		$destaques = [];
		foreach($itens as $i){
			$p = ProdutoDelivery::find($i->produto_id);
			array_push($destaques, $p);
		}

		$categorias = CategoriaProdutoDelivery::all();

		return view('pedidosDelivery/frente')
		->with('frentePedidoDeliveryJs', true)
		->with('frentePedidoDeliveryPedidoJs', true)
		->with('pedido', $pedido)
		->with('config', $config)
		->with('categorias', $categorias)
		->with('destaques', $destaques)
		->with('produtos', $produtos)
		->with('pizzas', $pizzas)
		->with('bairros', $bairros)
		->with('adicionais', $adicionais)
		->with('tamanhos', $tamanhos)
		->with('clientes', $clientes)
		->with('valorEntrega', $valorEntrega)
		->with('title', 'Frente de Pedido');

	}

	public function setEnderecoCaixa(Request $request){
		$pedido = PedidoDelivery::find($request->pedido_id);
		$pedido->endereco_id = $request->endereco;
		if($request->endereco == 'NULL') $pedido->endereco_id = NULL;
		$pedido->save();
		return response()->json($pedido, 200);
	}

	public function novoEnderecoClienteCaixa(Request $request){
		$pedido = PedidoDelivery::find($request->pedido_id);

		$endereco = EnderecoDelivery::create(
			[
				'cliente_id' => $pedido->cliente_id,
				'rua' => $request->rua ?? '',
				'numero' => $request->numero ?? '',
				'bairro' => $request->bairro ?? '',
				'bairro_id' => $request->bairro_id ?? 0,
				'referencia' => $request->referencia ?? '',
				'latitude' => '',
				'longitude' => ''
			]
		);

		$pedido->endereco_id = $endereco->id;
		$pedido->save();
		return redirect('/pedidosDelivery/frenteComPedido/'.$pedido->id);
	}

	public function saveItemCaixa(Request $request){
		$pedido = PedidoDelivery::find($request->pedido_id);

		$this->_validateItem($request);

		$produto = $request->input('produto');
		$produto = explode("-", $produto);
		$produto = $produto[0];

		$result = ItemPedidoDelivery::create([
			'pedido_id' => $pedido->id,
			'produto_id' => $produto,
			'quantidade' => str_replace(",", ".", $request->quantidade),
			'status' => false,
			'tamanho_id' => $request->tamanho_pizza_id ?? NULL,
			'observacao' => $request->observacao ?? '',
			'valor' => str_replace(",", ".", $request->valor)
		]);

		$saborDup = false;
		if($request->tamanho_pizza_id && $request->sabores_escolhidos){
			$saborDup = false;

			$sabores = explode(",", $request->sabores_escolhidos);
			if(count($sabores) > 0){
				foreach($sabores as $sab){
					$prod = ProdutoDelivery
					::where('id', $sab)
					->first();

					$item = ItemPizzaPedido::create([
						'item_pedido' => $result->id,
						'sabor_id' => $prod->id,
					]);

					if($prod->id == $produto) $saborDup = true;
				}
			}else{
				$item = ItemPizzaPedido::create([
					'item_pedido' => $result->id,
					'sabor_id' => $produto_id,
				]);
			}
		}

		if(!$saborDup && $request->tamanho_pizza_id){

			$item = ItemPizzaPedido::create([
				'item_pedido' => $result->id,
				'sabor_id' => $produto,
			]);

		}

		else if($request->tamanho_pizza_id){

			$item = ItemPizzaPedido::create([
				'item_pedido' => $result->id,
				'sabor_id' => $produto,
			]);
		}


		if($request->adicioanis_escolhidos){
			$adicionais = explode(",", $request->adicioanis_escolhidos);
			foreach($adicionais as $id){

				$id = (int)$id;

				$adicional = ComplementoDelivery
				::where('id', $id)
				->first();


				$item = ItemPedidoComplementoDelivery::create([
					'item_pedido_id' => $result->id,
					'complemento_id' => $adicional->id,
					'quantidade' => str_replace(",", ".", $request->quantidade),
				]);
			}
		}

		session()->flash('mensagem_sucesso', 'Item Adicionado!');
		return redirect()->back();

	}

	private function _validateItem(Request $request){
		$validaTamanho = false;
		if($request->input('produto')){
			$produto = $request->input('produto');
			$produto = explode("-", $produto);
			$produto = $produto[0];

			$p = ProdutoDelivery::
			where('id', $produto)
			->first();

			if(strpos(strtolower($p->categoria->nome), 'izza') !== false){
				$validaTamanho = true;
			}
		}
		$rules = [
			'produto' => 'required',
			'quantidade' => 'required',
			'tamanho_pizza_id' => $validaTamanho ? 'required' : '',
		];

		$messages = [
			'produto.required' => 'O campo produto é obrigatório.',
			'produto.min' => 'Clique sobre o produto desejado.',
			'quantidade.required' => 'O campo quantidade é obrigatório.',
			'tamanho_pizza_id.required' => 'Selecione um tamanho.',
		];

		$this->validate($request, $rules, $messages);
	}

	public function produtos(){
		$products = ProdutoDelivery::all();
		$arr = array();
		foreach($products as $p){
			if($p->status){
				$arr[$p->id. ' - ' .$p->produto->nome] = null;
			}
                //array_push($arr, $temp);
		}
		echo json_encode($arr);
	}

	public function deleteItem($id){
		$item = ItemPedidoDelivery::find($id);
		$pedidoId = $item->pedido->id;
		$item->delete();

		session()->flash('mensagem_sucesso', 'Item Removido!');
		return redirect('/pedidosDelivery/frenteComPedido/'.$pedidoId);
	}

	public function getProdutoDelivery($id){
		$produto = ProdutoDelivery::find($id);
		foreach($produto->pizza as $tp){
			$tp->tamanho;
		}
		$produto->produto;
		return response()->json($produto, 200);
	}

	public function frenteComPedidoFinalizar(Request $request){
		$pedido = PedidoDelivery::find($request->pedido_id);
		if(!$pedido){
			session()->flash('mensagem_erro', 'Pedido nao encontrado');
			return redirect('/pedidosDelivery');
		}

		$total = $pedido->somaItens();
		if($pedido->endereco_id != NULL){
			$config = DeliveryConfig::first();
			$total -= $config->valor_entrega;
		}

		$total += str_replace(",", ".", $request->taxa_entrega);

		$pedido->valor_total = $total;
		$pedido->estado = 'ap';
		$pedido->telefone = $request->telefone;
		$forma = strtolower(trim((string) $request->forma_pagamento));
		if (!in_array($forma, ['dinheiro', 'cartao', 'pix', 'nao_informado', 'credito', 'debito'], true)) {
			$forma = 'nao_informado';
		}
		$pedido->forma_pagamento = $forma;
		$pedido->troco_para = ($forma === 'dinheiro' && $request->troco_para)
			? str_replace(",", ".", $request->troco_para)
			: 0;
		$pedido->data_registro = date('Y-m-d H:i:s');
		$pedido->save();

		// Itens pendentes na tela. Nao pode interromper a impressao da via.
		try {
			\DB::table('pedido_deliveries')->where('id', $pedido->id)->update([
				'estado' => 'ap',
			]);
		} catch (\Throwable $e) {}
		try {
			\DB::table('item_pedido_deliveries')->where('pedido_id', $pedido->id)->update([
				'status' => 0,
			]);
		} catch (\Throwable $e) {}

		session()->flash('mensagem_sucesso', 'Pedido realizado!');

		$cfgDel = DeliveryConfig::first();
		$modoImpressao = $cfgDel && (($cfgDel->modo_controle_pedido ?? 'tela') === 'impressao');

		// Sempre imprime via QZ (como comanda) e volta para lista /pedidosDelivery
		$atalhos = \App\Models\ConfigCaixa::where('usuario_id', get_id_user())->first();
		$impressora = ($atalhos && !empty($atalhos->impressora_nome)) ? $atalhos->impressora_nome : '';
		$papel = ($atalhos && !empty($atalhos->impressora_modelo)) ? (int)$atalhos->impressora_modelo : 80;
		$urlPrint = url('/pedidosDelivery/print/'.$pedido->id.'?raw=1');
		$voltar = url('/pedidosDelivery');

		$html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Imprimindo...</title>';
		$html .= '<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>';
		$html .= '<script src="'.url('/js/qz-pdv.js').'?v=frente2"></script>';
		$html .= '</head><body style="font-family:sans-serif;padding:24px;">';
		$html .= '<p id="msg">Enviando impressao via QZ Tray...</p>';
		$html .= '<script>';
		$html .= 'var impressora = '.json_encode($impressora).';';
		$html .= 'var papel = '.json_encode($papel).';';
		$html .= 'var pdfUrl = '.json_encode($urlPrint).';';
		$html .= 'var voltar = '.json_encode($voltar).';';
		$html .= 'function done(){ setTimeout(function(){ window.location.href = voltar; }, 600); }';
		$html .= 'if(!impressora || typeof QzPdv === "undefined"){ document.getElementById("msg").innerText = "Impressora/QZ indisponivel. Redirecionando..."; done(); }';
		$html .= 'else { QzPdv.printPdfUrl(impressora, pdfUrl, papel).then(function(){ document.getElementById("msg").innerText = "Impresso!"; done(); }).catch(function(err){ console.error(err); document.getElementById("msg").innerText = "Falha QZ. Redirecionando..."; done(); }); }';
		$html .= '</script>';
		$html .= '<p><a href="'.$voltar.'">Voltar aos pedidos</a></p>';
		$html .= '</body></html>';
		return response($html);
	}

	public function removerCarrinho($id){
		$pedido = PedidoDelivery::find($id);

		$pedido->delete();
		return redirect('/pedidosDelivery/verCarrinhos');
	}

	public function mapa(Request $request){

		$pedidosPendentes = [];
		$pedidosFinalizados = [];
		$tipo = "";
		if(isset($request->data_inicial) && $request->data_final){
			$pedidosNovo = $this->filtroPedidos($this->parseDate($request->data_inicial),
				$this->parseDate($request->data_final, true), 'nv');

			$pedidosAprovado = $this->filtroPedidos($this->parseDate($request->data_inicial),
				$this->parseDate($request->data_final, true), 'ap');

			$pedidosFinalizado = $this->filtroPedidos($this->parseDate($request->data_inicial),
				$this->parseDate($request->data_final, true), 'fz');

			$tipo = "Pedidos $request->data_inicial até $request->data_final";
		}else{
			$pedidosNovo = $this->filtroPedidos(date("Y-m-d"),
				date('Y-m-d', strtotime('+1 day')), 'nv');

			$pedidosAprovado = $this->filtroPedidos(date("Y-m-d"),
				date('Y-m-d', strtotime('+1 day')), 'ap');

			$pedidosFinalizado = $this->filtroPedidos(date("Y-m-d"),
				date('Y-m-d', strtotime('+1 day')), 'fz');
			$tipo = "Pedidos de hoje";

		}

		foreach($pedidosNovo as $p){
			if($p->endereco){
				$p->endereco;
				$p->cliente;
				array_push($pedidosPendentes, $p);
			}
		}

		foreach($pedidosAprovado as $p){
			if($p->endereco){
				$p->endereco;
				$p->cliente;
				array_push($pedidosPendentes, $p);
			}
		}



		foreach($pedidosFinalizado as $p){
			if($p->endereco){
				$p->endereco;
				$p->cliente;
				array_push($pedidosFinalizados, $p);
			}
		}


		$config = DeliveryConfig::first();

		if($config == null){
			session()->flash('mensagem_erro', 'Configure o delivery!');
			return redirect('/configDelivery');
		}

		return view('pedidosDelivery/mapa')
		->with('title', 'Mapa de entregas')
		->with('mapJs', true)
		->with('pedidosPendentes', $pedidosPendentes)
		->with('pedidosFinalizados', $pedidosFinalizados)
		->with('tipo', $tipo)
		->with('config', $config);
	}


	/**
	 * Itens do pedido delivery para o PDV (apontar por número)
	 * Somente pedidos APROVADOS (ap). Ao concluir venda no caixa -> fd.
	 * GET /pedidosDelivery/itensParaFrenteCaixa?cod=ID
	 */
	public function itensParaFrenteCaixa(Request $request)
	{
		$cod = (int) $request->cod;
		if ($cod <= 0) {
			return response()->json(['erro' => 'Informe o número do pedido'], 400);
		}

		$pedido = PedidoDelivery::with(['itens.sabores', 'itens.itensAdicionais', 'itens.produto.produto', 'cliente', 'endereco'])
			->where('id', $cod)
			->first();

		if (!$pedido) {
			return response()->json(['erro' => 'Pedido não encontrado'], 404);
		}

		// Faturar/apontar no caixa SOMENTE apos status fz (finalizado)
		// nv = novo | ap = aprovado (producao/impressao) | fz = finalizado (pronto para o caixa)
		if ($pedido->estado !== 'fz') {
			$labels = [
				'nv' => 'Novo (ainda nao aprovado)',
				'ap' => 'Aprovado (ainda em producao — finalize antes de faturar)',
				'rp' => 'Reprovado',
				'rc' => 'Recusado',
				'fd' => 'Ja faturado no caixa',
			];
			$lbl = $labels[$pedido->estado] ?? $pedido->estado;
			return response()->json(['erro' => 'Pedido #'.$cod.' nao pode ser apontado no PDV. Status atual: '.$lbl.'. Somente pedidos Finalizados (fz).'], 422);
		}

		if (count($pedido->itens) === 0) {
			return response()->json(['erro' => 'Pedido sem itens'], 404);
		}

		$itens = $this->addAtributes($pedido->itens);

		$valorEntrega = 0;
		if ($pedido->endereco_id) {
			try {
				$semFrete = method_exists($pedido, 'somaItensSemFrete') ? (float) $pedido->somaItensSemFrete() : 0;
				$total = method_exists($pedido, 'somaItens') ? (float) $pedido->somaItens() : (float) $pedido->valor_total;
				$valorEntrega = max(0, round($total - $semFrete + (float)($pedido->desconto ?? 0), 2));
			} catch (\Exception $e) {
				$valorEntrega = 0;
			}
		}

		return response()->json([
			'pedido_id' => $pedido->id,
			'cliente' => $pedido->cliente ? ($pedido->cliente->nome.' '.($pedido->cliente->sobre_nome ?? '')) : '',
			'itens' => $itens,
			'valor_total' => (float) $pedido->valor_total,
			'valor_entrega' => $valorEntrega,
			'desconto' => (float) ($pedido->desconto ?? 0),
			'observacao' => $pedido->observacao ?? '',
			'estado' => $pedido->estado,
		]);
	}


	public function pdvLista()
	{
		try {
			// So pedidos FINALIZADOS pelo cliente (nao carrinho / itens em montagem)
			// nv: exige forma_pagamento + data_registro + valor
			// ap/fz: ja passaram pela aprovacao/finalizacao
			$pedidos = PedidoDelivery::with('cliente')
				->where(function($q){
					$q->whereIn('estado', ['ap', 'fz'])
					  ->orWhere(function($q2){
						$q2->where('estado', 'nv')
						   ->where('valor_total', '>', 0)
						   ->whereNotNull('data_registro')
						   ->where('data_registro', '!=', '')
						   ->whereNotNull('forma_pagamento')
						   ->where('forma_pagamento', '!=', '');
					  });
				})
				->orderBy('id', 'desc')
				->limit(40)
				->get();

			$out = [];
			foreach ($pedidos as $p) {
				$nome = '';
				try {
					if ($p->cliente) {
						$nome = trim(($p->cliente->nome ?? '') . ' ' . ($p->cliente->sobre_nome ?? ''));
					}
				} catch (\Exception $e) {}

				$hora = '';
				$dataHora = '';
				try {
					$dt = null;
					if (!empty($p->data_registro) && $p->data_registro != '0000-00-00 00:00:00') {
						$dt = \Carbon\Carbon::parse($p->data_registro);
					} elseif (!empty($p->created_at)) {
						$dt = \Carbon\Carbon::parse($p->created_at);
					}
					if ($dt) {
						$hora = $dt->format('H:i');
						$dataHora = $dt->format('d/m/Y H:i');
					}
				} catch (\Exception $e) {}

				$valor = 0;
				try {
					$valor = (float) ($p->valor_total ?? 0);
					if ($valor <= 0 && method_exists($p, 'somaItens')) {
						$valor = (float) $p->somaItens();
					}
				} catch (\Exception $e) {}

				$out[] = [
					'id' => $p->id,
					'estado' => $p->estado,
					'valor_total' => $valor,
					'cliente' => $nome ?: 'Cliente',
					'hora' => $hora,
					'data_hora' => $dataHora,
				];
			}

			return response()->json(['pedidos' => $out]);
		} catch (\Exception $e) {
			\Log::error('pdvLista: '.$e->getMessage());
			return response()->json(['pedidos' => [], 'erro' => $e->getMessage()], 500);
		}
	}

	/**
	 * Detalhe do pedido para workspace do PDV
	 * GET /pedidosDelivery/pdvDetalhe/{id}
	 */

	public function pdvDetalhe($id)
	{
		try {
			$pedido = PedidoDelivery::with([
				'cliente',
				'endereco',
				'itens.produto.produto',
				'itens.itensAdicionais.adicional',
				'itens.tamanho',
				'itens.sabores',
			])->find($id);

			if (!$pedido) {
				return response()->json(['erro' => 'Pedido não encontrado'], 404);
			}

			$cliente = '';
			$telefone = '';
			if ($pedido->cliente) {
				$cliente = trim(($pedido->cliente->nome ?? '') . ' ' . ($pedido->cliente->sobre_nome ?? ''));
				$telefone = $pedido->cliente->celular ?? ($pedido->cliente->telefone ?? '');
			}

			$endereco = 'Retirada no balcão';
			if ($pedido->endereco) {
				$e = $pedido->endereco;
				$endereco = trim(
					($e->rua ?? '') . ', ' . ($e->numero ?? '') .
					(!empty($e->bairro) ? ' - ' . $e->bairro : '') .
					(!empty($e->cep) ? ' · CEP ' . $e->cep : '')
				);
				if (strlen($endereco) < 3) {
					$endereco = 'Endereço cadastrado';
				}
			}

			$itens = [];
			foreach ($pedido->itens as $i) {
				$nome = 'Item';
				try {
					$nome = $i->produto->produto->nome ?? ($i->produto->nome ?? 'Item');
				} catch (\Exception $e) {}
				try {
					if (!empty($i->tamanho) && !empty($i->tamanho->nome)) {
						$nome .= ' (' . $i->tamanho->nome . ')';
					}
				} catch (\Exception $e) {}

				$ads = [];
				try {
					foreach ($i->itensAdicionais as $a) {
						$ads[] = $a->adicional->nome ?? 'Adicional';
					}
				} catch (\Exception $e) {}

				$qtd = (float) str_replace(',', '.', (string)($i->quantidade ?? 1));
				if($qtd <= 0) $qtd = 1.0;
				$valor = 0.0;
				try {
					$valor = method_exists($i, 'valorProduto') ? (float) $i->valorProduto() : (float) ($i->valor ?? 0);
				} catch (\Exception $e) {
					try {
						$valor = (float) ($i->produto->valor ?? 0);
						foreach ($i->itensAdicionais as $ad) {
							$valor += (float) ($ad->adicional->valor ?? 0);
						}
					} catch (\Exception $e2) {
						$valor = 0.0;
					}
				}

				$itens[] = [
					'nome' => $nome,
					'quantidade' => $qtd,
					'valor_unitario' => round($valor, 2),
					'subtotal' => round($qtd * $valor, 2),
					'adicionais' => implode(', ', $ads),
					'observacao' => $i->observacao ?? '',
				];
			}

			$valorEntrega = 0;
			try {
				if ($pedido->endereco_id) {
					$semFrete = method_exists($pedido, 'somaItensSemFrete') ? (float) $pedido->somaItensSemFrete() : 0;
					$total = method_exists($pedido, 'somaItens') ? (float) $pedido->somaItens() : (float) $pedido->valor_total;
					$valorEntrega = max(0, round($total - $semFrete + (float)($pedido->desconto ?? 0), 2));
				}
			} catch (\Exception $e) {}

			$hora = '';
			$dataHora = '';
			try {
				$dt = null;
				if (!empty($pedido->data_registro) && $pedido->data_registro != '0000-00-00 00:00:00') {
					$dt = \Carbon\Carbon::parse($pedido->data_registro);
				} elseif (!empty($pedido->created_at)) {
					$dt = \Carbon\Carbon::parse($pedido->created_at);
				}
				if ($dt) {
					$hora = $dt->format('H:i');
					$dataHora = $dt->format('d/m/Y H:i');
				}
			} catch (\Exception $e) {}

			return response()->json([
				'id' => $pedido->id,
				'estado' => $pedido->estado,
				'cliente' => $cliente,
				'telefone' => $telefone,
				'forma_pagamento' => $pedido->forma_pagamento ?? '',
				'endereco' => $endereco,
				'observacao' => $pedido->observacao ?? '',
				'valor_total' => (float) ($pedido->valor_total ?? 0),
				'valor_entrega' => $valorEntrega,
				'hora' => $hora,
				'data_hora' => $dataHora,
				'itens' => $itens,
			]);
		} catch (\Exception $e) {
			\Log::error('pdvDetalhe: '.$e->getMessage());
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	/**
	 * Lista para modal de apontar delivery
	 * GET /pedidosDelivery/listaParaPdv
	 */

	public function listaParaPdv()
	{
		try {
			$pedidos = PedidoDelivery::with(['cliente', 'itens'])
				->whereIn('estado', ['nv', 'ap', 'fz'])
				->orderBy('id', 'desc')
				->limit(100)
				->get();

			$lista = [];
			foreach ($pedidos as $p) {
				$cliente = '';
				if ($p->cliente) {
					$cliente = trim(($p->cliente->nome ?? '') . ' ' . ($p->cliente->sobre_nome ?? ''));
				}
				$lista[] = [
					'id' => $p->id,
					'cliente' => $cliente,
					'valor_total' => (float) ($p->valor_total ?? 0),
					'estado' => $p->estado,
					'itens_count' => $p->itens ? count($p->itens) : 0,
				];
			}
			return response()->json($lista);
		} catch (\Exception $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}


	/**
	 * Marca pedido delivery como faturado (fd) apos venda no PDV.
	 * GET /pedidosDelivery/marcarFaturado/{id}
	 */
	public function marcarFaturado($id)
	{
		$id = (int) $id;
		if ($id <= 0) {
			return response()->json(['ok' => false, 'erro' => 'ID invalido'], 400);
		}
		$pedido = \App\Models\PedidoDelivery::find($id);
		if (!$pedido) {
			return response()->json(['ok' => false, 'erro' => 'Pedido nao encontrado'], 404);
		}
		try {
			\DB::table('pedido_deliveries')->where('id', $id)->update([
				'estado' => 'fd',
				'updated_at' => date('Y-m-d H:i:s')
			]);
		} catch (\Throwable $e) {
			$pedido->estado = 'fd';
			$pedido->save();
		}
		$pedido = \App\Models\PedidoDelivery::find($id);
		return response()->json([
			'ok' => true,
			'id' => $id,
			'estado' => $pedido ? $pedido->estado : 'fd'
		]);
	}

}
