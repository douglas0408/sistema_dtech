<?php

namespace App\Http\Controllers;

use App\Models\DeliveryConfig;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\TelaPedido;
use App\Models\ItemPedido;
use App\Models\ItemPizzaPedidoLocal;
use App\Models\Produto;
use App\Models\ProdutoPizza;
use App\Models\ItemPedidoComplementoLocal;
use App\Models\ComplementoDelivery;
use App\Models\VendaCaixa;
use App\Models\ConfigNota;
use App\Models\BairroDelivery;
use App\Models\PedidoDelete;
use App\Models\TamanhoPizza;
use App\Models\Mesa;
use App\Models\Usuario;
use Comtele\Services\TextMessageService;
use NFePHP\DA\NFe\CupomPedido;
use NFePHP\DA\NFe\Itens;
use App\Models\Certificado;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\AberturaCaixa;
use App\Models\ConfigCaixa;

class PedidoController extends Controller{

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

  public function index(){
    $pedidos = Pedido::
    where('desativado', false)
    ->orderBy('comanda')
    ->get();

    $mesas = Mesa::all();
    $mesasParaAtivar = $this->mesasParaAtivar();

    $mesasFechadas = $this->mesasFechadas();

    return view('pedido/list')
    ->with('pedidos', $pedidos)
    ->with('mesas', $mesas)
    ->with('atribuirComandaJs', true)
    ->with('mesasParaAtivar', $mesasParaAtivar)
    ->with('mesasFechadas', $mesasFechadas)
    ->with('title', 'Lista de Pedidos');
  }

  private function mesasParaAtivar(){
    $mesas = Pedido::where('mesa_ativa', false)
    ->where('mesa_id', '!=', null)
    ->where('desativado', false)
    ->get();
    return $mesas;
  }

  private function mesasFechadas(){
    $mesas = Pedido::where('fechar_mesa', true)
    ->where('mesa_id', '!=', null)
    ->where('desativado', false)
    ->get();
    return $mesas;
  }


  public function abrir(Request $request){

    if(!$request->comanda){
      session()->flash('mensagem_erro', 'Informe a comanda!');
      return redirect()->back();
    }
    $comanda = Pedido::
    where('comanda', $request->comanda)
    ->where('desativado', false)
    ->first();
    if(empty($comanda)){
      $res = Pedido::create([
        'comanda' => $request->comanda,
        'observacao' => $request->observacao ?? '',
        'status' => false,
        'nome' => '',
        'rua' => '',
        'numero' => '',
        'bairro_id' => null,
        'referencia' => '',
        'telefone' => '',
        'fechar_mesa' => false,
        'desativado' => false,
        'imprimir' => false, // so vai pra producao apos enviar
        'mesa_id' => $request->mesa_id != 'null' ? $request->mesa_id : null
      ]);
      if($res) {

        session()->flash('mensagem_sucesso', 'Comanda aberta com sucesso!');
      }
    }else{

      session()->flash('mensagem_erro', 'Esta comanda encontra-se ativa!');
    }
    return redirect('/pedidos');
  }


  public function ver($id){

    $pedido = Pedido::
    where('id', $id)
    ->first();

    // bairros removidos da view de comanda
    $produtos = Produto::orderBy('nome')->get();
    $tamanhos = TamanhoPizza::all();

    $pizzas = [];

    foreach($produtos as $p){
      if($p->delivery){
        $p->delivery->pizza;

        foreach($p->delivery->pizza as $pz){
          $pz->tamanho;
        }
        if(!empty($p->delivery) && !empty($p->delivery->pizza) && sizeof($p->delivery->pizza) > 0){
          array_push($pizzas, $p);
        }

      } 
    }

    $adicionais = ComplementoDelivery::all();
    foreach($adicionais as $a){
      $a->nome = $a->nome();
    }

    $cfgDel = DeliveryConfig::first();
    $modoImpressao = $cfgDel && (($cfgDel->modo_controle_pedido ?? 'tela') === 'impressao');

    $atalhosCaixa = \App\Models\ConfigCaixa::where('usuario_id', get_id_user())->first();
    $impressoraNome = $atalhosCaixa->impressora_nome ?? '';
    $impressoraModelo = $atalhosCaixa->impressora_modelo ?? 80;

    return view('pedido/ver')
    ->with('pedido', $pedido)
    ->with('produtos', $produtos)
    ->with('pizzas', $pizzas)
    ->with('tamanhos', $tamanhos)
    ->with('adicionais', $adicionais)
    ->with('modoImpressao', $modoImpressao)
    ->with('impressora_nome', $impressoraNome)
    ->with('impressora_modelo', $impressoraModelo)
    ->with('pedidoJs', true)
    ->with('title', 'Comanda '.$id);
  }

  public function alterarStatus($id){
    $item = ItemPedido::
    where('id', $id)
    ->first();

    $item->status = 1;
    $item->save();

    session()->flash('mensagem_sucesso', 'Produto '. $item->produto->nome . ' marcado como concluido!');
    return redirect("/pedidos/ver/".$item->pedido->id);
  }

  public function deleteItem($id){
    $item = ItemPedido::
    where('id', $id)
    ->first();

    PedidoDelete::create(
      [
        'pedido_id' => $item->pedido_id,
        'produto' => $item->nomeDoProduto(),
        'quantidade' => $item->quantidade,
        'valor' => $item->valor,
        'data_insercao' => \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i:s')
      ]
    );


    if($item->delete()){
      session()->flash('mensagem_sucesso', 'Item removido!');
    }else{
      session()->flash('mensagem_erro', 'Erro');
    }
    return redirect('/pedidos/ver/'.$item->pedido_id);
  }

