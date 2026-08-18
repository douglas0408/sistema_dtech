<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrdemServico;
use App\Models\Nfse;
use App\Models\ConfigNota;
use App\Services\NfseService;

class NfseController extends Controller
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
        $nfses = Nfse::with(['ordemServico', 'cliente'])->orderBy('id', 'desc')->limit(100)->get();
        return view('nfse/list')
            ->with('nfses', $nfses)
            ->with('title', 'NFS-e (padrão nacional)');
    }

    public function preview($ordemId)
    {
        $ordem = OrdemServico::with(['cliente', 'servicos.servico', 'cliente.cidade'])->find($ordemId);
        if (!$ordem) {
            session()->flash('mensagem_erro', 'OS não encontrada');
            return redirect('/ordemServico');
        }
        $service = new NfseService();
        $erros = $service->validarPreRequisitos($ordem);
        $config = ConfigNota::first();
        $preview = null;
        if (count($erros) === 0) {
            $numero = ((int) ($config->ultimo_numero_nfse ?? 0)) + 1;
            $serie = (string) ($config->numero_serie_nfse ?? '1');
            $preview = $service->montarDps($ordem, $numero, $serie);
        }
        return view('nfse/preview')
            ->with('ordem', $ordem)
            ->with('erros', $erros)
            ->with('preview', $preview)
            ->with('config', $config)
            ->with('title', 'Emitir NFS-e — OS #' . $ordemId);
    }

    public function emitir(Request $request, $ordemId)
    {
        $ordem = OrdemServico::with(['cliente', 'servicos.servico', 'cliente.cidade'])->find($ordemId);
        if (!$ordem) {
            session()->flash('mensagem_erro', 'OS não encontrada');
            return redirect('/ordemServico');
        }
        $service = new NfseService();
        $result = $service->emitir($ordem);
        if (!$result['ok']) {
            session()->flash('mensagem_erro', implode(' ', $result['erros']));
            return redirect('/nfse/preview/' . $ordemId);
        }
        session()->flash('mensagem_sucesso', 'NFS-e #' . $result['nfse']->numero . ' gerada com sucesso!');
        return redirect('/nfse/ver/' . $result['nfse']->id);
    }

    public function ver($id)
    {
        $nfse = Nfse::with(['ordemServico', 'cliente'])->find($id);
        if (!$nfse) {
            session()->flash('mensagem_erro', 'NFS-e não encontrada');
            return redirect('/nfse');
        }
        return view('nfse/ver')
            ->with('nfse', $nfse)
            ->with('title', 'NFS-e #' . $nfse->numero);
    }

    public function xml($id)
    {
        $nfse = Nfse::find($id);
        if (!$nfse || empty($nfse->xml)) {
            abort(404);
        }
        return response($nfse->xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="nfse-' . $nfse->numero . '.xml"',
        ]);
    }
}
