<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ConfigAgendamento extends Model
{
    protected $table = 'config_agendamentos';
    protected $fillable = [
        'nome_exibicao','telefone','email','cor_primaria','texto_banner','subtitulo_banner','sobre_nos','email_confirmacao_assunto','email_confirmacao_corpo',
        'banner_1','banner_2','banner_3','horario_inicio','horario_fim','intervalo_minutos','dias_antecedencia',
    ];
    public static function atual()
    {
        try {
            $c = self::first();
            if ($c) return $c;
            try {
                return self::create([
                    'nome_exibicao'=>'Meu Negócio','cor_primaria'=>'#2563EB',
                    'texto_banner'=>'Agende seu horário','subtitulo_banner'=>'Reserve em segundos.',
                    'sobre_nos'=>'Conte aqui a história da sua empresa.',
                    'email_confirmacao_assunto'=>'Confirme seu cadastro',
                    'email_confirmacao_corpo'=>null,
                    'horario_inicio'=>'08:00:00','horario_fim'=>'18:00:00',
                    'intervalo_minutos'=>30,'dias_antecedencia'=>30,
                ]);
            } catch (\Throwable $e) {}
        } catch (\Throwable $e) {}
        return (object)[
            'nome_exibicao'=>'Meu Negócio','telefone'=>'','email'=>'','cor_primaria'=>'#2563EB',
            'texto_banner'=>'Agende seu horário','subtitulo_banner'=>'Reserve em segundos.',
            'sobre_nos'=>'Conte aqui a história da sua empresa.',
            'banner_1'=>null,'horario_inicio'=>'08:00:00','horario_fim'=>'18:00:00',
            'intervalo_minutos'=>30,'dias_antecedencia'=>30,
        ];
    }
}