  public function desativar($id){
    $item = Pedido::
    where('id', $id)
    ->first();
    $item->desativado = true;
    $res = $item->save();

    if($res){

      session()->flash('mensagem_sucesso', 'Comanda desativada!');
    }else{

      session()->flash('mensagem_erro', 'Erro');
    }
    return redirect('/pedidos');
  }

  public function emAberto(){
    // Som/badge: conta SOMENTE itens ja enviados para producao (com lote_token).
    // Itens recem lancados (Novo, sem lote_token) NAO disparam aviso sonoro.
    $qtd = ItemPedido::where('status', false)
      ->whereNotNull('lote_token')
      ->where('lote_token', '!=', '')
      ->whereHas('pedido', function($q){
        $q->where('desativado', false);
      })
      ->count();

    return response()->json($qtd, 200);
  }


  public function saveItem(Request $request){

    $this->_validateItem($request);
    $pedido = Pedido::
    where('id', $request->id)
    ->first();

    $produto = $request->input('produto');
    $produto = explode("-", $produto);
    $produto = $produto[0];

    $result = ItemPedido::create([
      'pedido_id' => $pedido->id,
      'produto_id' => $produto,
      'quantidade' => str_replace(",", ".", $request->quantidade),
      'status' => false,
      'tamanho_pizza_id' => $request->tamanho_pizza_id ?? NULL,
      'observacao' => $request->observacao ?? '',
      'valor' => str_replace(",", ".", $request->valor),
      'impresso' => false, // se true gera o arquivo
      'usuario_id' => get_id_user()
    ]);

    if($request->tamanho_pizza_id && $request->sabores_escolhidos){
      $saborDup = false;

      $sabores = explode(",", $request->sabores_escolhidos);
      if(count($sabores) > 0){
        foreach($sabores as $sab){
          $prod = Produto
          ::where('id', $sab)
          ->first();

          $item = ItemPizzaPedidoLocal::create([
            'item_pedido' => $result->id,
            'sabor_id' => $prod->delivery->id,
          ]);

          if($prod->id == $produto) $saborDup = true;
        }
      }

      if(!$saborDup){
        $prod = Produto
        ::where('id', $produto)
        ->first();
        $item = ItemPizzaPedidoLocal::create([
          'item_pedido' => $result->id,
          'sabor_id' => $prod->delivery->id,
        ]);
      }
    }else if($request->tamanho_pizza_id){
      $prod = Produto
      ::where('id', $produto)
      ->first();
      $item = ItemPizzaPedidoLocal::create([
        'item_pedido' => $result->id,
        'sabor_id' => $prod->delivery->id,
      ]);
    }

    if($request->adicioanis_escolhidos){
      $adicionais = explode(",", $request->adicioanis_escolhidos);
      foreach($adicionais as $id){
        $id = (int)$id;

        $adicional = ComplementoDelivery
        ::where('id', $id)
        ->first();


        $item = ItemPedidoComplementoLocal::create([
          'item_pedido' => $result->id,
          'complemento_id' => $adicional->id,
          'quantidade' => str_replace(",", ".", $request->quantidade),
        ]);
      }
    }


    if($result){
      session()->flash('mensagem_sucesso', 'Item adicionado!');
    }else{
      session()->flash('mensagem_erro', 'Erro');
    }
    return redirect('/pedidos/ver/'.$pedido->id);
  }

