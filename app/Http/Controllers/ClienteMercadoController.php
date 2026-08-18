<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClienteMercado;
use App\Models\EnderecoMercado;
use App\Models\BairroMercado;
use App\Models\PedidoMercado;
use App\Models\MercadoConfig;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class ClienteMercadoController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('user_logged')) {
                return redirect('/login');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $clientes = ClienteMercado::orderBy('id', 'desc')->paginate(20);
        return view('clienteMercado.list')
            ->with('title', 'Clientes do Mercado')
            ->with('clientes', $clientes)
            ->with('links', true);
    }

    public function pesquisa(Request $request)
    {
        $pesquisa = $request->input('pesquisa');
        $q = ClienteMercado::query();
        $q->where(function ($w) use ($pesquisa) {
            if (Schema::hasColumn('clientes_mercado', 'nome')) {
                $w->orWhere('nome', 'LIKE', "%{$pesquisa}%");
            }
            if (Schema::hasColumn('clientes_mercado', 'sobre_nome')) {
                $w->orWhere('sobre_nome', 'LIKE', "%{$pesquisa}%");
            }
            if (Schema::hasColumn('clientes_mercado', 'telefone')) {
                $w->orWhere('telefone', 'LIKE', "%{$pesquisa}%");
            }
            if (Schema::hasColumn('clientes_mercado', 'celular')) {
                $w->orWhere('celular', 'LIKE', "%{$pesquisa}%");
            }
            if (Schema::hasColumn('clientes_mercado', 'email')) {
                $w->orWhere('email', 'LIKE', "%{$pesquisa}%");
            }
        });
        $clientes = $q->orderBy(Schema::hasColumn('clientes_mercado', 'nome') ? 'nome' : 'id')->get();
        return view('clienteMercado.list')
            ->with('title', 'Clientes do Mercado')
            ->with('clientes', $clientes)
            ->with('pesquisa', $pesquisa)
            ->with('links', false);
    }

    public function new()
    {
        return view('clienteMercado.register')
            ->with('title', 'Novo cliente mercado')
            ->with('cliente', null);
    }

    public function edit($id)
    {
        $cliente = ClienteMercado::findOrFail($id);
        return view('clienteMercado.register')
            ->with('title', 'Editar cliente mercado')
            ->with('cliente', $cliente);
    }

    public function save(Request $request)
    {
        $this->validateCliente($request, null);
        $tel = $this->apenasDigitos($request->celular ?: $request->telefone);
        $data = [
            'nome' => $request->nome,
            'sobre_nome' => $request->sobre_nome ?? '',
            'email' => $request->email ?? '',
            'telefone' => $tel,
            'celular' => $tel,
            'ativo' => 1,
            'token' => '',
            'senha' => md5($request->senha ?: '1234'),
        ];
        try {
            $cols = Schema::getColumnListing('clientes_mercado');
            $data = array_intersect_key($data, array_flip($cols));
        } catch (\Throwable $e) {}
        ClienteMercado::create($data);
        session()->flash('mensagem_sucesso', 'Cliente cadastrado!');
        return redirect('/clientesMercado');
    }

    public function update(Request $request)
    {
        $cliente = ClienteMercado::findOrFail($request->id);
        $this->validateCliente($request, $cliente->id);
        $tel = $this->apenasDigitos($request->celular ?: $request->telefone);
        if (Schema::hasColumn('clientes_mercado', 'nome')) {
            $cliente->nome = $request->nome;
        }
        if (Schema::hasColumn('clientes_mercado', 'sobre_nome')) {
            $cliente->sobre_nome = $request->sobre_nome ?? '';
        }
        if (Schema::hasColumn('clientes_mercado', 'email')) {
            $cliente->email = $request->email ?? '';
        }
        if (Schema::hasColumn('clientes_mercado', 'telefone')) {
            $cliente->telefone = $tel;
        }
        if (Schema::hasColumn('clientes_mercado', 'celular')) {
            $cliente->celular = $tel;
        }
        $cliente->save();
        session()->flash('mensagem_sucesso', 'Cliente atualizado!');
        return redirect('/clientesMercado');
    }

    public function delete($id)
    {
        $cliente = ClienteMercado::findOrFail($id);
        EnderecoMercado::where('cliente_id', $id)->delete();
        $cliente->delete();
        session()->flash('mensagem_sucesso', 'Cliente removido!');
        return redirect('/clientesMercado');
    }

    public function alterarStatus($id)
    {
        $cliente = ClienteMercado::findOrFail($id);
        $cliente->ativo = $cliente->ativo ? 0 : 1;
        $cliente->save();
        $lbl = $cliente->ativo ? 'ATIVADO' : 'DESATIVADO';
        session()->flash('mensagem_sucesso', "Cliente {$cliente->nome} {$lbl}!");
        return redirect('/clientesMercado');
    }

    public function alterarSenha($id)
    {
        $cliente = ClienteMercado::findOrFail($id);
        return view('clienteMercado.alterar_senha')
            ->with('title', 'Alterar senha')
            ->with('cliente', $cliente);
    }

    public function alterarSenhaStore(Request $request)
    {
        $senha = (string) ($request->senha ?? '');
        $repita = (string) ($request->repita_senha ?? '');
        if (strlen($senha) < 4) {
            session()->flash('mensagem_erro', 'Senha mínima 4 caracteres.');
            return back();
        }
        if ($senha !== $repita) {
            session()->flash('mensagem_erro', 'Senhas não coincidem.');
            return back();
        }
        $cliente = ClienteMercado::findOrFail($request->id);
        // md5 compatível com fluxo do delivery admin; webapp pode validar ambos
        $cliente->senha = md5($senha);
        $cliente->save();
        session()->flash('mensagem_sucesso', "Senha de {$cliente->nome} alterada!");
        return redirect('/clientesMercado');
    }

    public function pedidos($id)
    {
        $cliente = ClienteMercado::findOrFail($id);
        $pedidos = PedidoMercado::where('cliente_id', $id)->orderByDesc('id')->paginate(20);
        return view('clienteMercado.pedidos')
            ->with('title', 'Pedidos do cliente')
            ->with('cliente', $cliente)
            ->with('pedidos', $pedidos);
    }

    public function enderecos($id)
    {
        $cliente = ClienteMercado::with('enderecos')->findOrFail($id);
        return view('clienteMercado.enderecos')
            ->with('title', 'Endereços do cliente')
            ->with('cliente', $cliente)
            ->with('enderecos', $cliente->enderecos);
    }

    public function enderecosCreate($cliente_id)
    {
        $cliente = ClienteMercado::findOrFail($cliente_id);
        $bairros = BairroMercado::where('ativo', 1)->orderBy('nome')->get();
        $config = MercadoConfig::first() ?? (object) ['usar_bairros' => 1];
        return view('clienteMercado.enderecosCreate')
            ->with('title', 'Novo endereço')
            ->with('cliente', $cliente)
            ->with('bairros', $bairros)
            ->with('config', $config);
    }

    public function enderecosStore(Request $request)
    {
        $data = [
            'cliente_id' => $request->cliente_id,
            'rua' => $request->rua,
            'numero' => $request->numero,
            'bairro' => $request->bairro ?? '',
            'bairro_id' => $request->bairro_id ?: null,
            'cep' => $request->cep ?? '',
            'referencia' => $request->referencia ?? '',
            'latitude' => $request->latitude ?? '',
            'longitude' => $request->longitude ?? '',
            'cidade' => $request->cidade ?? '',
            'uf' => $request->uf ?? '',
        ];
        try {
            $cols = Schema::getColumnListing('enderecos_mercado');
            $data = array_intersect_key($data, array_flip($cols));
        } catch (\Throwable $e) {}
        EnderecoMercado::create($data);
        session()->flash('mensagem_sucesso', 'Endereço cadastrado!');
        return redirect('/clientesMercado/enderecos/' . $request->cliente_id);
    }

    public function enderecoEdit($id)
    {
        $endereco = EnderecoMercado::findOrFail($id);
        $bairros = BairroMercado::where('ativo', 1)->orderBy('nome')->get();
        $config = MercadoConfig::first() ?? (object) ['usar_bairros' => 1];
        return view('clienteMercado.enderecoEdit')
            ->with('title', 'Editar endereço')
            ->with('endereco', $endereco)
            ->with('bairros', $bairros)
            ->with('config', $config);
    }

    public function updateEndereco(Request $request)
    {
        $endereco = EnderecoMercado::findOrFail($request->id);
        $endereco->rua = $request->rua;
        $endereco->numero = $request->numero;
        $endereco->bairro = $request->bairro ?? '';
        $endereco->bairro_id = $request->bairro_id ?: null;
        if (Schema::hasColumn('enderecos_mercado', 'cep')) {
            $endereco->cep = $request->cep ?? '';
        }
        $endereco->referencia = $request->referencia ?? '';
        $endereco->latitude = $request->latitude ?? '';
        $endereco->longitude = $request->longitude ?? '';
        if (Schema::hasColumn('enderecos_mercado', 'cidade')) {
            $endereco->cidade = $request->cidade ?? '';
        }
        if (Schema::hasColumn('enderecos_mercado', 'uf')) {
            $endereco->uf = $request->uf ?? '';
        }
        $endereco->save();
        session()->flash('mensagem_sucesso', 'Endereço atualizado!');
        return redirect('/clientesMercado/enderecos/' . $endereco->cliente_id);
    }

    public function deleteEndereco($id)
    {
        $endereco = EnderecoMercado::findOrFail($id);
        $cid = $endereco->cliente_id;
        $endereco->delete();
        session()->flash('mensagem_sucesso', 'Endereço removido!');
        return redirect('/clientesMercado/enderecos/' . $cid);
    }

    private function apenasDigitos($v)
    {
        return preg_replace('/\D/', '', (string) $v);
    }

    private function validateCliente(Request $request, $ignoreId)
    {
        $digits = $this->apenasDigitos($request->celular ?: $request->telefone);
        $field = $request->filled('celular') ? 'celular' : 'telefone';
        $rules = [
            'nome' => 'required|max:120',
            $field => ['required', function ($attribute, $value, $fail) use ($digits, $ignoreId) {
                if (strlen($digits) < 10) {
                    $fail('Telefone inválido.');
                    return;
                }
                $q = ClienteMercado::query()->where(function ($w) use ($digits) {
                    if (Schema::hasColumn('clientes_mercado', 'telefone')) {
                        $w->orWhere('telefone', $digits);
                    }
                    if (Schema::hasColumn('clientes_mercado', 'celular')) {
                        $w->orWhere('celular', $digits);
                    }
                });
                if ($ignoreId) {
                    $q->where('id', '!=', $ignoreId);
                }
                if ($q->exists()) {
                    $fail('Telefone já cadastrado.');
                }
            }],
        ];
        $this->validate($request, $rules, [
            'nome.required' => 'Informe o nome.',
            'telefone.required' => 'Informe o celular.',
            'celular.required' => 'Informe o celular.',
        ]);
    }
}
