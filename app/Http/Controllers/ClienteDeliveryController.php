<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClienteDelivery;
use App\Models\EnderecoDelivery;
use App\Models\BairroDelivery;
use App\Rules\CelularDup;
use App\Models\DeliveryConfig;
use App\Models\ProdutoFavoritoDelivery;

class ClienteDeliveryController extends Controller
{
    public function __construct(){
        $this->middleware(function ($request, $next) {
            $value = session('user_logged');
            if(!$value){
                return redirect("/login");
            }
            return $next($request);
        });
    }

    public function index(){
        $clientes = ClienteDelivery::orderBy('id', 'desc')->paginate(20);
        return view('clienteDelivery/list')
            ->with('title', 'Clientes')
            ->with('clientes', $clientes)
            ->with('links', true);
    }

    public function favoritos($id){
        $cliente = ClienteDelivery::find($id);
        return view('clienteDelivery/favoritos')
            ->with('title', 'Produtos favoritos')
            ->with('cliente', $cliente)
            ->with('favoritos', $cliente->favoritos);
    }

    public function push($id){
        $favorito = ProdutoFavoritoDelivery::find($id);
        return view('push/new')
            ->with('pushJs', true)
            ->with('titulo', $this->randomTitles())
            ->with('mensagem', $this->randomMensagem($favorito->produto))
            ->with('imagem', $favorito->produto->galeria[0]->path)
            ->with('referencia', $favorito->produto->id)
            ->with('cliente', $favorito->cliente->id." - ".$favorito->cliente->nome)
            ->with('title', 'Nova Push');
    }

    private function randomTitles(){
        $titles = [
            'Oferta especial para você',
            'Não perca isso',
            'Não deixe de comprar'
        ];
        return $titles[rand(0,2)];
    }

    private function randomMensagem($produto){
        $messages = [
            'Seu produto favorito '.$produto->produto->nome . ' está te aguardando',
            $produto->produto->nome . ' seu produto favorito com a gente',
            'Hoje é dia de comprar seu produto favorito '.$produto->produto->nome,
        ];
        return $messages[rand(0,2)];
    }

    public function pesquisa(Request $request){
        $pesquisa = $request->input('pesquisa');
        $clientes = ClienteDelivery::where('nome', 'LIKE', "%$pesquisa%")->get();
        return view('clienteDelivery/list')
            ->with('clientes', $clientes)
            ->with('title', 'Filtro Clientes');
    }

    public function edit($id){
        $cliente = ClienteDelivery::where('id', $id)->first();
        return view('clienteDelivery/register')
            ->with('title', 'Editar Cliente')
            ->with('cliente', $cliente);
    }

    public function delete($id){
        $cliente = ClienteDelivery::where('id', $id)->first();
        if($cliente->delete()){
            session()->flash("mensagem_sucesso", "Cliente removido com sucesso!");
        }else{
            session()->flash('mensagem_erro', 'Erro ao remover cliente!');
        }
        return redirect('/clientesDelivery');
    }

    public function update(Request $request){
        $cliente = ClienteDelivery::where('id', $request->id)->first();
        $this->_validate($request, $cliente->celular);

        $celular = str_replace("(", "", $request->celular);
        $celular = str_replace(")", "", $celular);
        $celular = str_replace(" ", "", $celular);
        $celular = str_replace("-", "", $celular);

        $cliente->celular = $request->celular;
        $cliente->email = $request->email;
        $cliente->nome = $request->nome;
        $cliente->sobre_nome = $request->sobre_nome;

        if($cliente->save()){
            session()->flash("mensagem_sucesso", "Cliente editado com sucesso!");
        }else{
            session()->flash('mensagem_erro', 'Erro ao editar cliente!');
        }
        return redirect('/clientesDelivery');
    }

    public function pedidos($id){
        $cliente = ClienteDelivery::where('id', $id)->first();
        $temp = $cliente->pedidos;
        $pedidos = [];
        foreach($temp as $p){
            if($p->valor_total > 0){
                array_push($pedidos, $p);
            }
        }
        return view('clienteDelivery/vendas')
            ->with('title', 'Pedidos de Cliente')
            ->with('cliente', $cliente)
            ->with('pedidos', $pedidos);
    }

    public function enderecos($id){
        $cliente = ClienteDelivery::where('id', $id)->first();
        return view('clienteDelivery/enderecos')
            ->with('title', 'Endereços do Cliente')
            ->with('cliente', $cliente);
    }

    public function enderecoEdit($id){
        $endereco = EnderecoDelivery::where('id', $id)->first();
        $bairros = BairroDelivery::orderBy('nome')->get();
        $config = DeliveryConfig::first();
        return view('clienteDelivery/enderecoEdit')
            ->with('title', 'Editar endereço')
            ->with('bairros', $bairros)
            ->with('config', $config)
            ->with('endereco', $endereco);
    }

    public function enderecosMap($id){
        $endereco = EnderecoDelivery::where('id', $id)->first();
        $config = DeliveryConfig::first();
        return view('clienteDelivery/enderecoMap')
            ->with('title', 'ver Mapa')
            ->with('mapJs', true)
            ->with('config', $config)
            ->with('endereco', $endereco);
    }

    public function updateEndereco(Request $request){
        $end = EnderecoDelivery::where('id', $request->id)->first();
        $this->_validateEnd($request);

        $end->rua = $request->rua;
        $end->numero = $request->numero;
        $end->bairro = $request->bairro ?? '';
        $end->referencia = $request->referencia;
        $end->bairro_id = $request->bairro_id;
        $end->latitude = $request->latitude ?? '';
        $end->longitude = $request->longitude ?? '';

        if($end->save()){
            session()->flash("mensagem_sucesso", "Endereço editado com sucesso!");
        }else{
            session()->flash('mensagem_erro', 'Erro ao editar endereço!');
        }
        return redirect('clientesDelivery/enderecos/'.$end->cliente->id);
    }

