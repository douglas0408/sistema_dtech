<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ContatoAgendamento;

class AgendamentoContatoController extends Controller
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
        $lista = ContatoAgendamento::orderBy('id', 'desc')->paginate(30);
        return view('agendamentos.contatos', compact('lista'))->with('title', 'Contatos do site');
    }

    public function ver($id)
    {
        $item = ContatoAgendamento::findOrFail($id);
        if ($item->status === 'novo') { $item->status = 'lido'; $item->save(); }
        return view('agendamentos.contato_ver', compact('item'))->with('title', 'Mensagem #'.$id);
    }

    public function responder(Request $request)
    {
        $item = ContatoAgendamento::findOrFail($request->input('id'));
        $item->resposta = $request->input('resposta', '');
        $item->status = 'respondido';
        $item->save();
        session()->flash('mensagem_sucesso', 'Marcado como respondido.');
        return redirect('/agendamentos/contatos/'.$item->id);
    }

    public function delete($id)
    {
        ContatoAgendamento::where('id', $id)->delete();
        session()->flash('mensagem_sucesso', 'Mensagem removida.');
        return redirect('/agendamentos/contatos');
    }
}
