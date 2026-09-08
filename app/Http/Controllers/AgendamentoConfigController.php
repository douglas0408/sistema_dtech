<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ConfigAgendamento;

class AgendamentoConfigController extends Controller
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
        $config = ConfigAgendamento::atual();
        return view('agendamentos.config', compact('config'))->with('title', 'Configurações de Agendamento');
    }

    public function save(Request $request)
    {
        $config = ConfigAgendamento::atual();
        if (!is_object($config) || !method_exists($config, 'save')) {
            session()->flash('mensagem_erro', 'Execute o SQL de config_agendamentos.');
            return redirect('/agendamentos/config');
        }
        $config->nome_exibicao = $request->input('nome_exibicao', $config->nome_exibicao);
        $config->telefone = $request->input('telefone', '');
        $config->email = $request->input('email', '');
        $config->cor_primaria = $request->input('cor_primaria', '#2563EB');
        $config->texto_banner = $request->input('texto_banner', '');
        $config->subtitulo_banner = $request->input('subtitulo_banner', '');
        $config->sobre_nos = $request->input('sobre_nos', '');
        $config->email_confirmacao_assunto = $request->input('email_confirmacao_assunto', 'Confirme seu cadastro');
        $config->email_confirmacao_corpo = $request->input('email_confirmacao_corpo', '');
        $config->horario_inicio = $request->input('horario_inicio', '08:00');
        $config->horario_fim = $request->input('horario_fim', '18:00');
        $config->intervalo_minutos = (int) $request->input('intervalo_minutos', 30);
        $config->dias_antecedencia = (int) $request->input('dias_antecedencia', 30);
        $dir = public_path('uploads/agendar');
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        if ($request->hasFile('banner_1')) {
            $file = $request->file('banner_1');
            $name = 'banner_1_'.time().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $name);
            $config->banner_1 = 'uploads/agendar/'.$name;
        }
        try { $config->save(); session()->flash('mensagem_sucesso', 'Configurações salvas.'); }
        catch (\Throwable $e) { session()->flash('mensagem_erro', $e->getMessage()); }
        return redirect('/agendamentos/config');
    }
}
