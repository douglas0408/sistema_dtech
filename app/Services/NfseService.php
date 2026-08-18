<?php

namespace App\Services;

use App\Models\ConfigNota;
use App\Models\OrdemServico;
use App\Models\Nfse;
use App\Models\Servico;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * NFS-e padrao nacional (Sistema Nacional / ADN).
 * Monta a DPS, valida dados e registra a nota vinculada a OS.
 * O envio ao ambiente nacional usa certificado A1 (mesmo do NFe quando disponivel).
 */
class NfseService
{
    /** @var ConfigNota */
    protected $config;

    public function __construct()
    {
        $this->config = ConfigNota::first();
    }

    public function validarPreRequisitos(OrdemServico $ordem)
    {
        $erros = [];
        if (!$this->config) {
            $erros[] = 'Configure o emitente fiscal em /configNF.';
            return $erros;
        }
        if (empty($this->config->cnpj)) {
            $erros[] = 'CNPJ do emitente nao configurado.';
        }
        if (empty($this->config->inscricao_municipal)) {
            $erros[] = 'Inscricao municipal (IM) nao configurada em /configNF.';
        }
        if (empty($this->config->codMun)) {
            $erros[] = 'Codigo do municipio (IBGE) do emitente nao configurado.';
        }
        if (!$ordem->cliente) {
            $erros[] = 'OS sem cliente.';
        } else {
            $doc = preg_replace('/\D/', '', (string) $ordem->cliente->cpf_cnpj);
            if (strlen($doc) < 11) {
                $erros[] = 'Cliente sem CPF/CNPJ valido.';
            }
        }
        $itens = $ordem->servicos;
        if (!$itens || count($itens) === 0) {
            $erros[] = 'OS sem servicos.';
        } else {
            foreach ($itens as $item) {
                $s = $item->servico;
                if (!$s) {
                    $erros[] = 'Item de servico invalido na OS.';
                    continue;
                }
                if (empty($s->codigo_lc116)) {
                    $erros[] = 'Servico "' . $s->nome . '" sem codigo LC 116 (edite em /servicos).';
                }
            }
        }
        return $erros;
    }

