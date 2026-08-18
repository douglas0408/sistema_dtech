<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\BairroMercado;

class MercadoBairroController extends Controller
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
        $v = str_replace(['R$',' '], '', $v);
        if (strpos($v, ',') !== false) { $v = str_replace('.', '', $v); $v = str_replace(',', '.', $v); }
        return (float)$v;
    }

    public function index()
    {
        return view('mercado.bairro.list')
            ->with('bairros', BairroMercado::orderBy('nome')->get())
            ->with('title', 'Bairros de entrega — Mercado');
    }

    public function new()
    {
        return view('mercado.bairro.register')->with('title', 'Novo bairro');
    }

    public function edit($id)
    {
        return view('mercado.bairro.register')
            ->with('bairro', BairroMercado::findOrFail($id))
            ->with('title', 'Editar bairro');
    }

    public function save(Request $request)
    {
        $request->validate(['nome' => 'required|max:100']);
        BairroMercado::create([
            'nome' => $request->nome,
            'valor_entrega' => $this->money($request->valor_entrega),
            'ativo' => 1,
        ]);
        session()->flash('mensagem_sucesso', 'Bairro cadastrado.');
        return redirect('/mercadoBairro');
    }

    public function update(Request $request)
    {
        $b = BairroMercado::findOrFail($request->id);
        $b->nome = $request->nome;
        $b->valor_entrega = $this->money($request->valor_entrega);
        $b->ativo = $request->has('ativo') ? 1 : 0;
        $b->save();
        session()->flash('mensagem_sucesso', 'Bairro atualizado.');
        return redirect('/mercadoBairro');
    }

    public function delete($id)
    {
        BairroMercado::where('id', $id)->delete();
        return redirect('/mercadoBairro');
    }
}
