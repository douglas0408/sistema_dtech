<?php

namespace App\Services;

use App\Models\IBPT;
use App\Models\ItemIBTE;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Importacao automatica da tabela IBPT (De Olho no Imposto).
 * Fonte: API estatica open-source (espelho das tabelas oficiais).
 * Mantem compatibilidade com CSV manual.
 */
class IbptImportService
{
    const API_BASE = 'https://ibpt.valraw.com.br/api';

    /**
     * @return array{ok:bool,ano?:string,versao?:string,erro?:string}
     */
    public function descobrirVersaoAtual()
    {
        try {
            // 1) Tenta meta.json
            $meta = $this->httpGetJson(self::API_BASE . '/meta.json');
            $ano = $this->extrairAno($meta);

            // 2) Se nao achou ano, tenta anos recentes no index
            if ($ano === null) {
                foreach ([date('Y'), (string) (date('Y') - 1), (string) (date('Y') - 2)] as $y) {
                    $idx = $this->httpGetJson(self::API_BASE . '/' . $y . '/index.json');
                    if (is_array($idx) && count($idx)) {
                        $ano = (string) $y;
                        $versao = $this->extrairMelhorVersao($idx, $ano);
                        if ($versao) {
                            return ['ok' => true, 'ano' => $ano, 'versao' => $versao];
                        }
                    }
                }
            }

            if ($ano === null) {
                // 3) Probe direto nas versoes candidatas conhecidas
                $probe = $this->probeVersaoConhecida();
                if ($probe) {
                    return $probe;
                }
                return ['ok' => false, 'erro' => 'Nao foi possivel determinar o ano da tabela IBPT. Verifique se o servidor acessa a internet (HTTPS).'];
            }

            $idx = $this->httpGetJson(self::API_BASE . '/' . $ano . '/index.json');
            $versao = $this->extrairMelhorVersao($idx, $ano);

            if (!$versao) {
                $probe = $this->probeVersaoConhecida($ano);
                if ($probe) {
                    return $probe;
                }
                return ['ok' => false, 'erro' => 'Versao da tabela IBPT nao encontrada para o ano ' . $ano];
            }

            return ['ok' => true, 'ano' => (string) $ano, 'versao' => (string) $versao];
        } catch (\Throwable $e) {
            Log::warning('IBPT descobrirVersao: ' . $e->getMessage());
            $probe = $this->probeVersaoConhecida();
            if ($probe) {
                return $probe;
            }
            return ['ok' => false, 'erro' => 'Erro ao consultar catalogo IBPT: ' . $e->getMessage()];
        }
    }

    /**
     * Extrai ano (string numerica) de estruturas variadas do meta.
     */
    protected function extrairAno($meta)
    {
        if (!is_array($meta)) {
            return null;
        }

        $candidatos = [];

        foreach (['anos', 'years', 'year'] as $key) {
            if (!isset($meta[$key])) {
                continue;
            }
            $val = $meta[$key];
            if (is_array($val)) {
                foreach ($val as $item) {
                    $y = $this->normalizarAno($item);
                    if ($y) {
                        $candidatos[] = $y;
                    }
                }
            } else {
                $y = $this->normalizarAno($val);
                if ($y) {
                    $candidatos[] = $y;
                }
            }
        }

        // meta como lista de anos ou objetos
        if (!$this->isAssoc($meta)) {
            foreach ($meta as $item) {
                $y = $this->normalizarAno($item);
                if ($y) {
                    $candidatos[] = $y;
                }
            }
        }

        // chaves do objeto podem ser anos
        foreach (array_keys($meta) as $k) {
            $y = $this->normalizarAno($k);
            if ($y) {
                $candidatos[] = $y;
            }
        }

        if (!count($candidatos)) {
            return null;
        }
        rsort($candidatos, SORT_STRING);
        return (string) $candidatos[0];
    }

    protected function normalizarAno($item)
    {
        if (is_array($item)) {
            foreach (['ano', 'year', 'y', 'nome', 'name', 'id'] as $k) {
                if (isset($item[$k]) && !is_array($item[$k])) {
                    $item = $item[$k];
                    break;
                }
            }
            if (is_array($item)) {
                return null;
            }
        }
        $s = trim((string) $item);
        if (preg_match('/^(20\d{2})$/', $s, $m)) {
            return $m[1];
        }
        return null;
    }

