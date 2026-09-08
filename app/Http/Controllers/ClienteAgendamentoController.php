<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClienteAgendamento;
use App\Models\Agendamento;

class ClienteAgendamentoController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('user_logged')) return redirect('/login');
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $q = trim($request->input('pesquisa', ''));
        $query = ClienteAgendamento::orderBy('id', 'desc');
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('nome', 'like', "%$q%")
                    ->orWhere('sobrenome', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%")
                    ->orWhere('celular', 'like', "%$q%");
            });
        }
        $clientes = $query->paginate(25);
        return view('agendamentos.clientes_list', compact('clientes', 'q'))
            ->with('title', 'Clientes do agendamento');
    }

    public function edit($id)
    {
        $cliente = ClienteAgendamento::findOrFail($id);
        return view('agendamentos.clientes_form', compact('cliente'))
            ->with('title', 'Editar cliente');
    }

    public function new()
    {
        $cliente = null;
        return view('agendamentos.clientes_form', compact('cliente'))
            ->with('title', 'Novo cliente');
    }

    public function save(Request $request)
    {
        $id = (int) $request->input('id');
        $nome = trim($request->input('nome', ''));
        $sobrenome = trim($request->input('sobrenome', ''));
        $celular = preg_replace('/\D/', '', $request->input('celular', ''));
        $email = trim($request->input('email', ''));
        $ativo = $request->input('ativo') ? 1 : 0;
        $email_confirmado = $request->input('email_confirmado') ? 1 : 0;
        $obs = trim($request->input('observacao', ''));
        $senha = $request->input('senha', '');

        if (strlen($nome) < 2 || strlen($celular) < 8 || strlen($email) < 5) {
            session()->flash('mensagem_erro', 'Nome, celular e e-mail são obrigatórios.');
            return redirect()->back()->withInput();
        }

        $dup = ClienteAgendamento::where('email', $email)
            ->when($id > 0, function ($q) use ($id) { $q->where('id', '!=', $id); })
            ->first();
        if ($dup) {
            session()->flash('mensagem_erro', 'E-mail já cadastrado.');
            return redirect()->back()->withInput();
        }

        if ($id > 0) {
            $cliente = ClienteAgendamento::findOrFail($id);
        } else {
            $cliente = new ClienteAgendamento();
            if (strlen($senha) < 4) {
                session()->flash('mensagem_erro', 'Informe uma senha (mín. 4 caracteres).');
                return redirect()->back()->withInput();
            }
        }

        $cliente->nome = $nome;
        $cliente->sobrenome = $sobrenome;
        $cliente->celular = $celular;
        $cliente->email = $email;
        $cliente->ativo = $ativo;
        $cliente->email_confirmado = $email_confirmado;
        $cliente->observacao = $obs;
        if (strlen($senha) >= 4) {
            $cliente->senha = password_hash($senha, PASSWORD_BCRYPT);
        }
        $cliente->save();

        session()->flash('mensagem_sucesso', 'Cliente salvo com sucesso.');
        return redirect('/agendamentos/clientes');
    }

    public function delete($id)
    {
        $cliente = ClienteAgendamento::findOrFail($id);
        // não apaga se tiver agendamentos — só desativa
        $tem = Agendamento::where('cliente_agendamento_id', $id)->count();
        if ($tem > 0) {
            $cliente->ativo = 0;
            $cliente->save();
            session()->flash('mensagem_sucesso', 'Cliente possui agendamentos e foi desativado.');
        } else {
            $cliente->delete();
            session()->flash('mensagem_sucesso', 'Cliente removido.');
        }
        return redirect('/agendamentos/clientes');
    }

    public function alterarStatus($id)
    {
        $cliente = ClienteAgendamento::findOrFail($id);
        $cliente->ativo = $cliente->ativo ? 0 : 1;
        $cliente->save();
        session()->flash('mensagem_sucesso', $cliente->ativo ? 'Cliente ativado.' : 'Cliente desativado.');
        return redirect('/agendamentos/clientes');
    }

    public function pedidos($id)
    {
        $cliente = ClienteAgendamento::findOrFail($id);
        $lista = Agendamento::with('funcionario')
            ->where('cliente_agendamento_id', $id)
            ->orderBy('data', 'desc')
            ->paginate(30);
        return view('agendamentos.clientes_agendamentos', compact('cliente', 'lista'))
            ->with('title', 'Agendamentos do cliente');
    }
}
