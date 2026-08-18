<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MercadoConfig;
use App\Models\CategoriaMercado;
use App\Models\ProdutoMercado;
use App\Models\ClienteMercado;
use App\Models\EnderecoMercado;
use App\Models\BairroMercado;
use App\Models\FuncionamentoMercado;
use App\Models\PedidoMercado;
use App\Models\ItemPedidoMercado;
use App\Helpers\MercadoCarrinho;
use App\Mail\AtivarClienteMercado;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Mail;

require_once __DIR__ . '/../../Helpers/EnvModulo.php';

class MercadoWebController extends Controller
{
    private function guardModulo()
    {
        if (!env_modulo_ativo('DELIVERY_MERCADO')) abort(404);
    }

    private function config()
    {
        $c = MercadoConfig::first();
        if (!$c) {
            $c = MercadoConfig::create([
                'email' => 'contato@mercadoteste.local',
                'funcionamento' => 'Seg a Sab 08:00 - 20:00',
                'descricao' => 'Mercado Teste',
                'nome_exibicao' => 'Mercado Teste',
                'telefone' => '', 'endereco' => '',
                'total_de_produtos' => 0, 'total_de_clientes' => 0, 'total_de_funcionarios' => 0,
            ]);
        }
        return $c;
    }

    private function abertoAgora()
    {
        try {
            if (!Schema::hasTable('funcionamento_mercado')) return true;
            $row = FuncionamentoMercado::where('dia', (int) date('w'))->first();
            if (!$row || !$row->ativo) return false;
            $now = date('H:i:s');
            return $now >= $row->inicio && $now <= $row->fim;
        } catch (\Throwable $e) { return true; }
    }

    private function viewData(array $extra = [])
    {
        $config = $this->config();
        return array_merge([
            'config' => $config,
            'banner' => !empty($config->banner) ? $config->banner : null,
            'carrinhoQtd' => MercadoCarrinho::quantidade(),
            'carrinhoTotal' => MercadoCarrinho::total(),
            'cliente' => MercadoCarrinho::cliente(),
            'aberto' => $this->abertoAgora(),
            'mpPublicKey' => env_modulo('MERCADOPAGO_PUBLIC_KEY', '') ?: env('MERCADOPAGO_PUBLIC_KEY', ''),
        ], $extra);
    }

    public function index(Request $request)
    {
        $this->guardModulo();
        $q = ProdutoMercado::where('status', 1);
        if ($request->busca) {
            $b = $request->busca;
            $q->where(function ($w) use ($b) {
                $w->where('nome', 'like', "%{$b}%")->orWhere('codigo_barras', 'like', "%{$b}%")->orWhere('referencia', 'like', "%{$b}%");
            });
        }
        if ($request->categoria_id) $q->where('categoria_id', $request->categoria_id);
        return view('mercado.web.index', $this->viewData([
            'produtos' => $q->orderBy('nome')->limit(60)->get(),
            'categorias' => CategoriaMercado::where('status', 1)->orderBy('nome')->get(),
            'destaques' => ProdutoMercado::where('status', 1)->where('destaque', 1)->orderBy('nome')->limit(12)->get(),
            'busca' => $request->busca, 'categoria_id' => $request->categoria_id,
            'title' => $this->config()->nome_exibicao ?? 'Mercado', 'showSearch' => true,
        ]));
    }

    public function produto($id)
    {
        $this->guardModulo();
        $produto = ProdutoMercado::with('categoria')->where('status', 1)->findOrFail($id);
        return view('mercado.web.produto', $this->viewData(['produto'=>$produto,'title'=>$produto->nome,'showSearch'=>false]));
    }

    public function carrinho()
    {
        $this->guardModulo();
        return view('mercado.web.carrinho', $this->viewData(['itens'=>MercadoCarrinho::itens(),'title'=>'Carrinho','showSearch'=>false]));
    }

    public function addCarrinho(Request $request)
    {
        $this->guardModulo();
        $ok = MercadoCarrinho::adicionar($request->produto_id, $request->quantidade ?: 1, $request->observacao ?? '');
        session()->flash($ok ? 'mensagem_sucesso' : 'mensagem_erro', $ok ? 'Item adicionado.' : 'Produto indisponível.');
        return redirect()->back();
    }

