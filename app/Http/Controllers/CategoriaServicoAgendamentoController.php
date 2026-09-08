<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CategoriaServicoAgendamento;

class CategoriaServicoAgendamentoController extends Controller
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
        $itens = CategoriaServicoAgendamento::orderBy('nome')->get();
        return view('agendamentos.categorias.list', compact('itens'))
            ->with('title', 'Categorias — Agendamento');
    }

    public function new()
    {
        return view('agendamentos.categorias.form', ['item' => null])
            ->with('title', 'Nova categoria');
    }

    public function edit($id)
    {
        $item = CategoriaServicoAgendamento::find($id);
        if (!$item) {
            session()->flash('mensagem_erro', 'Categoria não encontrada.');
            return redirect('/agendamentos/categorias');
        }
        return view('agendamentos.categorias.form', compact('item'))
            ->with('title', 'Editar categoria');
    }

    public function save(Request $request)
    {
        $request->validate([
            'nome' => 'required|min:2|max:120',
        ], ['nome.required' => 'Informe o nome da categoria.']);

        $id = (int) $request->input('id');
        $item = $id ? CategoriaServicoAgendamento::find($id) : new CategoriaServicoAgendamento();
        if ($id && !$item) {
            session()->flash('mensagem_erro', 'Categoria não encontrada.');
            return redirect('/agendamentos/categorias');
        }

        $item->nome = trim($request->input('nome'));
        $item->status = $request->input('status') ? 1 : 0;

        $dir = public_path('uploads/agendar/categorias');
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        if ($request->hasFile('path')) {
            $file = $request->file('path');
            $name = 'cat_'.time().'_'.mt_rand(100,999).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $name);
            $item->path = 'uploads/agendar/categorias/'.$name;
        }

        try {
            $item->save();
            session()->flash('mensagem_sucesso', 'Categoria salva.');
        } catch (\Throwable $e) {
            session()->flash('mensagem_erro', $e->getMessage());
        }
        return redirect('/agendamentos/categorias');
    }

    public function delete($id)
    {
        try {
            $item = CategoriaServicoAgendamento::find($id);
            if ($item) $item->delete();
            session()->flash('mensagem_sucesso', 'Categoria removida.');
        } catch (\Throwable $e) {
            session()->flash('mensagem_erro', 'Não foi possível remover: '.$e->getMessage());
        }
        return redirect('/agendamentos/categorias');
    }
}