    // =============================================
    // MÉTODOS PARA ADICIONAR ENDEREÇO (COM SEQUENCIAL)
    // =============================================

    public function enderecosCreate($cliente_id)
    {
        $cliente = ClienteDelivery::findOrFail($cliente_id);
        $bairros = BairroDelivery::orderBy('nome')->get();

        return view('clienteDelivery.enderecosCreate')
            ->with('title', 'Adicionar Endereço')
            ->with('cliente', $cliente)
            ->with('bairros', $bairros);
    }

    public function enderecosStore(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:cliente_deliveries,id',
            'rua'        => 'required|string|max:50',
            'numero'     => 'required|string|max:10',
            'bairro_id'  => 'required|integer',
            'referencia' => 'nullable|string|max:30',
        ]);

        // Define o próximo número sequencial do endereço para o cliente
        $ultimo = EnderecoDelivery::where('cliente_id', $request->cliente_id)
            ->orderBy('id_endere', 'desc')
            ->first();

        $proximoSequencial = $ultimo ? $ultimo->id_endere + 1 : 1;

        EnderecoDelivery::create([
            'cliente_id' => $request->cliente_id,
            'rua'        => $request->rua,
            'numero'     => $request->numero,
            'bairro'     => $request->bairro ?? '',
            'bairro_id'  => $request->bairro_id,
            'referencia' => $request->referencia ?? '',
            'latitude'   => $request->latitude ?? '',
            'longitude'  => $request->longitude ?? '',
            'id_endere'  => $proximoSequencial,
        ]);

        session()->flash('mensagem_sucesso', 'Endereço adicionado com sucesso!');

        return redirect('/clientesDelivery/enderecos/' . $request->cliente_id);
    }

    private function _validate(Request $request, $celularAnterior){
        $rules = [
            'nome' => 'required|max:30',
            'sobre_nome' => 'required|max:30',
            'celular' => ['required','min:13', 'max:15',
                $request->celular == $celularAnterior ? null : new CelularDup ],
            'email' => 'required|max:50|email',
        ];
        $messages = [
            'nome.required' => 'O campo nome é obrigatório.',
            'nome.max' => 'Máximo de 30 caracteres',
            'sobre_nome.required' => 'O campo sobre nome é obrigatório.',
            'sobre_nome.max' => 'Máximo de 30 caracteres',
            'celular.required' => 'O campo celular é obrigatório.',
            'celular.min' => 'Mínimo de 13 caracteres',
            'celular.max' => 'Máximo de 15 caracteres',
            'email.required' => 'O campo email é obrigatório.',
            'email.max' => 'Máximo de 50 caracteres',
            'email.email' => 'Email inválido'
        ];
        $this->validate($request, $rules, $messages);
    }

    private function _validateEnd(Request $request){
        $rules = [
            'rua' => 'required|max:50',
            'numero' => 'required|max:10',
            'bairro' => $request->bairro ? 'required|max:30' : '',
            'referencia' => 'required|max:30',
        ];
        $messages = [
            'rua.required' => 'O campo rua é obrigatório.',
            'rua.max' => 'Máximo de 50 caracteres',
            'numero.required' => 'O campo número é obrigatório.',
            'numero.max' => 'Máximo de 10 caracteres',
            'bairro.required' => 'O campo bairro é obrigatório.',
            'bairro.max' => 'Máximo de 30 caracteres',
            'referencia.required' => 'O campo referência é obrigatório.',
            'referencia.max' => 'Máximo de 30 caracteres',
        ];
        $this->validate($request, $rules, $messages);
    }

    public function alterarStatus($id){
        $cliente = ClienteDelivery::find($id);
        $cliente->ativo = !$cliente->ativo;
        if($cliente->save()){
            session()->flash("mensagem_sucesso", "Status de cliente $cliente->nome alterado!");
        }else{
            session()->flash('mensagem_erro', 'Erro!');
        }
        return redirect('/clientesDelivery');
    }

    public function alterarSenha($id){
        $cliente = ClienteDelivery::find($id);
        return view('clienteDelivery/alterar_senha')
            ->with('title', 'Alterar senha')
            ->with('cliente', $cliente);
    }

    public function alterarSenhaStore(Request $request){
        $senha = $request->senha;
        $repitaSenha = $request->repita_senha;

        if(strlen($senha) == 0){
            session()->flash('mensagem_erro', 'Digite a senha!');
            return redirect()->back();
        }

        if($senha != $repitaSenha){
            session()->flash('mensagem_erro', 'Senhas não coincidem!');
            return redirect()->back();
        }

        $cliente = ClienteDelivery::find($request->id);
        $cliente->senha = md5($senha);
        $cliente->save();

        session()->flash("mensagem_sucesso", "Senha de cliente $cliente->nome alterada!");
        return redirect('/clientesDelivery');
    }

    // =============================================
    // NOVO MÉTODO DE EDIÇÃO DE ENDEREÇO (PARA A LISTAGEM)
    // =============================================
    public function editarEndereco($id)
    {
        $endereco = EnderecoDelivery::where('id', $id)->first();
        $bairros = BairroDelivery::orderBy('nome')->get();
        $config = DeliveryConfig::first() ?? (object)['usar_bairros' => 0];

        return view('clienteDelivery.enderecoEditNovo')
            ->with('title', 'Editar Endereço')
            ->with('endereco', $endereco)
            ->with('bairros', $bairros)
            ->with('config', $config);
    }
}