    public function updateCarrinho(Request $request)
    {
        $this->guardModulo();
        MercadoCarrinho::atualizar($request->produto_id, $request->quantidade);
        return redirect('/mercado/carrinho');
    }

    public function removeCarrinho($id)
    {
        $this->guardModulo();
        MercadoCarrinho::remover($id);
        return redirect('/mercado/carrinho');
    }

    public function loginForm()
    {
        $this->guardModulo();
        return view('mercado.web.login', $this->viewData(['title'=>'Entrar','showSearch'=>false]));
    }

    public function login(Request $request)
    {
        $this->guardModulo();
        $tel = preg_replace('/\D/', '', $request->telefone);
        $cliente = ClienteMercado::where('telefone', $tel)->orWhere('telefone', $request->telefone)->first();
        if (!$cliente && $request->email) {
            $cliente = ClienteMercado::where('email', $request->email)->first();
        }
        $ok = false;
        if ($cliente) {
            if (Hash::check($request->senha, $cliente->senha)) $ok = true;
            elseif ($cliente->senha === md5($request->senha) || $cliente->senha === $request->senha) $ok = true;
        }
        if (!$ok) {
            session()->flash('mensagem_erro', 'Telefone/e-mail ou senha inválidos.');
            return redirect('/mercado/login');
        }
        if (!(int)$cliente->ativo) {
            session()->flash('mensagem_erro', 'Conta ainda não ativada. Verifique seu e-mail e clique no link de ativação.');
            return redirect('/mercado/login');
        }
        MercadoCarrinho::setCliente([
            'id'=>$cliente->id,'nome'=>$cliente->nome,'telefone'=>$cliente->telefone,'email'=>$cliente->email,
        ]);
        return redirect($request->redirect ?: '/mercado/checkout');
    }

    public function registroForm()
    {
        $this->guardModulo();
        return view('mercado.web.registro', $this->viewData(['title'=>'Criar conta','showSearch'=>false]));
    }

    public function registro(Request $request)
    {
        $this->guardModulo();
        $request->validate([
            'nome' => 'required|max:120',
            'email' => 'required|email|max:120',
            'telefone' => 'required|max:30',
            'senha' => 'required|min:4|max:40',
        ]);
        $tel = preg_replace('/\D/', '', $request->telefone);
        if (ClienteMercado::where('telefone', $tel)->exists()) {
            session()->flash('mensagem_erro', 'Telefone já cadastrado. Faça login.');
            return redirect('/mercado/login');
        }
        if (ClienteMercado::where('email', $request->email)->exists()) {
            session()->flash('mensagem_erro', 'E-mail já cadastrado. Faça login.');
            return redirect('/mercado/login');
        }

        $token = Str::random(40);
        $cliente = ClienteMercado::create([
            'nome' => $request->nome,
            'sobre_nome' => $request->sobre_nome ?? '',
            'email' => $request->email,
            'telefone' => $tel,
            'senha' => Hash::make($request->senha),
            'cpf' => $request->cpf ?? '',
            'token' => $token,
            'data_token' => date('Y-m-d H:i:s'),
            'ativo' => 0,
        ]);

        $link = url('/mercado/ativar/' . $token);
        try {
            Mail::to($cliente->email)->send(new AtivarClienteMercado($cliente, $link));
            session()->flash('mensagem_sucesso', 'Cadastro realizado! Enviamos um e-mail para ativar sua conta.');
        } catch (\Throwable $e) {
            // fallback: mostra link se e-mail falhar (ambiente sem SMTP)
            \Log::warning('Mercado ativação e-mail: '.$e->getMessage());
            session()->flash('mensagem_sucesso', 'Cadastro ok, mas o e-mail não pôde ser enviado. Ative pelo link: '.$link);
        }
        return redirect('/mercado/login');
    }

    public function ativar($token)
    {
        $this->guardModulo();
        $cliente = ClienteMercado::where('token', $token)->first();
        if (!$cliente) {
            session()->flash('mensagem_erro', 'Link de ativação inválido ou expirado.');
            return redirect('/mercado/login');
        }
        $cliente->ativo = 1;
        $cliente->token = '';
        $cliente->save();
        session()->flash('mensagem_sucesso', 'Conta ativada! Agora você pode entrar.');
        return redirect('/mercado/login');
    }

