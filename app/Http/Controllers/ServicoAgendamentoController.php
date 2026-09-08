<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\ServicoAgendamento;
use App\Models\CategoriaServicoAgendamento;
use App\Models\Servico;

class ServicoAgendamentoController extends Controller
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
        $itens = ServicoAgendamento::with(['categoria', 'servicoPrincipal'])->orderBy('nome')->get();
        return view('agendamentos.servicos.list', compact('itens'))
            ->with('title', 'Serviços — Agendamento (webapp)');
    }

    public function new()
    {
        $categorias = CategoriaServicoAgendamento::where('status', 1)->orderBy('nome')->get();
        if (!count($categorias)) {
            session()->flash('mensagem_erro', 'Cadastre uma categoria de agendamento primeiro.');
            return redirect('/agendamentos/categorias/new');
        }
        $servicos = Servico::orderBy('nome')->get();
        if (!count($servicos)) {
            session()->flash('mensagem_erro', 'Cadastre um serviço principal em /servicos (dados fiscais/NFS).');
            return redirect('/servicos');
        }
        return view('agendamentos.servicos.form', [
            'item' => null,
            'categorias' => $categorias,
            'servicos' => $servicos,
        ])->with('title', 'Novo serviço no webapp');
    }

    public function edit($id)
    {
        $item = ServicoAgendamento::find($id);
        if (!$item) {
            session()->flash('mensagem_erro', 'Serviço não encontrado.');
            return redirect('/agendamentos/servicos');
        }
        $categorias = CategoriaServicoAgendamento::orderBy('nome')->get();
        $servicos = Servico::orderBy('nome')->get();
        return view('agendamentos.servicos.form', compact('item', 'categorias', 'servicos'))
            ->with('title', 'Editar serviço webapp');
    }

    public function save(Request $request)
    {
        $request->validate([
            'categoria_id' => 'required|integer',
            'servico_id' => 'required|integer',
        ], [
            'categoria_id.required' => 'Selecione a categoria do webapp.',
            'servico_id.required' => 'Selecione o serviço principal (fiscal/NFS).',
        ]);

        $id = (int) $request->input('id');
        $item = $id ? ServicoAgendamento::find($id) : new ServicoAgendamento();
        if ($id && !$item) {
            session()->flash('mensagem_erro', 'Registro não encontrado.');
            return redirect('/agendamentos/servicos');
        }

        $item->categoria_id = (int) $request->input('categoria_id');
        $item->servico_id = (int) $request->input('servico_id');
        $item->nome = trim($request->input('nome', '')) ?: null;
        $item->descricao = trim($request->input('descricao', '')) ?: null;
        $valor = $request->input('valor');
        $item->valor = ($valor === null || $valor === '') ? null : (float) str_replace(',', '.', $valor);
        $tempo = $request->input('tempo_servico');
        $item->tempo_servico = ($tempo === null || $tempo === '') ? null : (int) $tempo;
        $item->status = $request->input('status') ? 1 : 0;
        $item->destaque = $request->input('destaque') ? 1 : 0;

        $dir = public_path('uploads/agendar/servicos');
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        if ($request->hasFile('imagem')) {
            $file = $request->file('imagem');
            $name = 'srv_'.time().'_'.mt_rand(100,999).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $name);
            $item->imagem = 'uploads/agendar/servicos/'.$name;
        }

        try {
            $item->save();
            session()->flash('mensagem_sucesso', 'Serviço do webapp salvo.');
        } catch (\Throwable $e) {
            session()->flash('mensagem_erro', $e->getMessage());
        }
        return redirect('/agendamentos/servicos');
    }

    public function delete($id)
    {
        try {
            $item = ServicoAgendamento::find($id);
            if ($item) $item->delete();
            session()->flash('mensagem_sucesso', 'Removido.');
        } catch (\Throwable $e) {
            session()->flash('mensagem_erro', $e->getMessage());
        }
        return redirect('/agendamentos/servicos');
    }
}
