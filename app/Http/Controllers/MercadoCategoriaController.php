<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CategoriaMercado;
use Illuminate\Support\Str;

class MercadoCategoriaController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('user_logged')) return redirect('/login');
            return $next($request);
        });
    }

    public function index()
    {
        return view('mercado.categoria.list')
            ->with('categorias', CategoriaMercado::orderBy('nome')->get())
            ->with('title', 'Categorias do Mercado');
    }

    public function new()
    {
        return view('mercado.categoria.register')->with('title', 'Nova categoria de mercado');
    }

    public function edit($id)
    {
        return view('mercado.categoria.register')
            ->with('categoria', CategoriaMercado::findOrFail($id))
            ->with('title', 'Editar categoria de mercado');
    }

    public function save(Request $request)
    {
        $request->validate(['nome' => 'required|max:100']);
        $path = '';
        if ($request->hasFile('file')) {
            @mkdir(public_path('imagens_categorias_mercado'), 0755, true);
            $path = Str::random(16) . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move(public_path('imagens_categorias_mercado'), $path);
        }
        CategoriaMercado::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao ?? '',
            'path' => $path,
            'status' => 1,
        ]);
        session()->flash('mensagem_sucesso', 'Categoria criada.');
        return redirect('/mercadoCategoria');
    }

    public function update(Request $request)
    {
        $c = CategoriaMercado::findOrFail($request->id);
        $c->nome = $request->nome;
        $c->descricao = $request->descricao ?? '';
        $c->status = $request->has('status') ? 1 : 0;
        if ($request->hasFile('file')) {
            @mkdir(public_path('imagens_categorias_mercado'), 0755, true);
            $path = Str::random(16) . '.' . $request->file('file')->getClientOriginalExtension();
            $request->file('file')->move(public_path('imagens_categorias_mercado'), $path);
            $c->path = $path;
        }
        $c->save();
        session()->flash('mensagem_sucesso', 'Categoria atualizada.');
        return redirect('/mercadoCategoria');
    }

    public function delete($id)
    {
        CategoriaMercado::where('id', $id)->delete();
        return redirect('/mercadoCategoria');
    }
}