    public function logout()
    {
        MercadoCarrinho::logoutCliente();
        return redirect('/mercado');
    }

    public function checkout()
    {
        $this->guardModulo();
        if (count(MercadoCarrinho::itens()) === 0) return redirect('/mercado/carrinho');
        $cli = MercadoCarrinho::cliente();
        if (!$cli) return redirect('/mercado/login?redirect=/mercado/checkout');
        $enderecos = EnderecoMercado::where('cliente_id', $cli['id'])->orderByDesc('padrao')->get();
        $bairros = Schema::hasTable('bairros_mercado')
            ? BairroMercado::where('ativo', 1)->orderBy('nome')->get() : collect([]);
        return view('mercado.web.checkout', $this->viewData([
            'itens'=>MercadoCarrinho::itens(),'enderecos'=>$enderecos,'bairros'=>$bairros,
            'title'=>'Finalizar pedido','showSearch'=>false,
        ]));
    }

    public function finalizar(Request $request)
    {
        $this->guardModulo();
        $cli = MercadoCarrinho::cliente();
        $itens = MercadoCarrinho::itens();
        if (!$cli || count($itens) === 0) return redirect('/mercado');

        $tipoEntrega = $request->tipo_entrega === 'retirada' ? 'retirada' : 'entrega';
        $taxa = 0; $enderecoTexto = 'Retirada no local'; $enderecoId = null; $bairroNome = ''; $bairroId = null;

        if ($tipoEntrega === 'entrega') {
            if ($request->endereco_id) {
                $end = EnderecoMercado::where('cliente_id', $cli['id'])->find($request->endereco_id);
                if ($end) {
                    $enderecoId = $end->id;
                    $enderecoTexto = trim("{$end->rua}, {$end->numero} - {$end->bairro}, {$end->cidade}");
                    $bairroNome = $end->bairro;
                }
            }
            if ($request->bairro_id) {
                $b = BairroMercado::find($request->bairro_id);
                if ($b) { $taxa = (float)$b->valor_entrega; $bairroId = $b->id; $bairroNome = $b->nome; }
            }
            if (!$enderecoId && $request->rua) {
                $end = EnderecoMercado::create([
                    'cliente_id'=>$cli['id'],'rua'=>$request->rua,'numero'=>$request->numero??'S/N',
                    'bairro'=>$request->bairro??$bairroNome,'cidade'=>$request->cidade??'',
                    'uf'=>strtoupper($request->uf??''),'cep'=>$request->cep??'',
                    'complemento'=>$request->complemento??'','referencia'=>$request->referencia??'','padrao'=>1,
                ]);
                $enderecoId = $end->id;
                $enderecoTexto = trim("{$end->rua}, {$end->numero} - {$end->bairro}");
            }
            if (!$enderecoId) {
                session()->flash('mensagem_erro', 'Informe o endereço de entrega.');
                return redirect('/mercado/checkout');
            }
        }

        $forma = $request->forma_pagamento ?: 'dinheiro';
        $troco = 0;
        if ($forma === 'dinheiro' && $request->troco_para) {
            $troco = (float) str_replace(['.',','],['','.'], $request->troco_para);
        }
        $subtotal = MercadoCarrinho::total();
        $hash = Str::random(20);
        $payload = [
            'cliente_id'=>$cli['id'],'valor_total'=>$subtotal+$taxa,'taxa_entrega'=>$taxa,'desconto'=>0,
            'forma_pagamento'=>$forma,'troco_para'=>$troco,'observacao'=>$request->observacao??'',
            'telefone'=>$cli['telefone'],'estado'=>'nv','motivo_estado'=>'','endereco_texto'=>$enderecoTexto,
            'bairro'=>$bairroNome,'data_registro'=>date('Y-m-d H:i:s'),'endereco_id'=>$enderecoId,
            'tipo_entrega'=>$tipoEntrega,'hash'=>$hash,'transacao_id'=>'','status_pagamento'=>in_array($forma,['pix','cartao'],true)?'pendente':'na_entrega','bairro_id'=>$bairroId,
        ];
        try {
            $cols = Schema::getColumnListing('pedidos_mercado');
            $payload = array_intersect_key($payload, array_flip($cols));
        } catch (\Throwable $e) {}

        $pedido = PedidoMercado::create($payload);
        foreach ($itens as $i) {
            ItemPedidoMercado::create([
                'pedido_id'=>$pedido->id,'produto_mercado_id'=>$i['produto_id'],'nome_produto'=>$i['nome'],
                'quantidade'=>$i['quantidade'],'valor'=>$i['valor'],'observacao'=>$i['observacao']??'','status'=>0,
            ]);
        }

        if ($forma === 'pix') {
            $pix = $this->criarPix($pedido, $cli);
            if (!empty($pix['ok'])) {
                $pedido->transacao_id = $pix['id'];
                $pedido->status_pagamento = $pix['status'];
                $pedido->save();
                MercadoCarrinho::limpar();
                return view('mercado.web.pix', $this->viewData([
                    'pedido'=>$pedido,'qr_base64'=>$pix['qr_base64']??'','qr_code'=>$pix['qr_code']??'',
                    'title'=>'Pagamento PIX','showSearch'=>false,
                ]));
            }
            session()->flash('mensagem_erro', $pix['erro'] ?? 'Falha ao gerar PIX. Pedido criado — pague na entrega ou tente novamente.');
        }

        MercadoCarrinho::limpar();
        return redirect('/mercado/pedido/'.($pedido->hash ?: $pedido->id));
    }