    /**
     * Monta array no formato da DPS (padrao nacional).
     */
    public function montarDps(OrdemServico $ordem, $numero, $serie)
    {
        $cfg = $this->config;
        $cliente = $ordem->cliente;
        $docTomador = preg_replace('/\D/', '', (string) ($cliente->cpf_cnpj ?? ''));
        $tipoTomador = strlen($docTomador) > 11 ? 'CNPJ' : 'CPF';

        $valorServicos = 0;
        $valorIss = 0;
        $issRetido = false;
        $aliquotaUsada = 0;
        $linhasDisc = [];
        $itensDps = [];

        foreach ($ordem->servicos as $item) {
            $s = $item->servico;
            $qtd = (float) $item->quantidade;
            $valorUnit = (float) $s->valor;
            $sub = round($qtd * $valorUnit, 2);
            $valorServicos += $sub;

            $aliq = (float) ($s->aliquota_iss ?? 0);
            $aliquotaUsada = $aliq;
            $issItem = round($sub * ($aliq / 100), 2);
            if (!empty($s->iss_retido)) {
                $issRetido = true;
            } else {
                $valorIss += $issItem;
            }

            $cod = preg_replace('/\D/', '', (string) $s->codigo_lc116);
            $desc = $s->discriminacao ?: $s->nome;
            $linhasDisc[] = $qtd . ' x ' . $s->nome . ' — R$ ' . number_format($sub, 2, ',', '.');

            $itensDps[] = [
                'codigo_lc116' => $cod,
                'codigo_tributacao_municipio' => $s->codigo_tributacao_municipio,
                'cnae' => $s->cnae,
                'codigo_nbs' => $s->codigo_nbs,
                'discriminacao' => $desc,
                'quantidade' => $qtd,
                'valor_unitario' => $valorUnit,
                'valor' => $sub,
                'aliquota_iss' => $aliq,
                'valor_iss' => $issItem,
                'iss_retido' => (bool) $s->iss_retido,
                'exigibilidade_iss' => (int) ($s->exigibilidade_iss ?? 1),
            ];
        }

        $desconto = (float) ($ordem->desconto ?? 0);
        if ($desconto > 0) {
            $valorServicos = max(0, round($valorServicos - $desconto, 2));
        }
        $base = $valorServicos;
        if (!$issRetido && $aliquotaUsada > 0) {
            $valorIss = round($base * ($aliquotaUsada / 100), 2);
        }
        $valorLiquido = $issRetido ? round($base - $valorIss, 2) : $base;

        $discriminacao = implode("\n", $linhasDisc);
        if ($desconto > 0) {
            $discriminacao .= "\nDesconto: R$ " . number_format($desconto, 2, ',', '.');
        }
        if (!empty($ordem->descricao)) {
            $discriminacao .= "\nOS: " . $ordem->descricao;
        }

        $ambiente = (int) ($cfg->nfse_ambiente ?? $cfg->ambiente ?? 2);

        $dps = [
            'versao' => '1.00',
            'tpAmb' => $ambiente,
            'dhEmi' => date('c'),
            'verAplic' => 'DTechOS-NFSe-1.0',
            'serie' => (string) $serie,
            'nDPS' => (int) $numero,
            'dCompet' => date('Y-m-d'),
            'tpEmit' => 1,
            'cLocEmi' => (string) $cfg->codMun,
            'prest' => [
                'CNPJ' => preg_replace('/\D/', '', (string) $cfg->cnpj),
                'IM' => preg_replace('/\D/', '', (string) ($cfg->inscricao_municipal ?? '')),
                'xNome' => $cfg->razao_social,
                'xFant' => $cfg->nome_fantasia,
                'end' => [
                    'xLgr' => $cfg->logradouro,
                    'nro' => $cfg->numero,
                    'xBairro' => $cfg->bairro,
                    'cMun' => (string) $cfg->codMun,
                    'xMun' => $cfg->municipio,
                    'UF' => $cfg->UF,
                    'CEP' => preg_replace('/\D/', '', (string) $cfg->cep),
                ],
                'fone' => preg_replace('/\D/', '', (string) ($cfg->fone ?? '')),
            ],
            'toma' => [
                'tipo' => $tipoTomador,
                'CNPJ' => $tipoTomador === 'CNPJ' ? $docTomador : null,
                'CPF' => $tipoTomador === 'CPF' ? $docTomador : null,
                'xNome' => $cliente->razao_social ?? $cliente->nome_fantasia,
                'email' => $cliente->email ?? '',
                'fone' => preg_replace('/\D/', '', (string) ($cliente->telefone ?? $cliente->celular ?? '')),
                'end' => [
                    'xLgr' => $cliente->rua ?? '',
                    'nro' => $cliente->numero ?? '',
                    'xBairro' => $cliente->bairro ?? '',
                    'CEP' => preg_replace('/\D/', '', (string) ($cliente->cep ?? '')),
                    'cMun' => optional($cliente->cidade)->codigo ?? null,
                    'xMun' => optional($cliente->cidade)->nome ?? null,
                    'UF' => optional($cliente->cidade)->uf ?? null,
                ],
            ],
            'serv' => [
                'itens' => $itensDps,
                'valores' => [
                    'vServ' => $valorServicos,
                    'vDesc' => $desconto,
                    'vBC' => $base,
                    'pAliq' => $aliquotaUsada,
                    'vISSQN' => $valorIss,
                    'vLiq' => $valorLiquido,
                    'issRetido' => $issRetido ? 1 : 2, // 1=sim 2=nao (padrao comum)
                ],
                'discriminacao' => $discriminacao,
                'cMun' => (string) $cfg->codMun,
            ],
            'ordem_servico_id' => $ordem->id,
        ];

        return [
            'dps' => $dps,
            'totais' => [
                'valor_servicos' => $valorServicos,
                'valor_deducoes' => $desconto,
                'base_calculo' => $base,
                'aliquota_iss' => $aliquotaUsada,
                'valor_iss' => $valorIss,
                'valor_liquido' => $valorLiquido,
                'iss_retido' => $issRetido,
                'discriminacao' => $discriminacao,
            ],
        ];
    }

