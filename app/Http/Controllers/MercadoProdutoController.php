<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdutoMercado;
use App\Models\CategoriaMercado;
use App\Models\Produto;
use App\Models\Categoria;
use App\Models\ConfigNota;
use App\Models\Tributacao;
use Illuminate\Support\Str;

class MercadoProdutoController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('user_logged')) return redirect('/login');
            return $next($request);
        });
    }

    private function money($v)
    {
        if ($v === null || $v === '') return 0;
        $v = str_replace('R$', '', $v);
        $v = str_replace(' ', '', $v);
        if (strpos($v, ',') !== false) {
            $v = str_replace('.', '', $v);
            $v = str_replace(',', '.', $v);
        }
        return (float) $v;
    }

    public function index(Request $request)
    {
        $q = ProdutoMercado::with(['categoria', 'produto'])->orderByDesc('id');
        if ($request->pesquisa) {
            $p = $request->pesquisa;
            $q->where(function ($w) use ($p) {
                $w->where('nome', 'like', "%$p%")
                  ->orWhere('codigo_barras', 'like', "%$p%")
                  ->orWhere('referencia', 'like', "%$p%");
            });
        }
        return view('mercado.produto.list')
            ->with('produtos', $q->paginate(40))
            ->with('links', true)
            ->with('title', 'Produtos do Mercado');
    }

    public function new()
    {
        return view('mercado.produto.register')
            ->with('categorias', CategoriaMercado::orderBy('nome')->get())
            ->with('produtos', Produto::orderBy('nome')->get())
            ->with('title', 'Cadastrar Produto para Mercado');
    }

    public function edit($id)
    {
        return view('mercado.produto.register')
            ->with('produto', ProdutoMercado::findOrFail($id))
            ->with('categorias', CategoriaMercado::orderBy('nome')->get())
            ->with('produtos', Produto::orderBy('nome')->get())
            ->with('title', 'Editar Produto de Mercado');
    }

    public function save(Request $request)
    {
        $request->validate([
            'categoria_id' => 'required',
            'valor' => 'required',
        ]);

        $categoria = CategoriaMercado::findOrFail($request->categoria_id);
        $produtoId = $request->produto_id;
        $nome = $request->nome;

        // Se não selecionou produto do estoque e digitou nome → cria no cadastro principal
        if (empty($produtoId) && !empty($request->produto_novo)) {
            $nome = $request->produto_novo;
            $catSistema = Categoria::first();
            $config = ConfigNota::first();
            $natureza = method_exists(Produto::class, 'firstNatureza') ? Produto::firstNatureza() : null;

            $novo = [
                'nome' => $nome,
                'categoria_id' => $catSistema->id ?? 1,
                'cor' => $request->cor ?? '',
                'valor_venda' => $this->money($request->valor),
                'valor_compra' => 0,
                'percentual_lucro' => 0,
                'NCM' => $request->NCM ?? '',
                'codBarras' => $request->codigo_barras ?? '',
                'referencia' => $request->referencia ?? '',
                'unidade_venda' => $request->unidade ?: 'UN',
                'gerenciar_estoque' => 0,
                'estoque_minimo' => 0,
                'alerta_venc' => 0,
            ];
            if ($natureza) $novo['natureza_id'] = $natureza->id ?? ($natureza['id'] ?? null);
            if ($config) {
                // campos opcionais
            }
            try {
                $prod = Produto::create($novo);
                $produtoId = $prod->id;
            } catch (\Throwable $e) {
                // fallback mínimo
                try {
                    $prod = Produto::create([
                        'nome' => $nome,
                        'categoria_id' => $catSistema->id ?? 1,
                        'valor_venda' => $this->money($request->valor),
                        'valor_compra' => 0,
                        'unidade_venda' => $request->unidade ?: 'UN',
                    ]);
                    $produtoId = $prod->id;
                } catch (\Throwable $e2) {
                    session()->flash('mensagem_erro', 'Não foi possível criar o produto no cadastro principal: ' . $e2->getMessage());
                    return redirect()->back()->withInput();
                }
            }
        }

        if ($produtoId && empty($nome)) {
            $pBase = Produto::find($produtoId);
            $nome = $pBase->nome ?? 'Produto';
        }

        $img = '';
        if ($request->hasFile('file')) {
            @mkdir(public_path('imagens_produtos_mercado'), 0755, true);
            $img = Str::random(20) . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move(public_path('imagens_produtos_mercado'), $img);
        }

        ProdutoMercado::create([
            'categoria_id' => $categoria->id,
            'produto_id' => $produtoId ?: null,
            'nome' => $nome,
            'descricao' => $request->descricao ?? '',
            'valor' => $this->money($request->valor),
            'valor_anterior' => $this->money($request->valor_anterior),
            'imagem' => $img,
            'codigo_barras' => $request->codigo_barras ?? '',
            'referencia' => $request->referencia ?? '',
            'unidade' => $request->unidade ?: 'UN',
            'status' => 1,
            'destaque' => $request->has('destaque') ? 1 : 0,
            'estoque' => $request->estoque !== null && $request->estoque !== '' ? $request->estoque : null,
        ]);

        session()->flash('mensagem_sucesso', 'Produto de mercado cadastrado!');
        return redirect('/mercadoProduto');
    }

    public function update(Request $request)
    {
        $p = ProdutoMercado::findOrFail($request->id);
        $p->categoria_id = $request->categoria_id;
        if ($request->produto_id) $p->produto_id = $request->produto_id;
        $p->nome = $request->nome ?: $p->nome;
        $p->descricao = $request->descricao ?? '';
        $p->valor = $this->money($request->valor);
        $p->valor_anterior = $this->money($request->valor_anterior);
        $p->codigo_barras = $request->codigo_barras ?? '';
        $p->referencia = $request->referencia ?? '';
        $p->unidade = $request->unidade ?: 'UN';
        $p->status = $request->has('status') ? 1 : 0;
        $p->destaque = $request->has('destaque') ? 1 : 0;
        if ($request->hasFile('file')) {
            @mkdir(public_path('imagens_produtos_mercado'), 0755, true);
            $img = Str::random(20) . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move(public_path('imagens_produtos_mercado'), $img);
            $p->imagem = $img;
        }
        $p->save();
        session()->flash('mensagem_sucesso', 'Produto atualizado!');
        return redirect('/mercadoProduto');
    }

    public function delete($id)
    {
        ProdutoMercado::where('id', $id)->delete();
        session()->flash('mensagem_sucesso', 'Removido.');
        return redirect('/mercadoProduto');
    }

    public function alterarStatus($id)
    {
        $p = ProdutoMercado::findOrFail($id);
        $p->status = $p->status ? 0 : 1;
        $p->save();
        return redirect('/mercadoProduto');
    }

    public function alterarDestaque($id)
    {
        $p = ProdutoMercado::findOrFail($id);
        $p->destaque = $p->destaque ? 0 : 1;
        $p->save();
        return redirect('/mercadoProduto');
    }
}