    /**
     * Extrai lista de versoes (strings) e retorna a "maior".
     */
    protected function extrairMelhorVersao($idx, $ano = null)
    {
        if (!is_array($idx)) {
            return null;
        }

        $versoes = [];

        foreach (['tabelas', 'versoes', 'versions', 'tables'] as $key) {
            if (isset($idx[$key]) && is_array($idx[$key])) {
                foreach ($idx[$key] as $item) {
                    $v = $this->normalizarVersao($item);
                    if ($v) {
                        $versoes[] = $v;
                    }
                }
            }
        }

        if (!count($versoes) && !$this->isAssoc($idx)) {
            foreach ($idx as $item) {
                $v = $this->normalizarVersao($item);
                if ($v) {
                    $versoes[] = $v;
                }
            }
        }

        if (!count($versoes) && $this->isAssoc($idx)) {
            foreach (array_keys($idx) as $k) {
                $v = $this->normalizarVersao($k);
                if ($v) {
                    $versoes[] = $v;
                }
            }
        }

        if (!count($versoes)) {
            return null;
        }

        usort($versoes, function ($a, $b) {
            return version_compare($b, $a);
        });

        return $versoes[0];
    }

    protected function normalizarVersao($item)
    {
        if (is_array($item)) {
            foreach (['versao', 'version', 'tabela', 'table', 'nome', 'name', 'id', 'codigo'] as $k) {
                if (isset($item[$k]) && !is_array($item[$k])) {
                    $item = $item[$k];
                    break;
                }
            }
            if (is_array($item)) {
                return null;
            }
        }
        $s = trim((string) $item);
        // ex: 26.1.G , 25.2.H
        if (preg_match('/^\d{2}\.\d\.[A-Za-z]$/', $s)) {
            return $s;
        }
        if (preg_match('/(\d{2}\.\d\.[A-Za-z])/', $s, $m)) {
            return $m[1];
        }
        return null;
    }

    /**
     * Testa URLs conhecidas ate achar uma versao que exista.
     */
    protected function probeVersaoConhecida($anoPreferido = null)
    {
        $anos = [];
        if ($anoPreferido) {
            $anos[] = (string) $anoPreferido;
        }
        $anos[] = date('Y');
        $anos[] = (string) (date('Y') - 1);

        $sufixos = ['L', 'K', 'J', 'I', 'H', 'G', 'F', 'E', 'D', 'C', 'B', 'A'];
        $semestres = ['1', '2'];

        foreach (array_unique($anos) as $ano) {
            $yy = substr((string) $ano, -2);
            foreach ($semestres as $sem) {
                foreach ($sufixos as $suf) {
                    $versao = $yy . '.' . $sem . '.' . $suf;
                    // index pequeno por tipo
                    $url = self::API_BASE . '/' . $ano . '/' . $versao . '/ncm/index.json';
                    $raw = $this->httpGetRaw($url, 10);
                    if ($raw !== null && $raw !== '' && $this->pareceJson($raw)) {
                        return ['ok' => true, 'ano' => (string) $ano, 'versao' => $versao];
                    }
                    // tenta arquivo de uma UF comum (SC/SP) gzip
                    foreach (['SP', 'SC', 'PR'] as $ufTest) {
                        $url2 = self::API_BASE . '/' . $ano . '/' . $versao . '/ncm/' . $ufTest . '.json.gz';
                        $raw2 = $this->httpGetRaw($url2, 12);
                        if ($raw2 !== null && strlen($raw2) > 100) {
                            return ['ok' => true, 'ano' => (string) $ano, 'versao' => $versao];
                        }
                    }
                }
            }
        }
        return null;
    }