  private function _validateItem(Request $request){
    $validaTamanho = false;
    if($request->input('produto')){
      $produto = $request->input('produto');
      $produto = explode("-", $produto);
      $produto = $produto[0];

      $p = Produto::where('id', $produto)->first();

      $nomeCat = '';
      if($p){
        try {
          // carrega categoria se ainda nao veio
          if(!$p->relationLoaded('categoria')){
            try { $p->load('categoria'); } catch (\Throwable $e) {}
          }
          if($p->categoria && !empty($p->categoria->nome)){
            $nomeCat = strtolower($p->categoria->nome);
          }
        } catch (\Throwable $e) {
          $nomeCat = '';
        }
      }
      if($nomeCat !== '' && strpos($nomeCat, 'izza') !== false){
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

      'quantidade.required' => 'O campo quantidade é obrigatório.',
      'tamanho_pizza_id.required' => 'Selecione um tamanho.',
    ];

    $this->validate($request, $rules, $messages);
  }

  public function finalizar($id){
    $pedido = Pedido::
    where('id', $id)
    ->first();

    $atributes = $this->addAtributes($pedido->itens);

    $usuario = Usuario::find(get_id_user());
    $tiposPagamento = VendaCaixa::tiposPagamento();
    $config = ConfigNota::first();
    $certificado = Certificado::first();
    $tiposPagamentoMulti = VendaCaixa::tiposPagamentoMulti();
    $produtos = Produto::orderBy('nome')->get();
    $categorias = Categoria::all();
    $clientes = Cliente::orderBy('razao_social')->get();

    $abertura = AberturaCaixa::where('ultima_venda', 0)->orderBy('id', 'desc')->first();

    if($abertura != null){
    //se caixa aberto

      $atalhos = ConfigCaixa::
      where('usuario_id', get_id_user())
      ->first();
      return view('frontBox/main')
      ->with('itens', $atributes)
      ->with('cod_comanda', $pedido->id)
      ->with('frenteCaixa', true)
      ->with('tiposPagamento', $tiposPagamento)
      ->with('tiposPagamentoMulti', $tiposPagamentoMulti)
      ->with('config', $config)
      ->with('atalhos', $atalhos)
      ->with('usuario', $usuario)
      ->with('clientes', $clientes)
      ->with('produtos', $produtos)
      ->with('categorias', $categorias)
      ->with('certificado', $certificado)
      ->with('bairro', $pedido->bairro)
      ->with('title', 'Finalizar Comanda '.$id);
    }else{
      session()->flash('mensagem_erro', 'Abra o caixa primeiramente!');
      return redirect()->back();
    }
  }


  private function addAtributes($itens){
    $temp = [];
    foreach($itens as $i){
      $i->produto;

      if(!empty($i->sabores)){
        $i->sabores;

        $valorAdicional = 0;

        foreach($i->itensAdicionais as $ad){
          $valorAdicional += $ad->adicional->valor;
        }

        $i->valorAdicional = $valorAdicional;



        $maiorValor = 0;
        $somaValores = 0; 
        foreach($i->sabores as $sb){
          $sb->produto->produto;

          $v = $sb->maiorValor($sb->sabor_id, $i->tamanho_pizza_id);
          $somaValores += $v;
          if($v > $maiorValor) $maiorValor = $v;


        }

        if(getenv("DIVISAO_VALOR_PIZZA") == 1){
          $divide = sizeof($i->sabores);
          $divide = $divide == 0 ? 1 : $divide; 
          $i->maiorValor = $somaValores/$divide;
        }

      }
      $i->produto->valor_venda = $i->valor;

      if($i->maiorValor < $i->valor) $i->maiorValor = $i->valor;
      $i->produto_id = $i->produto->id;
      $i->produto->nome = $i->produto->nome;
      $i->item_pedido = $i->id;
      array_push($temp, $i);
    }
        // echo json_encode($temp);
    return $temp;
  }

  public function itensPendentes(){
    $itens = ItemPedido::
    where('status', false)
    ->get();

    echo json_encode(count($itens));
  }

  public function sms(Request $request){
    $data = $request->data;
    $phone = $data['numero'];
    $msg = $data['msg'];
    $res = $this->sendSms($phone, $msg);
    echo json_encode($res);
  }

  private function sendSms($phone, $msg){
    $nomeEmpresa = getenv('SMS_NOME_EMPRESA');
    $nomeEmpresa = str_replace("_", " ",  $nomeEmpresa);
    $nomeEmpresa = str_replace("_", " ",  $nomeEmpresa);
    $content = $msg;
    $textMessageService = new TextMessageService(getenv('SMS_KEY'));
    $res = $textMessageService->send("Sender", $content, [$phone]);
    return $res;
  }


  /**
   * Resolve ambiente de producao do item (Cozinha, Bar, ...).
   * Usa tela_id do produto, do sabor da pizza e do produto delivery vinculado.
   */
  protected function nomeAmbienteItem($it)
  {
    $tid = 0;
    try {
      if (!empty($it->produto) && !empty($it->produto->tela_id)) {
        $tid = (int) $it->produto->tela_id;
      }
    } catch (\Throwable $e) {}

    if ($tid <= 0) {
      try {
        $sabs = $it->sabores ?? [];
        foreach ($sabs as $s) {
          $p = null;
          try { $p = $s->produto->produto ?? $s->produto ?? null; } catch (\Throwable $e) { $p = null; }
          if ($p && !empty($p->tela_id)) {
            $tid = (int) $p->tela_id;
            break;
          }
        }
      } catch (\Throwable $e) {}
    }

    $pid = (int) ($it->produto_id ?? 0);
    if ($tid <= 0 && $pid > 0) {
      try {
        $tid = (int) \Illuminate\Support\Facades\DB::table('produtos')->where('id', $pid)->value('tela_id');
      } catch (\Throwable $e) {}
    }
    if ($tid <= 0 && $pid > 0) {
      try {
        if (\Illuminate\Support\Facades\Schema::hasTable('produto_deliveries')) {
          $pd = \Illuminate\Support\Facades\DB::table('produto_deliveries')->where('produto_id', $pid)->first();
          if (!$pd) {
            $pd = \Illuminate\Support\Facades\DB::table('produto_deliveries')->where('id', $pid)->first();
          }
          if ($pd && !empty($pd->produto_id)) {
            $tid = (int) \Illuminate\Support\Facades\DB::table('produtos')->where('id', $pd->produto_id)->value('tela_id');
          }
        }
      } catch (\Throwable $e) {}
    }

    if ($tid > 0) {
      try {
        $tl = TelaPedido::find($tid);
        if ($tl && !empty($tl->nome)) {
          return strtoupper(trim($tl->nome));
        }
      } catch (\Throwable $e) {}
      return 'TELA ' . $tid;
    }
    return 'PRODUCAO';
  }

  protected function agruparItensPorAmbiente($itens)
  {
    $grupos = [];
    foreach ($itens as $it) {
      $nome = $this->nomeAmbienteItem($it);
      if (!isset($grupos[$nome])) $grupos[$nome] = [];
      $grupos[$nome][] = $it;
    }
    return $grupos;
  }

  protected function renderGruposEscPos($grupos, $pathLogo)
  {
    $body = '';
    foreach ($grupos as $nomeTela => $lista) {
      if (!$lista) continue;
      $cupom = new Itens($lista, $pathLogo, $nomeTela);
      if (method_exists($cupom, 'renderEscPos')) {
        $body .= $cupom->renderEscPos();
      } else {
        $body .= $cupom->render();
      }
    }
    return $body;
  }

  public function imprimirPedido($id){
    $pedido = Pedido::with('itens')->find($id);
    if(!$pedido){
      return response('Pedido nao encontrado', 404);
    }

    // Somente itens NOVOS (nao impressos / sem lote)
    $itensNovos = [];
    foreach($pedido->itens as $it){
      if(!$it->status && empty($it->lote_token) && !$it->impresso){
        $itensNovos[] = $it;
      }
    }

    if(count($itensNovos) == 0){
      // Nunca HTML aqui — QZ raw imprime lixo se receber HTML
      return response("SEM ITENS NOVOS PARA IMPRIMIR", 200)
        ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    $token = 'print_' . time() . '_' . $pedido->id;
    foreach($itensNovos as $item){
      $item->impresso = true;
      $item->lote_token = $token;
      if(empty($item->enviado_cozinha_at)){
        $item->enviado_cozinha_at = date('Y-m-d H:i:s');
      }
      $item->save();
    }

    $pedido->imprimir = true;
    $pedido->save();

    $public = getenv('SERVIDOR_WEB') ? 'public/' : '';
    $pathLogo = $public.'imgs/logo.jpg';
    // carrega relacoes para impressao
    foreach ($itensNovos as $it) {
      try {
        $it->load(['produto', 'tamanho', 'sabores.produto.produto', 'itensAdicionais.adicional', 'pedido.mesa']);
      } catch (\Throwable $e) {
        try { $it->load(['produto', 'pedido']); } catch (\Throwable $e2) {}
      }
    }
    $grupos = $this->agruparItensPorAmbiente($itensNovos);
    $body = $this->renderGruposEscPos($grupos, $pathLogo);

    return response($body)
      ->header('Content-Type', 'text/plain; charset=utf-8');
  }

  public function itensParaFrenteCaixa(Request $request){
    $cod = trim((string)$request->cod);

    $pedido = $this->buscarComandaPdv($cod, null);
    
    if($pedido == null) return response()->json("Nao existe", 401);

    $this->verificaPastasCriadas();
    $this->gerarArquivo($pedido);

    $atributes = $this->addAtributes($pedido->itens);
    return response()->json($atributes, 200);
  }

  private function gerarArquivo($pedido){
    $itensPrint = [];

    foreach($pedido->itens as $i){
      $i->produto;
      $tela = null;
      if($i->produto->tela_id != null){
        $tela = TelaPedido::find($i->produto->tela_id);
      }

      $nomeTela = $tela != null ? $tela->nome : 'Geral';
      
      $temp = [
        'tela' => $nomeTela,
        'value' => $i
      ];

      array_push($itensPrint, $temp);

      $i->impresso = true;
      $i->save();

    }
    $telas = TelaPedido::all();
    $tempCria = null;
    $tempCria = $this->agrupaPedidosCriaArquivo($itensPrint, 'Geral');
    $rand = rand(10000000, 99999999);
    
    if(is_array($tempCria) && sizeof($tempCria) > 0){


      $itensVerifica = $this->verificaMaisDeUmPedido($tempCria);
      if(!$itensVerifica){
        $pathLogo = '';
        $cupom = new Itens($tempCria, $pathLogo);

        $pdf = $cupom->render();

        file_put_contents(public_path('impressao/Geral/pedido_'.$rand.'.pdf'), $pdf);
      }else{
        $pathLogo = '';

        foreach($tempCria as $tp){

          $cupom = new Itens([$tp], $pathLogo);

          $pdf = $cupom->render();

          file_put_contents(public_path('impressao/Geral/pedido_'.$rand.'.pdf'), $pdf);
        }
      }
    }
    foreach($telas as $t){

      $tempCria = $this->agrupaPedidosCriaArquivo($itensPrint, $t->nome);
      if(is_array($tempCria) && sizeof($tempCria) > 0){
        $itensVerifica = $this->verificaMaisDeUmPedido($tempCria);
        
        if(!$itensVerifica){

          $pathLogo = '';
          $cupom = new Itens($tempCria, $pathLogo);

          $pdf = $cupom->render();

          file_put_contents(public_path('impressao/'.$t->nome.'/pedido_'.$rand.'.pdf'), $pdf);
        }else{

          $pathLogo = '';

          foreach($tempCria as $tp){

            $cupom = new Itens([$tp], $pathLogo);

            $pdf = $cupom->render();

            file_put_contents(public_path('impressao/Geral/pedido_'.$rand.'.pdf'), $pdf);
          }
        }
      }
    }

  }

  private function verificaPastasCriadas(){
    $telas = TelaPedido::all();
    if(!is_dir(public_path('impressao/Geral'))){
      mkdir(public_path('impressao/Geral'), 0777, true);
    }
    foreach($telas as $t){
      if(!is_dir(public_path('impressao/'.$t->nome))){
        mkdir(public_path('impressao/'.$t->nome), 0777, true);
      }
    }
  }

  private function verificaMaisDeUmPedido($itens){
    $isVerifica = false;
    $temp = [];
    $idInit = $itens[0]->pedido_id;
    foreach($itens as $i){
      if($idInit != $i->pedido_id) $isVerifica = true;
    }

    return $isVerifica;
  }

  private function agrupaPedidosCriaArquivo($array, $tela){
    $tempArr = [];
    foreach($array as $a){
      if($tela == $a['tela']){
        array_push($tempArr, $a['value']);
        $p = $a['value'];
        $p->impresso = true;
        if(getenv("STATUS_IMPRIMIR_ITEM") == 1)
          $p->status = true;
        $p->save();
      }
    }
    return $tempArr;
  }

  public function itensParaFrenteCaixa2(Request $request){
    $cod = $request->id;

    $pedido = $this->buscarComandaPdv(null, $cod);

    if($pedido == null) return response()->json("Nao existe", 401);

    $atributes = $this->addAtributes($pedido->itens);
    return response()->json($atributes, 200);
  }

  public function setarBairro(Request $request){
    $pedido = Pedido::find($request->pedido_id);
    $pedido->bairro_id = $request->bairro_id;
    $res = $pedido->save();
    return response()->json($res, 200);
  }

  public function setarEndereco(Request $request){
    $pedido = Pedido::find($request->pedido_id);
    $pedido->nome = $request->nome;
    $pedido->rua = $request->rua;
    $pedido->numero = $request->numero;
    $pedido->telefone = $request->telefone;
    $pedido->referencia = $request->referencia;
    $res = $pedido->save();


    session()->flash('mensagem_sucesso', 'Endereço setado!');
    return redirect('/pedidos/ver/'.$request->pedido_id);
  }


  /**
   * Envia itens da comanda para producao (tela e/ou impressao).
   * So apos isso a cozinha e o GeraArquivo enxergam os itens.
   */
  public function enviarProducao(Request $request){
    $pedido = Pedido::with('itens')->find($request->id);
    if(!$pedido){
      session()->flash('mensagem_erro', 'Pedido nao encontrado');
      return redirect('/pedidos');
    }

    if($pedido->itens->count() == 0){
      session()->flash('mensagem_erro', 'Lance ao menos um item antes de enviar para producao.');
      return redirect('/pedidos/ver/'.$pedido->id);
    }

    $pendentes = ItemPedido::where('pedido_id', $pedido->id)
      ->where(function($q){
        $q->whereNull('lote_token')->orWhere('lote_token', '');
      })
      ->get();

    if($pendentes->count() == 0){
      session()->flash('mensagem_sucesso', 'Nao ha itens novos para enviar.');
      return redirect('/pedidos');
    }

    $cfgDel = null;
    try {
      $cfgDel = \App\Models\DeliveryConfig::first();
    } catch (\Exception $e) {
      $cfgDel = null;
    }

    $minutos = 2;
    if($cfgDel && isset($cfgDel->minutos_agrupa_comanda) && (int)$cfgDel->minutos_agrupa_comanda > 0){
      $minutos = (int)$cfgDel->minutos_agrupa_comanda;
    }

    $ultimo = ItemPedido::where('pedido_id', $pedido->id)
      ->whereNotNull('lote_token')
      ->where('lote_token', '!=', '')
      ->orderBy('enviado_cozinha_at', 'desc')
      ->first();

    $ehReforco = false;
    if($ultimo && $ultimo->enviado_cozinha_at){
      $diff = \Carbon\Carbon::parse($ultimo->enviado_cozinha_at)->diffInMinutes(\Carbon\Carbon::now());
      if($diff < $minutos){
        $token = $ultimo->lote_token;
        $ehReforco = (bool)$ultimo->eh_reforco;
      } else {
        $token = 'L'.$pedido->id.'_'.time().'_'.substr(md5(uniqid('', true)), 0, 6);
        $ehReforco = true;
      }
    } else {
      $token = 'L'.$pedido->id.'_'.time().'_'.substr(md5(uniqid('', true)), 0, 6);
      $ehReforco = false;
    }

    $agora = \Carbon\Carbon::now();
    foreach($pendentes as $item){
      $item->lote_token = $token;
      $item->enviado_cozinha_at = $agora;
      $item->eh_reforco = $ehReforco ? 1 : 0;
      $item->save();
    }

    // Modo TELA: aparece no controle de cozinha (imprimir=1)
    // Modo IMPRESSAO: so imprime, NAO envia para tela (imprimir=0)
    $modoImpressao = $cfgDel && (($cfgDel->modo_controle_pedido ?? 'tela') === 'impressao');
    $pedido->imprimir = $modoImpressao ? false : true;
    $pedido->save();

    session()->flash('mensagem_sucesso', 'Pedido enviado para producao!');

    if($modoImpressao){
      foreach ($pendentes as $it) {
        try {
          $it->load(['produto', 'tamanho', 'sabores.produto.produto', 'itensAdicionais.adicional', 'pedido.mesa']);
        } catch (\Throwable $e) {
          try { $it->load(['produto', 'pedido']); } catch (\Throwable $e2) {}
        }
      }
      $grupos = $this->agruparItensPorAmbiente($pendentes);
      $jobs = [];
      foreach ($grupos as $nomeTela => $lista) {
        $idsG = [];
        foreach ($lista as $itg) { $idsG[] = $itg->id; }
        if (!$idsG) continue;
        $jobs[] = [
          'ambiente' => $nomeTela,
          'url' => url('/pedidos/imprimirItens?ids='.implode(',', $idsG).'&raw=1'),
        ];
      }
      if (!$jobs) {
        $ids = $pendentes->pluck('id')->implode(',');
        $jobs[] = [
          'ambiente' => 'PRODUCAO',
          'url' => url('/pedidos/imprimirItens?ids='.$ids.'&raw=1'),
        ];
      }
      $atalhos = \App\Models\ConfigCaixa::where('usuario_id', get_id_user())->first();
      $impressora = $atalhos->impressora_nome ?? '';
      $papel = (int)($atalhos->impressora_modelo ?? 80);
      $voltar = url('/pedidos');

      $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Imprimindo...</title>';
      $html .= '<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>';
      $html .= '<script src="'.url('/js/qz-pdv.js').'?v=comandaAmb3"></script>';
      $html .= '</head><body style="font-family:sans-serif;padding:24px;">';
      $html .= '<p id="msg">Enviando impressao por ambiente via QZ Tray...</p>';
      $html .= '<script>';
      $html .= 'var impressora = '.json_encode($impressora).';';
      $html .= 'var papel = '.json_encode($papel).';';
      $html .= 'var jobs = '.json_encode($jobs).';';
      $html .= 'var voltar = '.json_encode($voltar).';';
      $html .= 'function done(){ setTimeout(function(){ window.location.href = voltar; }, 700); }';
      $html .= 'function fallback(u){ try{ window.open(u, "_blank"); }catch(e){} }';
      $html .= 'function next(i){';
      $html .= ' if(i>=jobs.length){ document.getElementById("msg").innerText = "Impresso: "+jobs.map(function(j){return j.ambiente;}).join(" + "); done(); return; }';
      $html .= ' document.getElementById("msg").innerText = "Imprimindo "+jobs[i].ambiente+" ("+(i+1)+"/"+jobs.length+")...";';
      $html .= ' if(!impressora || typeof QzPdv === "undefined"){ fallback(jobs[i].url); next(i+1); return; }';
      $html .= ' QzPdv.printPdfUrl(impressora, jobs[i].url, papel).then(function(){ next(i+1); }).catch(function(err){ console.error(err); fallback(jobs[i].url); next(i+1); });';
      $html .= '}';
      $html .= 'next(0);';
      $html .= '</script>';
      $html .= '<p><a href="'.$voltar.'">Voltar aos pedidos</a></p>';
      $html .= '</body></html>';
      return response($html);
    }

    return redirect('/pedidos');
  }


  public function imprimirItens(Request $request){
    $ids = $request->ids;
    $ids = explode(",", $ids);
    $itens = [];
    $pedidoIds = [];

    foreach($ids as $i){
      if($i != null){
        $item = ItemPedido::find($i);
        if(!$item) continue;
        // Marca impresso e passa de NOVO para PENDENTE (lote)
        $item->impresso = true;
        if(empty($item->lote_token)){
          $item->lote_token = 'itens_' . time() . '_' . $item->pedido_id;
        }
        if(empty($item->enviado_cozinha_at)){
          $item->enviado_cozinha_at = date('Y-m-d H:i:s');
        }
        $item->save();
        array_push($itens, $item);
        $pedidoIds[$item->pedido_id] = true;
      }
    }
    // Libera comanda(s) para producao (tela/arquivo)
    foreach(array_keys($pedidoIds) as $pid){
      $ped = Pedido::find($pid);
      if($ped){
        $ped->imprimir = true;
        $ped->save();
      }
    }
    if(sizeof($itens) > 0){

      $public = getenv('SERVIDOR_WEB') ? 'public/' : '';
      $pathLogo = $public.'imgs/logo.jpg';
      foreach ($itens as $it) {
        try {
          $it->load(['produto', 'tamanho', 'sabores.produto.produto', 'itensAdicionais.adicional', 'pedido.mesa']);
        } catch (\Throwable $e) {
          try { $it->load(['produto', 'pedido']); } catch (\Throwable $e2) {}
        }
      }
      $grupos = $this->agruparItensPorAmbiente($itens);
      $body = $this->renderGruposEscPos($grupos, $pathLogo);
      return response($body)
        ->header('Content-Type', 'text/plain; charset=utf-8');
    }else{
      return response('Selecione ao menos um item!', 400)
        ->header('Content-Type', 'text/plain; charset=utf-8');
    }

  }

  public function controleComandas(){
    $comandas = Pedido::
    limit(30)
    ->orderBy('id', 'desc')
    ->get();
    return view('pedido/controle_comandas')
    ->with('comandas', $comandas)
    ->with('mensagem', '*Listando os 30 ultimos registros')
    ->with('title', 'Controle de Comandas');
  }

  public function verDetalhes($id){
    $pedido = Pedido::find($id);
    $removidos = PedidoDelete::where('pedido_id', $id)->get();

    return view('pedido/detalhes')
    ->with('pedido', $pedido)
    ->with('removidos', $removidos)
    ->with('title', 'Detalhes comanda ' . $pedido->comanda);
  }

  public function filtroComanda(Request $request){
    if($request->data_inicial == null || $request->data_final == null){
      return redirect()->back();
    }

    $data_inicial = $this->parseDate($request->data_inicial);
    $data_final = $this->parseDate($request->data_final, true);
    $numero_comanda = $request->numero_comanda;

    if($numero_comanda != null){
      $comandas = Pedido::
      whereBetween('created_at', [$data_inicial, 
        $data_final])
      ->where('comanda', $numero_comanda)
      ->get();
    }else{
      $comandas = Pedido::
      whereBetween('created_at', [$data_inicial, 
        $data_final])
      ->get();
    }

    return view('pedido/controle_comandas')
    ->with('comandas', $comandas)
    ->with('mensagem', '*Listando os resultados do filtro')
    ->with('title', 'Controle de Comandas');
  }

  private function parseDate($date, $plusDay = false){
    if($plusDay == false)
      return date('Y-m-d', strtotime(str_replace("/", "-", $date)));
    else
      return date('Y-m-d', strtotime("+1 day",strtotime(str_replace("/", "-", $date))));
  }

  public function mesas(){

    $pedidos = Pedido::
    where('desativado', false)
    ->where('mesa_id', '!=', null)
    // ->groupBy('mesa_id')
    ->get();

    return view('pedido/mesas')
    ->with('pedidos', $pedidos)
    ->with('title', 'Mesas em aberto');
  }

  public function verMesa($mesa_id){
    $mesa = Mesa::find($mesa_id);
    $pedidos = Pedido::
    where('mesa_id', $mesa_id)
    ->where('desativado', false)
    ->where('status', false)
    ->get();
    return view('pedido/verMesa')
    ->with('mesa', $mesa)
    ->with('pedidos', $pedidos)
    ->with('title', 'Comandas da Mesa');
  }

  public function ativarMesa($id){
    $pedido = Pedido::find($id);

    $pedido->mesa_ativa = true;
    $pedido->Save();

    session()->flash('mensagem_sucesso', 'Mesa ativada com sucesso!');

    return redirect('/pedidos');
  }

  public function atribuirComanda(Request $request){

    $pedido = Pedido::find($request->pedido_id);
    $pedido->observacao = $request->observacao ?? '';
    if(!$request->comanda){
      session()->flash('mensagem_erro', 'Informe a comanda!');
      return redirect()->back();
    }
    $pedido->comanda = $request->comanda;

    $pedido->save();

    session()->flash('mensagem_sucesso', 'Comanda atribuida a ' . $pedido->mesa->nome . '!');

    return redirect('/pedidos');

  }

  public function atribuirMesa(Request $request){
    $pedido = Pedido::find($request->pedido_id);
    $pedido->mesa_id = $request->mesa;

    $pedido->save();
    session()->flash('mensagem_sucesso', 'Mesa atribuida a comanda ' . $pedido->comanda . '!');
    return redirect('/pedidos');
  }


  public function emAbertoComandas(){
    try{
      $this->repararOrigemComandasApp();
      return response()->json($this->montarListaComandasPdv(), 200);
    }catch(\Exception $e){
      return response()->json(['erro' => $e->getMessage()], 500);
    }
  }

  public function montarListaComandasPdv(){
    $comandas = Pedido::withoutGlobalScopes()
      ->where(function ($w) {
        $w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
      })
      ->where(function ($w) {
        $w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
      })
      ->whereNotNull('comanda')
      ->where('comanda', '!=', '')
      ->where('comanda', 'not like', 'AA-%')
      ->orderBy('comanda')
      ->get();

    $lista = [];
    foreach($comandas as $p){
      if($this->comandaEhQrOuAuto($p)) continue;
      $lista[] = $this->mapComandaPdv($p);
    }
    // Mesa ativa ou observacao nao podem esconder comanda numerica do caixa.
    if(count($lista) === 0){
      foreach($comandas as $p){
        $cmd = trim((string)($p->comanda ?? ''));
        if($cmd === '' || stripos($cmd, 'QR-') === 0 || stripos($cmd, 'AA-') === 0) continue;
        $lista[] = $this->mapComandaPdv($p);
      }
    }
    return $lista;
  }

  private function mapComandaPdv($p){
    $soma = 0;
    try{ $soma = method_exists($p, 'somaItems') ? $p->somaItems() : 0; }catch(\Exception $e){}
    $itensCount = 0;
    try{ $itensCount = $p->itens ? count($p->itens) : 0; }catch(\Exception $e){}
    $mesaNome = null;
    try{ if($p->mesa_id && $p->mesa){ $mesaNome = $p->mesa->nome; } }catch(\Exception $e){}
    return [
      'id' => $p->id,
      'comanda' => $p->comanda,
      'mesa_id' => $p->mesa_id,
      'mesa_nome' => $mesaNome,
      'soma' => $soma,
      'itens_count' => $itensCount,
    ];
  }

  private function comandaEhQrOuAuto($p){
    $cmd = trim((string)($p->comanda ?? ''));
    if(stripos($cmd, 'QR-') === 0 || stripos($cmd, 'AA-') === 0) return true;
    $origem = strtolower(trim((string)($p->origem ?? '')));
    if(in_array($origem, ['qrcode', 'auto', 'aa', 'autoatendimento'], true)) return true;
    $obs = (string)($p->observacao ?? '');
    if(stripos($obs, '[QR]') !== false || stripos($obs, 'Autoatendimento') !== false) return true;
    return false;
  }

  private function repararOrigemComandasApp(){
    try {
      if (!Pedido::tabelaTemOrigem()) return;
      \Illuminate\Support\Facades\DB::table('pedidos')
        ->where(function ($w) {
          $w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
        })
        ->where(function ($w) {
          $w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
        })
        ->whereNotNull('comanda')
        ->where('comanda', '!=', '')
        ->where('comanda', 'not like', 'QR-%')
        ->where('comanda', 'not like', 'AA-%')
        ->where(function ($w) {
          $w->whereNull('origem')->orWhere('origem', '')->orWhere('origem', 'garcom');
        })
        ->where(function ($w) {
          $w->whereNull('observacao')->orWhere(function ($w2) {
            $w2->where('observacao', 'not like', '%[QR]%')
              ->where('observacao', 'not like', '%Autoatendimento%');
          });
        })
        ->update(['origem' => 'comanda']);
    } catch (\Throwable $e) {}
  }

  private function buscarComandaPdv($cod = null, $id = null){
    $q = Pedido::withoutGlobalScopes()
      ->where(function ($w) {
        $w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
      })
      ->where(function ($w) {
        $w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
      })
      ->whereNotNull('comanda')
      ->where('comanda', '!=', '');
    if ($id !== null && $id !== '') {
      $q->where('id', $id);
    } else {
      $cod = trim((string)$cod);
      if ($cod === '') return null;
      $q->where('comanda', $cod);
    }
    $pedido = $q->orderBy('id', 'desc')->first();
    if ($pedido && Pedido::tabelaTemOrigem()) {
      $origem = strtolower(trim((string)($pedido->origem ?? '')));
      if ($origem === '' || $origem === 'garcom') {
        try {
          $pedido->origem = 'comanda';
          $pedido->save();
        } catch (\Throwable $e) {}
      }
    }
    return $pedido;
  }

  public function emAbertoMesas(){
    try{
      $pedidos = Pedido::with('mesa')
        ->where('desativado', 0)
        ->where('status', 0)
        ->whereNotNull('mesa_id')
        ->orderBy('mesa_id')
        ->get();
      $lista = [];
      foreach($pedidos as $p){
        $soma = 0;
        try{ $soma = method_exists($p, 'somaItems') ? $p->somaItems() : 0; }catch(\Exception $e){}
        $itensCount = 0;
        try{ $itensCount = $p->itens ? count($p->itens) : 0; }catch(\Exception $e){}
        $mesaNome = '';
        try{ if($p->mesa){ $mesaNome = $p->mesa->nome ?? ''; } }catch(\Exception $e){}
        $lista[] = [
          'id' => $p->id,
          'comanda' => $p->comanda ?? '',
          'mesa_id' => $p->mesa_id,
          'mesa_nome' => $mesaNome,
          'valor' => (float)$soma,
          'itens_count' => $itensCount,
          'created_at' => (string)($p->created_at ?? ''),
        ];
      }
      return response()->json($lista);
    }catch(\Exception $e){
      return response()->json(['erro' => $e->getMessage()], 500);
    }
  }

  /**
   * Detalhe comanda/mesa para workspace PDV
   * GET /pedidos/pdvDetalhe/{id}
   */
  public function pdvDetalheComanda($id){
    try{
      $pedido = $this->buscarComandaPdv(null, $id);
      if(!$pedido){
        return response()->json(['erro' => 'Pedido nao encontrado'], 404);
      }
      try {
        $pedido->load(['mesa','itens.produto','itens.itensAdicionais.adicional','itens.tamanho','itens.sabores.produto.produto']);
      } catch (\Throwable $e) {}
      $itens = [];
      $total = 0;
      foreach($pedido->itens as $it){
        $nome = $it->produto->nome ?? 'Item';
        $qtd = (float)($it->quantidade ?? 1);
        $valor = (float)($it->valor ?? 0);
        $sub = $qtd * $valor;
        $total += $sub;
        $adics = [];
        try{
          foreach($it->itensAdicionais as $ia){
            $adics[] = $ia->adicional->nome ?? '';
          }
        }catch(\Exception $e){}
        $itens[] = [
          'id' => $it->id,
          'nome' => $nome,
          'quantidade' => $qtd,
          'valor' => $valor,
          'subtotal' => $sub,
          'status' => $it->status ? 'OK' : (empty($it->lote_token) ? 'NOVO' : 'PENDENTE'),
          'observacao' => $it->observacao ?? '',
          'adicionais' => array_filter($adics),
          'impresso' => !empty($it->impresso),
        ];
      }
      return response()->json([
        'id' => $pedido->id,
        'comanda' => $pedido->comanda ?? '',
        'mesa_id' => $pedido->mesa_id,
        'mesa_nome' => ($pedido->mesa->nome ?? '') ?: 'Avulsa',
        'valor_total' => $total,
        'itens' => $itens,
        'observacao' => $pedido->observacao ?? '',
      ]);
    }catch(\Exception $e){
      return response()->json(['erro' => $e->getMessage()], 500);
    }
  }



  /**
   * Impressao ESC/POS de TODOS os itens abertos da comanda/mesa (PDV workspace)
   * Nunca retorna HTML/PDF — somente texto ESC/POS
   * GET /pedidos/imprimirEscPosPdv/{id}
   */
  public function imprimirEscPosPdv($id){
    $pedido = Pedido::with(['mesa','itens.produto','itens.itensAdicionais.adicional','itens.tamanho','itens.sabores.produto.produto'])->find($id);
    if(!$pedido){
      return response('PEDIDO NAO ENCONTRADO', 404)
        ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    $itens = [];
    foreach($pedido->itens as $it){
      // imprime itens ainda nao concluidos (status false)
      if(!$it->status){
        $itens[] = $it;
      }
    }
    // se todos concluidos, imprime todos mesmo assim (reimpressao)
    if(count($itens) == 0){
      foreach($pedido->itens as $it){
        $itens[] = $it;
      }
    }
    if(count($itens) == 0){
      return response('COMANDA SEM ITENS', 200)
        ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    $public = getenv('SERVIDOR_WEB') ? 'public/' : '';
    $pathLogo = $public.'imgs/logo.jpg';

    $grupos = $this->agruparItensPorAmbiente($itens);
    $body = $this->renderGruposEscPos($grupos, $pathLogo);

    return response($body)
      ->header('Content-Type', 'text/plain; charset=utf-8');
  }

}
