<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agendamento;
use App\Models\Funcionario;
use App\Models\FuncionarioDisponibilidade;
use App\Models\Cliente;

class AgendamentoGestaoController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('user_logged')) return redirect('/login');
            return $next($request);
        });
    }

    /** Painel modernizado com lista + atalhos */
    public function painel()
    {
        $hoje = date('Y-m-d');
        $proximos = Agendamento::with(['cliente', 'funcionario'])
            ->where('data', '>=', $hoje)
            ->orderBy('data')->orderBy('inicio')
            ->limit(80)->get();
        $funcionarios = Funcionario::orderBy('nome')->get();
        return view('agendamentos.painel', compact('proximos', 'funcionarios', 'hoje'))
            ->with('title', 'Agenda');
    }

    public function disponibilidades($funcionarioId = null)
    {
        $funcionarios = Funcionario::orderBy('nome')->get();
        $funcionario = null;
        $lista = collect();
        if ($funcionarioId) {
            $funcionario = Funcionario::find($funcionarioId);
            if ($funcionario) {
                $lista = FuncionarioDisponibilidade::where('funcionario_id', $funcionarioId)
                    ->orderBy('dia_semana')->orderBy('hora_inicio')->get();
            }
        }
        return view('agendamentos.disponibilidades', compact('funcionarios', 'funcionario', 'lista'))
            ->with('title', 'Disponibilidade');
    }

    public function disponibilidadeSalvar(Request $request)
    {
        $fid = (int) $request->input('funcionario_id');
        $dia = (int) $request->input('dia_semana');
        $ini = $request->input('hora_inicio');
        $fim = $request->input('hora_fim');
        if ($fid <= 0 || $ini === null || $fim === null) {
            session()->flash('mensagem_erro', 'Preencha os campos.');
            return redirect()->back();
        }
        FuncionarioDisponibilidade::create([
            'funcionario_id' => $fid,
            'dia_semana' => $dia,
            'hora_inicio' => strlen($ini) == 5 ? $ini.':00' : $ini,
            'hora_fim' => strlen($fim) == 5 ? $fim.':00' : $fim,
            'ativo' => 1,
        ]);
        session()->flash('mensagem_sucesso', 'Horário adicionado.');
        return redirect('/agendamentos/disponibilidade/'.$fid);
    }

    public function disponibilidadeDelete($id)
    {
        $row = FuncionarioDisponibilidade::find($id);
        $fid = $row ? $row->funcionario_id : null;
        if ($row) $row->delete();
        session()->flash('mensagem_sucesso', 'Horário removido.');
        return redirect($fid ? '/agendamentos/disponibilidade/'.$fid : '/agendamentos/disponibilidade');
    }

    /** Agenda do funcionário logado (usuario_id) */
    public function minhaAgenda()
    {
        $user = session('user_logged');
        $uid = is_array($user) ? ($user['id'] ?? null) : null;
        $func = null;
        if ($uid) {
            $func = Funcionario::where('usuario_id', $uid)->first();
        }
        // fallback: permite escolher funcionario se admin
        $funcionarioId = (int) request('funcionario_id', 0);
        if (!$func && $funcionarioId) {
            $func = Funcionario::find($funcionarioId);
        }
        $lista = collect();
        if ($func) {
            $lista = Agendamento::with(['cliente', 'itens'])
                ->where('funcionario_id', $func->id)
                ->where('data', '>=', date('Y-m-d', strtotime('-7 days')))
                ->orderBy('data')->orderBy('inicio')
                ->limit(100)->get();
        }
        $funcionarios = Funcionario::orderBy('nome')->get();
        return view('agendamentos.minha_agenda', compact('func', 'lista', 'funcionarios'))
            ->with('title', 'Minha agenda');
    }

    public function confirmarAtendimento($id)
    {
        $ag = Agendamento::findOrFail($id);
        $ag->status = true;
        $ag->save();
        session()->flash('mensagem_sucesso', 'Atendimento confirmado como realizado.');
        return redirect()->back();
    }
}