    private function criarPix($pedido, $cli)
    {
        $token = env_modulo('MERCADOPAGO_ACCESS_TOKEN','') ?: env('MERCADOPAGO_ACCESS_TOKEN','');
        if ($token === '') return ['ok'=>false,'erro'=>'Configure MERCADOPAGO_ACCESS_TOKEN no .env'];
        try {
            $payload = [
                'transaction_amount'=>(float)$pedido->valor_total,
                'description'=>'Pedido Mercado #'.$pedido->id,
                'payment_method_id'=>'pix',
                'payer'=>['email'=>$cli['email']?:('cliente'.$cli['id'].'@mercado.local')],
            ];
            $ch = curl_init('https://api.mercadopago.com/v1/payments');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER=>true, CURLOPT_POST=>true,
                CURLOPT_HTTPHEADER=>[
                    'Content-Type: application/json',
                    'Authorization: Bearer '.$token,
                    'X-Idempotency-Key: mercado-'.$pedido->id.'-'.time(),
                ],
                CURLOPT_POSTFIELDS=>json_encode($payload),
            ]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $data = json_decode($resp, true);
            if ($code>=200 && $code<300 && isset($data['id'])) {
                $td = $data['point_of_interaction']['transaction_data'] ?? [];
                return ['ok'=>true,'id'=>(string)$data['id'],'status'=>$data['status']??'pending','qr_base64'=>$td['qr_code_base64']??'','qr_code'=>$td['qr_code']??''];
            }
            return ['ok'=>false,'erro'=>$data['message']??'Erro Mercado Pago'];
        } catch (\Throwable $e) {
            return ['ok'=>false,'erro'=>$e->getMessage()];
        }
    }

    public function pedidoHash($hash)
    {
        $this->guardModulo();
        $pedido = PedidoMercado::with('itens')->where('hash',$hash)->first();
        if (!$pedido && is_numeric($hash)) $pedido = PedidoMercado::with('itens')->find($hash);
        if (!$pedido) abort(404);
        return view('mercado.web.pedido', $this->viewData(['pedido'=>$pedido,'title'=>'Pedido #'.$pedido->id,'showSearch'=>false]));
    }

    public function meusPedidos()
    {
        $this->guardModulo();
        $cli = MercadoCarrinho::cliente();
        if (!$cli) return redirect('/mercado/login?redirect=/mercado/meus-pedidos');
        $pedidos = PedidoMercado::with('itens')->where('cliente_id',$cli['id'])->orderByDesc('id')->limit(30)->get();
        return view('mercado.web.meus_pedidos', $this->viewData(['pedidos'=>$pedidos,'title'=>'Meus pedidos','showSearch'=>false]));
    }

    public function savePushToken(Request $request)
    {
        $cli = MercadoCarrinho::cliente();
        if ($cli && $request->token) ClienteMercado::where('id',$cli['id'])->update(['token_push'=>$request->token]);
        return response()->json(['ok'=>true]);
    }
}