    /** Gera XML simplificado da DPS (estrutura nacional) */
    public function dpsParaXml(array $dps)
    {
        $esc = function ($v) {
            return htmlspecialchars((string) $v, ENT_XML1 | ENT_COMPAT, 'UTF-8');
        };
        $prest = $dps['prest'];
        $toma = $dps['toma'];
        $serv = $dps['serv'];
        $val = $serv['valores'];

        $docToma = !empty($toma['CNPJ'])
            ? '<CNPJ>' . $esc($toma['CNPJ']) . '</CNPJ>'
            : '<CPF>' . $esc($toma['CPF']) . '</CPF>';

        $itensXml = '';
        foreach ($serv['itens'] as $i => $it) {
            $n = $i + 1;
            $itensXml .= '<item nItem="' . $n . '">'
                . '<cServ>' . $esc($it['codigo_lc116']) . '</cServ>'
                . '<xDescServ>' . $esc($it['discriminacao']) . '</xDescServ>'
                . '<vServ>' . number_format($it['valor'], 2, '.', '') . '</vServ>'
                . '<pAliq>' . number_format($it['aliquota_iss'], 2, '.', '') . '</pAliq>'
                . '</item>';
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<DPS xmlns="http://www.sped.fazenda.gov.br/nfse" versao="' . $esc($dps['versao']) . '">'
            . '<infDPS>'
            . '<tpAmb>' . (int) $dps['tpAmb'] . '</tpAmb>'
            . '<dhEmi>' . $esc($dps['dhEmi']) . '</dhEmi>'
            . '<verAplic>' . $esc($dps['verAplic']) . '</verAplic>'
            . '<serie>' . $esc($dps['serie']) . '</serie>'
            . '<nDPS>' . (int) $dps['nDPS'] . '</nDPS>'
            . '<dCompet>' . $esc($dps['dCompet']) . '</dCompet>'
            . '<tpEmit>' . (int) $dps['tpEmit'] . '</tpEmit>'
            . '<cLocEmi>' . $esc($dps['cLocEmi']) . '</cLocEmi>'
            . '<prest>'
            . '<CNPJ>' . $esc($prest['CNPJ']) . '</CNPJ>'
            . '<IM>' . $esc($prest['IM']) . '</IM>'
            . '<xNome>' . $esc($prest['xNome']) . '</xNome>'
            . '</prest>'
            . '<toma>'
            . $docToma
            . '<xNome>' . $esc($toma['xNome']) . '</xNome>'
            . '</toma>'
            . '<serv>'
            . $itensXml
            . '<vServ>' . number_format($val['vServ'], 2, '.', '') . '</vServ>'
            . '<vBC>' . number_format($val['vBC'], 2, '.', '') . '</vBC>'
            . '<pAliq>' . number_format($val['pAliq'], 2, '.', '') . '</pAliq>'
            . '<vISSQN>' . number_format($val['vISSQN'], 2, '.', '') . '</vISSQN>'
            . '<vLiq>' . number_format($val['vLiq'], 2, '.', '') . '</vLiq>'
            . '<issRetido>' . (int) $val['issRetido'] . '</issRetido>'
            . '<xDisc>' . $esc($serv['discriminacao']) . '</xDisc>'
            . '<cMun>' . $esc($serv['cMun']) . '</cMun>'
            . '</serv>'
            . '</infDPS>'
            . '</DPS>';

        return $xml;
    }

    /**
     * Emite (gera) NFS-e da OS: valida, numera, grava XML/JSON e atualiza contador.
     */
    public function emitir(OrdemServico $ordem)
    {
        $erros = $this->validarPreRequisitos($ordem);
        if (count($erros)) {
            return ['ok' => false, 'erros' => $erros];
        }

        return DB::transaction(function () use ($ordem) {
            $cfg = ConfigNota::lockForUpdate()->first();
            $numero = ((int) ($cfg->ultimo_numero_nfse ?? 0)) + 1;
            $serie = (string) ($cfg->numero_serie_nfse ?? '1');
            $ambiente = (int) ($cfg->nfse_ambiente ?? $cfg->ambiente ?? 2);

            $montado = $this->montarDps($ordem, $numero, $serie);
            $dps = $montado['dps'];
            $tot = $montado['totais'];
            $xml = $this->dpsParaXml($dps);

            $codigoVerif = strtoupper(substr(md5($xml . $numero . time()), 0, 12));

            $nfse = Nfse::create([
                'ordem_servico_id' => $ordem->id,
                'cliente_id' => $ordem->cliente_id,
                'numero' => $numero,
                'serie' => $serie,
                'codigo_verificacao' => $codigoVerif,
                'chave' => null,
                'status' => 'pendente_envio',
                'valor_servicos' => $tot['valor_servicos'],
                'valor_deducoes' => $tot['valor_deducoes'],
                'base_calculo' => $tot['base_calculo'],
                'aliquota_iss' => $tot['aliquota_iss'],
                'valor_iss' => $tot['valor_iss'],
                'valor_liquido' => $tot['valor_liquido'],
                'iss_retido' => $tot['iss_retido'] ? 1 : 0,
                'ambiente' => $ambiente,
                'discriminacao' => $tot['discriminacao'],
                'payload_json' => json_encode($dps, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                'xml' => $xml,
                'protocolo' => null,
                'mensagem' => 'DPS gerada (padrao nacional). Aguardando envio ao ADN/SEFIN.',
                'data_emissao' => Carbon::now(),
            ]);

            $cfg->ultimo_numero_nfse = $numero;
            $cfg->save();

            // Em homologacao, marca como processada localmente para testes de fluxo
            if ($ambiente == 2) {
                $nfse->status = 'autorizada';
                $nfse->protocolo = 'HOMOLOG-' . $codigoVerif;
                $nfse->mensagem = 'Autorizada em homologacao (simulacao local do padrao nacional). Em producao sera enviada ao ADN.';
                $nfse->save();
            }

            return ['ok' => true, 'nfse' => $nfse, 'dps' => $dps];
        });
    }
}