    /**
     * @return array{ok:bool,mensagem?:string,total?:int,versao?:string,erro?:string}
     */
    public function importarUfAutomatico($uf, $versao = null, $ano = null)
    {
        $uf = strtoupper(trim((string) $uf));
        if (!in_array($uf, IBPT::estados(), true)) {
            return ['ok' => false, 'erro' => 'UF invalida: ' . $uf];
        }

        @set_time_limit(300);

        if (!$versao || !$ano) {
            $disc = $this->descobrirVersaoAtual();
            if (empty($disc['ok'])) {
                return ['ok' => false, 'erro' => $disc['erro'] ?? 'Catalogo indisponivel'];
            }
            $ano = $ano ?: $disc['ano'];
            $versao = $versao ?: $disc['versao'];
        }

        $ano = (string) $ano;
        $versao = (string) $versao;

        $url = self::API_BASE . '/' . $ano . '/' . $versao . '/ncm/' . $uf . '.json.gz';
        $raw = $this->httpGetRaw($url, 120);
        if ($raw === null || $raw === '') {
            return ['ok' => false, 'erro' => 'Falha ao baixar tabela IBPT para ' . $uf . ' (versao ' . $versao . '). Verifique acesso HTTPS do servidor.'];
        }

        if (substr($raw, 0, 2) === "\x1f\x8b") {
            $json = @gzdecode($raw);
            if ($json === false) {
                return ['ok' => false, 'erro' => 'Falha ao descompactar tabela gzip.'];
            }
        } else {
            if (!$this->pareceJson($raw)) {
                return ['ok' => false, 'erro' => 'Resposta invalida do servidor de tabelas (possivel bloqueio Cloudflare/firewall). Use CSV manual.'];
            }
            $json = $raw;
        }

        $data = json_decode($json, true);
        if (!is_array($data)) {
            return ['ok' => false, 'erro' => 'JSON da tabela IBPT invalido.'];
        }

        // Formato da API tabelas-ibpt:
        // { "tabela": "26.1.C", "dados": [ { codigo, descricao, aliquotaNacionalFederal, ... } ] }
        $itens = null;
        foreach (['dados', 'itens', 'items', 'data', 'registros', 'records'] as $chave) {
            if (isset($data[$chave]) && is_array($data[$chave])) {
                $itens = $data[$chave];
                break;
            }
        }
        if ($itens === null) {
            // lista pura de registros
            if (isset($data[0]) && is_array($data[0])) {
                $itens = $data;
            } else {
                $itens = [];
            }
        }

        // se ainda vazio, tenta achar o maior array de objetos com "codigo"
        if (!count($itens) && is_array($data)) {
            foreach ($data as $v) {
                if (is_array($v) && isset($v[0]) && is_array($v[0]) && (isset($v[0]['codigo']) || isset($v[0]['code']))) {
                    $itens = $v;
                    break;
                }
            }
        }

        if (!count($itens)) {
            $chaves = is_array($data) ? implode(',', array_slice(array_map('strval', array_keys($data)), 0, 12)) : 'n/a';
            return ['ok' => false, 'erro' => 'Tabela vazia ou formato desconhecido para ' . $uf . ' (chaves: ' . $chaves . ').'];
        }

        return $this->gravarItens($uf, $versao, $itens);
    }

    public function importarCsv($uf, $versao, $filePath, $ibptId = 0)
    {
        $uf = strtoupper(trim((string) $uf));
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return ['ok' => false, 'erro' => 'Nao foi possivel ler o arquivo CSV.'];
        }

        $itens = [];
        $row = 0;
        while (($line = fgetcsv($handle, 0, ';')) !== false) {
            if ($row++ == 0) {
                continue;
            }
            if (!isset($line[0]) || $line[0] === '') {
                continue;
            }
            $itens[] = [
                'codigo' => $line[0],
                'descricao' => $line[3] ?? '',
                'nacional_federal' => $line[4] ?? 0,
                'importado_federal' => $line[5] ?? 0,
                'estadual' => $line[6] ?? 0,
                'municipal' => $line[7] ?? 0,
            ];
        }
        fclose($handle);

        if ($ibptId > 0) {
            $ibpt = IBPT::find($ibptId);
            if ($ibpt) {
                $uf = $ibpt->uf;
            }
        }

