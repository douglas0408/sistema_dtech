<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ConfigAutoatendimento extends Model
{
    protected $table = 'config_autoatendimentos';

    protected $fillable = [
        'intervalo_segundos', 'banners', 'titulo_tela', 'subtitulo_tela',
        'inatividade_segundos', 'proxima_senha', 'segundos_retorno', 'impressora_qz', 'impressao_ativa',
    ];

    public static function atual()
    {
        $c = self::first();
        if (!$c) {
            $c = self::create([
                'intervalo_segundos' => 5,
                'banners' => '[]',
                'titulo_tela' => 'Autoatendimento',
                'subtitulo_tela' => '',
                'inatividade_segundos' => 5,
                'proxima_senha' => 1,
            ]);
        }
        return $c;
    }

    public function listaBanners()
    {
        $arr = json_decode($this->banners ?: '[]', true);
        if (!is_array($arr)) return [];
        return array_values(array_filter($arr, function ($p) {
            return is_string($p) && $p !== '';
        }));
    }

    public function intervalo()
    {
        $s = (int) $this->intervalo_segundos;
        return $s >= 2 ? $s : 5;
    }

    public function inatividadeSegundos()
    {
        // Aceita coluna nova (segundos) ou antiga (minutos) se ainda existir no registro
        if (isset($this->inatividade_segundos) && $this->inatividade_segundos !== null) {
            $s = (int) $this->inatividade_segundos;
        } else {
            $s = (int) ($this->inatividade_minutos ?? 300) * (isset($this->attributes['inatividade_minutos']) && !isset($this->attributes['inatividade_segundos']) ? 60 : 1);
            if ($s < 10 && isset($this->attributes['inatividade_minutos'])) {
                $s = (int)$this->inatividade_minutos * 60; // legado em minutos
            }
        }
        return $s >= 10 ? $s : 300;
    }

    /** @deprecated use inatividadeSegundos */
    public function inatividadeMinutos()
    {
        return max(1, (int) ceil($this->inatividadeSegundos() / 60));
    }

    /** Gera e reserva a próxima senha sequencial (thread-safe o quanto possível). */

    public function segundosRetorno()
    {
        $s = (int) ($this->segundos_retorno ?? 15);
        return $s >= 3 ? $s : 15;
    }

    public function impressaoAtiva()
    {
        return (int) ($this->impressao_ativa ?? 1) === 1;
    }

    public static function proximaSenha()
    {
        return DB::transaction(function () {
            $c = self::lockForUpdate()->first();
            if (!$c) {
                $c = self::create([
                    'intervalo_segundos' => 5,
                    'banners' => '[]',
                    'inatividade_segundos' => 5,
                    'proxima_senha' => 2,
                ]);
                return 1;
            }
            $senha = (int) ($c->proxima_senha ?: 1);
            if ($senha < 1) $senha = 1;
            $c->proxima_senha = $senha + 1;
            $c->save();
            return $senha;
        });
    }
}
