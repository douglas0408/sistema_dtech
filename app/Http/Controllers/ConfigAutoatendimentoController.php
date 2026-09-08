<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConfigAutoatendimento;
use Illuminate\Support\Facades\File;

class ConfigAutoatendimentoController extends Controller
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
        if (getenv('AUTOATENDIMENTO') != 1 && env('AUTOATENDIMENTO') != 1 && env('AUTOATENDIMENTO') !== '1') {
            return redirect('/')->with('mensagem_erro', 'Módulo Autoatendimento desativado no .env');
        }
        $config = ConfigAutoatendimento::atual();
        return view('configAutoatendimento/index')
            ->with('config', $config)
            ->with('banners', $config->listaBanners())
            ->with('title', 'Config. Autoatendimento');
    }

    public function save(Request $request)
    {
        $config = ConfigAutoatendimento::atual();
        $intervalo = max(2, min(60, (int) $request->input('intervalo_segundos', 5)));
        $config->intervalo_segundos = $intervalo;
        $config->titulo_tela = substr(trim($request->input('titulo_tela', 'Autoatendimento')), 0, 120);
        $config->subtitulo_tela = substr(trim($request->input('subtitulo_tela', '')), 0, 191);
        $config->inatividade_minutos = max(1, min(120, (int) $request->input('inatividade_minutos', 5)));
        $config->segundos_retorno = max(3, min(120, (int) $request->input('segundos_retorno', 15)));
        $config->impressora_qz = substr(trim($request->input('impressora_qz', '')), 0, 120);
        $config->impressao_ativa = $request->input('impressao_ativa') ? 1 : 0;
        $config->paga_dinheiro = $request->input('paga_dinheiro') ? 1 : 0;
        $config->paga_cartao = $request->input('paga_cartao') ? 1 : 0;
        $config->paga_pix = $request->input('paga_pix') ? 1 : 0;
        $config->pix_qrcode = $request->input('pix_qrcode') ? 1 : 0;
        $tto = (int)$request->input('pix_timeout_seg', 120);
        if($tto < 30) $tto = 30;
        if($tto > 600) $tto = 600;
        $config->pix_timeout_seg = $tto;

        $atuais = $config->listaBanners();

        // Remover selecionados
        $remover = $request->input('remover', []);
        if (is_array($remover) && count($remover)) {
            $novos = [];
            foreach ($atuais as $i => $path) {
                if (in_array((string)$i, $remover) || in_array($path, $remover)) {
                    $full = public_path($path);
                    if (is_file($full)) @unlink($full);
                    continue;
                }
                $novos[] = $path;
            }
            $atuais = $novos;
        }

        // Upload novos (máx 10 no total)
        $dir = public_path('autoatendimento/banners');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        if ($request->hasFile('banners_novos')) {
            foreach ($request->file('banners_novos') as $file) {
                if (count($atuais) >= 10) break;
                if (!$file || !$file->isValid()) continue;
                $ext = strtolower($file->getClientOriginalExtension());
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) continue;
                $name = 'banner_' . date('YmdHis') . '_' . mt_rand(100, 999) . '.' . $ext;
                $file->move($dir, $name);
                $atuais[] = 'autoatendimento/banners/' . $name;
            }
        }

        $config->banners = json_encode(array_values(array_slice($atuais, 0, 10)));
        $config->save();

        return redirect('/configAutoatendimento')->with('mensagem_sucesso', 'Configuração salva.');
    }
}