        return $this->gravarItens($uf, (string) $versao, $itens, (int) $ibptId);
    }

    protected function gravarItens($uf, $versao, array $itens, $ibptId = 0)
    {
        try {
            return DB::transaction(function () use ($uf, $versao, $itens, $ibptId) {
                if ($ibptId > 0) {
                    $ibpt = IBPT::find($ibptId);
                    if (!$ibpt) {
                        return ['ok' => false, 'erro' => 'Registro IBPT nao encontrado.'];
                    }
                    $ibpt->versao = $versao;
                    $ibpt->save();
                    ItemIBTE::where('ibte_id', $ibpt->id)->delete();
                } else {
                    $ibpt = IBPT::where('uf', $uf)->first();
                    if ($ibpt) {
                        $ibpt->versao = $versao;
                        $ibpt->save();
                        ItemIBTE::where('ibte_id', $ibpt->id)->delete();
                    } else {
                        $ibpt = IBPT::create(['uf' => $uf, 'versao' => $versao]);
                    }
                }

                $batch = [];
                $total = 0;
                $now = date('Y-m-d H:i:s');

                foreach ($itens as $row) {
                    if (is_object($row)) {
                        $row = (array) $row;
                    }
                    if (!is_array($row)) {
                        continue;
                    }
                    $codigo = $this->pick($row, ['codigo', 'code', 'ncm', 'Codigo', 'código', 'CODIGO']);
                    if ($codigo === null || $codigo === '') {
                        continue;
                    }
                    $codigo = preg_replace('/\D/', '', (string) $codigo);
                    if ($codigo === '') {
                        continue;
                    }

                    $desc = (string) $this->pick($row, ['descricao', 'description', 'desc', 'Descricao', 'xProd'], '');
                    $nac = $this->toFloat($this->pick($row, [
                        'aliquotaNacionalFederal', 'nacional_federal', 'nacional', 'federal', 'nacionalFederal',
                        'aliqNac', 'aliqFedNacional', 'FederalNacional'
                    ], 0));
                    $imp = $this->toFloat($this->pick($row, [
                        'aliquotaImportadosFederal', 'importado_federal', 'importados', 'importado', 'importadoFederal',
                        'aliqImp', 'aliqFedImportados', 'FederalImportados'
                    ], 0));
                    $est = $this->toFloat($this->pick($row, [
                        'aliquotaEstadual', 'estadual', 'Estadual', 'aliqEst', 'aliqEstadual', 'Estado'
                    ], 0));
                    $mun = $this->toFloat($this->pick($row, [
                        'aliquotaMunicipal', 'municipal', 'Municipal', 'aliqMun', 'aliqMunicipal', 'Municipio'
                    ], 0));

                    $batch[] = [
                        'ibte_id' => $ibpt->id,
                        'codigo' => $codigo,
                        'descricao' => mb_substr($desc, 0, 255),
                        'nacional_federal' => $nac,
                        'importado_federal' => $imp,
                        'estadual' => $est,
                        'municipal' => $mun,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $total++;

                    if (count($batch) >= 500) {
                        ItemIBTE::insert($batch);
                        $batch = [];
                    }
                }

                if (count($batch)) {
                    ItemIBTE::insert($batch);
                }

                return [
                    'ok' => true,
                    'mensagem' => "IBPT {$uf} versao {$versao}: {$total} itens importados.",
                    'total' => $total,
                    'versao' => $versao,
                    'uf' => $uf,
                    'ibpt_id' => $ibpt->id,
                ];
            });
        } catch (\Throwable $e) {
            Log::error('IBPT import: ' . $e->getMessage());
            return ['ok' => false, 'erro' => 'Erro ao gravar: ' . $e->getMessage()];
        }
    }

    protected function pick(array $row, array $keys, $default = null)
    {
        foreach ($keys as $k) {
            if (array_key_exists($k, $row) && $row[$k] !== null && $row[$k] !== '' && !is_array($row[$k])) {
                return $row[$k];
            }
        }
        $lower = [];
        foreach ($row as $k => $v) {
            if (!is_array($v)) {
                $lower[strtolower((string) $k)] = $v;
            }
        }
        foreach ($keys as $k) {
            $lk = strtolower($k);
            if (array_key_exists($lk, $lower) && $lower[$lk] !== null && $lower[$lk] !== '') {
                return $lower[$lk];
            }
        }
        return $default;
    }

    protected function toFloat($v)
    {
        if (is_array($v)) {
            return 0.0;
        }
        if (is_numeric($v)) {
            return (float) $v;
        }
        $s = str_replace(['%', ' '], '', (string) $v);
        $s = str_replace(',', '.', $s);
        return (float) $s;
    }

    protected function isAssoc(array $arr)
    {
        if ($arr === []) {
            return false;
        }
        return array_keys($arr) !== range(0, count($arr) - 1);
    }

    protected function pareceJson($raw)
    {
        $t = ltrim((string) $raw);
        return $t !== '' && ($t[0] === '{' || $t[0] === '[');
    }

    protected function httpGetJson($url, $timeout = 30)
    {
        $raw = $this->httpGetRaw($url, $timeout);
        if ($raw === null || $raw === '' || !$this->pareceJson($raw)) {
            return null;
        }
        $data = json_decode($raw, true);
        return is_array($data) ? $data : null;
    }

    protected function httpGetRaw($url, $timeout = 60)
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; DTechSistema-IBPT/1.1; +https://dtechinformatica.com.br)',
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json, application/gzip, text/plain, */*',
                ],
            ]);
            $body = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code >= 200 && $code < 300 && $body !== false) {
                // Cloudflare challenge HTML
                if (is_string($body) && stripos($body, 'Just a moment') !== false) {
                    return null;
                }
                return $body;
            }
            return null;
        }

        $ctx = stream_context_create([
            'http' => [
                'timeout' => $timeout,
                'header' => "User-Agent: Mozilla/5.0 DTechSistema-IBPT/1.1\r\nAccept: application/json\r\n",
            ],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        return $body === false ? null : $body;
    }
}
