<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\MotoboyMercado;
use Illuminate\Support\Facades\Hash;

class MercadoMotoboyController extends Controller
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
        return view('mercado.motoboy.list')
            ->with('motoboys', MotoboyMercado::orderBy('nome')->get())
            ->with('title', 'Motoboys do Mercado');
    }

    public function new()
    {
        return view('mercado.motoboy.register')->with('title', 'Novo motoboy');
    }

    public function edit($id)
    {
        return view('mercado.motoboy.register')
            ->with('motoboy', MotoboyMercado::findOrFail($id))
            ->with('title', 'Editar motoboy');
    }

    public function save(Request $request)
    {
        $request->validate(['nome' => 'required|max:120']);
        MotoboyMercado::create([
            'nome' => $request->nome,
            'telefone' => $request->telefone ?? '',
            'senha' => $request->senha ? Hash::make($request->senha) : '',
            'ativo' => 1,
        ]);
        session()->flash('mensagem_sucesso', 'Motoboy cadastrado.');
        return redirect('/mercadoMotoboy');
    }

    public function update(Request $request)
    {
        $m = MotoboyMercado::findOrFail($request->id);
        $m->nome = $request->nome;
        $m->telefone = $request->telefone ?? '';
        $m->ativo = $request->has('ativo') ? 1 : 0;
        if ($request->senha) $m->senha = Hash::make($request->senha);
        $m->save();
        session()->flash('mensagem_sucesso', 'Motoboy atualizado.');
        return redirect('/mercadoMotoboy');
    }

    public function delete($id)
    {
        MotoboyMercado::where('id', $id)->delete();
        return redirect('/mercadoMotoboy');
    }
}
