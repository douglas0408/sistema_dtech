<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IBPT;
use App\Models\ItemIBTE;
use App\Models\ConfigNota;
use App\Services\IbptImportService;

class IbptController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $value = session('user_logged');
            if (!$value) {
                return redirect('/login');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $ibtes = IBPT::orderBy('uf')->get();

        $catalogo = ['ok' => false, 'erro' => 'Catalogo nao consultado'];
        try {
            $service = new IbptImportService();
            $catalogo = $service->descobrirVersaoAtual();
            if (!is_array($catalogo)) {
                $catalogo = ['ok' => false, 'erro' => 'Resposta invalida do catalogo'];
            }
            // garante chaves escalares na view
            if (!empty($catalogo['ok'])) {
                $catalogo['ano'] = is_array($catalogo['ano'] ?? null) ? '' : (string) ($catalogo['ano'] ?? '');
                $catalogo['versao'] = is_array($catalogo['versao'] ?? null) ? '' : (string) ($catalogo['versao'] ?? '');
                if ($catalogo['ano'] === '' || $catalogo['versao'] === '') {
                    $catalogo = ['ok' => false, 'erro' => 'Versao incompleta retornada pelo catalogo'];
                }
            } else {
                $catalogo['erro'] = is_array($catalogo['erro'] ?? null)
                    ? 'Falha ao ler catalogo'
                    : (string) ($catalogo['erro'] ?? 'Catalogo indisponivel');
            }
        } catch (\Throwable $e) {
            $catalogo = ['ok' => false, 'erro' => $e->getMessage()];
        }

        $ufPadrao = null;
        try {
            $cfg = ConfigNota::first();
            if ($cfg && !empty($cfg->UF)) {
                $ufPadrao = strtoupper($cfg->UF);
            }
        } catch (\Throwable $e) {}

        return view('ibpt/list')
            ->with('ibtes', $ibtes)
            ->with('catalogo', $catalogo)
            ->with('ufPadrao', $ufPadrao)
            ->with('estados', IBPT::estados())
            ->with('title', 'IBPT');
    }

    public function new()
    {
        $todos = IBPT::estados();
        $estados = [];
        foreach ($todos as $uf) {
            $res = IBPT::where('uf', $uf)->first();
            if ($res == null) {
                $estados[] = $uf;
            }
        }

        return view('ibpt/new')
            ->with('estados', $estados)
            ->with('title', 'IBPT — importação manual CSV');
    }

    public function refresh($id)
    {
        $ibpt = IBPT::find($id);
        return view('ibpt/new')
            ->with('ibpt', $ibpt)
            ->with('title', 'IBPT — atualizar via CSV');
    }

    public function importarAuto(Request $request)
    {
        $uf = strtoupper(trim((string) $request->input('uf', '')));
        if ($uf === '') {
            try {
                $cfg = ConfigNota::first();
                $uf = $cfg ? strtoupper((string) $cfg->UF) : '';
            } catch (\Throwable $e) {}
        }

        if ($uf === '') {
            session()->flash('mensagem_erro', 'Informe a UF para importar a tabela IBPT.');
            return redirect('/ibpt');
        }

        $versao = $request->input('versao');
        $ano = $request->input('ano');
        if (is_array($versao)) {
            $versao = null;
        }
        if (is_array($ano)) {
            $ano = null;
        }

        $service = new IbptImportService();
        $result = $service->importarUfAutomatico($uf, $versao, $ano);

        if (!empty($result['ok'])) {
            session()->flash('mensagem_sucesso', $result['mensagem']);
        } else {
            session()->flash('mensagem_erro', $result['erro'] ?? 'Falha na importação automática.');
        }
        return redirect('/ibpt');
    }

    public function importarTodas(Request $request)
    {
        @set_time_limit(600);
        $service = new IbptImportService();
        $disc = $service->descobrirVersaoAtual();
        if (empty($disc['ok'])) {
            session()->flash('mensagem_erro', is_array($disc['erro'] ?? null) ? 'Catalogo IBPT indisponivel.' : ($disc['erro'] ?? 'Catalogo IBPT indisponivel.'));
            return redirect('/ibpt');
        }

        $ok = 0;
        $erros = [];
        foreach (IBPT::estados() as $uf) {
            $r = $service->importarUfAutomatico($uf, $disc['versao'], $disc['ano']);
            if (!empty($r['ok'])) {
                $ok++;
            } else {
                $erros[] = $uf . ': ' . (is_array($r['erro'] ?? null) ? 'erro' : ($r['erro'] ?? 'erro'));
            }
        }

        $msg = "Importação automática concluída: {$ok} UF(s), versão {$disc['versao']}.";
        if (count($erros)) {
            $msg .= ' Falhas: ' . implode('; ', array_slice($erros, 0, 5));
            session()->flash('mensagem_erro', $msg);
        } else {
            session()->flash('mensagem_sucesso', $msg);
        }
        return redirect('/ibpt');
    }

    public function importar(Request $request)
    {
        $service = new IbptImportService();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->getRealPath();
            $ibptId = (int) $request->input('ibpt_id', 0);
            $uf = (string) $request->input('uf', '');
            $versao = (string) $request->input('versao', 'manual');

            if ($ibptId > 0) {
                $ibpt = IBPT::find($ibptId);
                if ($ibpt) {
                    $uf = $ibpt->uf;
                }
            }

            $result = $service->importarCsv($uf, $versao, $path, $ibptId);
            if (!empty($result['ok'])) {
                session()->flash('mensagem_sucesso', $result['mensagem']);
            } else {
                session()->flash('mensagem_erro', $result['erro'] ?? 'Erro na importação CSV.');
            }
            return redirect('/ibpt');
        }

        if ((int) $request->input('ibpt_id') > 0) {
            $result = IBPT::find($request->ibpt_id);
            if ($result) {
                $result->versao = $request->versao;
                $result->save();
                session()->flash('mensagem_sucesso', 'Versão atualizada!');
            }
        } else {
            session()->flash('mensagem_erro', 'Arquivo inválido!');
        }
        return redirect('/ibpt');
    }

    public function ver($id)
    {
        $ibpt = IBPT::find($id);
        $itens = ItemIBTE::where('ibte_id', $id)->paginate(100);
        return view('ibpt/ver')
            ->with('ibpt', $ibpt)
            ->with('itens', $itens)
            ->with('links', true)
            ->with('title', 'IBPT');
    }
}
