<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * API do App Garcom — usa a base do sistema (mesas, produto_deliveries, pedidos).
 * Autenticacao: sessao Laravel (cookie) apos /login/request
 * OU header X-Garcom-Token (login JSON deste controller).
 */
class GarcomApiController extends Controller
{
    private function userId(Request $request)
    {
        // sessao padrao do sistema
        $sess = session('user_logged');
        if (is_array($sess) && !empty($sess['id'])) {
            return (int) $sess['id'];
        }
        if (is_object($sess) && isset($sess->id)) {
            return (int) $sess->id;
        }
        // token do app
        $token = $request->header('X-Garcom-Token') ?: $request->input('token');
        if ($token) {
            try {
                $id = \Illuminate\Support\Facades\Cache::get('garcom_token_' . $token);
                if ($id) return (int) $id;
            } catch (\Throwable $e) {}
            try {
                $f = storage_path('app/garcom_tokens/' . $token);
                if (is_file($f)) {
                    $id = (int) trim(file_get_contents($f));
                    if ($id > 0) return $id;
                }
            } catch (\Throwable $e) {}
        }
        return 0;
    }

    private function requireAuth(Request $request)
    {
        $uid = $this->userId($request);
        if ($uid <= 0) {
            return response()->json(['ok' => false, 'erro' => 'Nao autenticado'], 401);
        }
        return $uid;
    }

    /** Login JSON — tabela usuario (login + senha) */
    public function login(Request $request)
    {
        try {
            $login = trim((string) $request->input('login', $request->input('usuario', '')));
            $senha = (string) $request->input('senha', $request->input('password', ''));
            if ($login === '' || $senha === '') {
                return response()->json(['ok' => false, 'erro' => 'Informe usuario e senha'], 422);
            }

            // Tabela correta deste sistema: usuario (singular)
            $user = null;
            $table = 'usuario';
            try {
                $user = \Illuminate\Support\Facades\DB::table($table)
                    ->where('login', $login)
                    ->first();
            } catch (\Throwable $e) {
                // fallback: usuarios (plural) em algumas instalacoes
                try {
                    $table = 'usuarios';
                    $user = \Illuminate\Support\Facades\DB::table($table)
                        ->where('login', $login)
                        ->first();
                } catch (\Throwable $e2) {
                    return response()->json([
                        'ok' => false,
                        'erro' => 'Tabela usuario nao acessivel: ' . $e->getMessage(),
                    ], 500);
                }
            }

            if (!$user) {
                return response()->json(['ok' => false, 'erro' => 'Usuario nao encontrado'], 401);
            }

            $hash = '';
            if (isset($user->senha) && $user->senha !== null && $user->senha !== '') {
                $hash = (string) $user->senha;
            } elseif (isset($user->password) && $user->password !== '') {
                $hash = (string) $user->password;
            }
            if ($hash === '') {
                return response()->json(['ok' => false, 'erro' => 'Usuario sem senha cadastrada'], 401);
            }

            $ok = false;
            if (preg_match('/^\$2[ayb]\$/', $hash) || strpos($hash, '$argon') === 0) {
                try { $ok = password_verify($senha, $hash); } catch (\Throwable $e) { $ok = false; }
                if (!$ok) {
                    try { $ok = \Illuminate\Support\Facades\Hash::check($senha, $hash); } catch (\Throwable $e) {}
                }
            } elseif (strlen($hash) === 32 && $hash[0] !== '$') {
                $ok = (strtolower($hash) === md5($senha));
            } elseif (strlen($hash) === 40 && $hash[0] !== '$') {
                $ok = (strtolower($hash) === sha1($senha));
            } else {
                $ok = hash_equals((string) $hash, (string) $senha);
                if (!$ok) {
                    try { $ok = \Illuminate\Support\Facades\Hash::check($senha, $hash); } catch (\Throwable $e) {}
                }
            }

            if (!$ok) {
                return response()->json(['ok' => false, 'erro' => 'Senha incorreta'], 401);
            }

            $nome = $user->nome ?? ($user->login ?? $login);
            $logged = [
                'id' => (int) $user->id,
                'nome' => $nome,
                'login' => $user->login ?? $login,
            ];
            try {
                session(['user_logged' => $logged]);
            } catch (\Throwable $e) {}

            $token = bin2hex(random_bytes(32));
            try {
                \Illuminate\Support\Facades\Cache::put('garcom_token_' . $token, (int) $user->id, 60 * 60 * 12);
            } catch (\Throwable $e) {
                try {
                    $dir = storage_path('app/garcom_tokens');
                    if (!is_dir($dir)) @mkdir($dir, 0755, true);
                    file_put_contents($dir . '/' . $token, (string) $user->id);
                } catch (\Throwable $e2) {}
            }

            return response()->json([
                'ok' => true,
                'token' => $token,
                'usuario' => [
                    'id' => (int) $user->id,
                    'nome' => $nome,
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'erro' => 'Erro no login: ' . $e->getMessage(),
            ], 500);
        }
    }

    /** Lista usuarios para o app escolher (sem senha). */
    public function usuarios(Request $request)
    {
        try {
            $table = null;
            foreach (['usuario', 'usuarios'] as $tb) {
                if (\Illuminate\Support\Facades\Schema::hasTable($tb)) {
                    $table = $tb;
                    break;
                }
            }
            if (!$table) {
                return response()->json(['ok' => true, 'usuarios' => []]);
            }
            $cols = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing($table));
            $q = DB::table($table);
            if (in_array('ativo', $cols, true)) {
                $q->where(function ($w) {
                    $w->where('ativo', 1)->orWhere('ativo', '1')->orWhereNull('ativo');
                });
            }
            $rows = $q->orderBy(in_array('nome', $cols, true) ? 'nome' : 'id')->limit(80)->get();
            $lista = [];
            foreach ($rows as $u) {
                $login = (string) ($u->login ?? '');
                if ($login === '') continue;
                $lista[] = [
                    'id' => (int) $u->id,
                    'nome' => (string) ($u->nome ?? $login),
                    'login' => $login,
                ];
            }
            return response()->json(['ok' => true, 'usuarios' => $lista]);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage()], 500);
        }
    }

    public function me(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        $u = DB::table('usuario')->where('id', $uid)->first();
        return response()->json([
            'ok' => true,
            'usuario' => [
                'id' => $uid,
                'nome' => $u->nome ?? '',
            ],
        ]);
    }

    /** Mesas da tabela mesas */
    public function mesas(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) {
            return $uid;
        }

        $rows = DB::table('mesas')->orderBy('nome')->get();
        $lista = [];
        foreach ($rows as $m) {
            $abertas = DB::table('pedidos')
                ->where('mesa_id', $m->id)
                ->where('desativado', 0)
                ->where('status', 0)
                ->orderBy('id')
                ->get(['id', 'comanda']);
            $qtd = $abertas->count();
            $primeira = $abertas->first();
            $lista[] = [
                'id' => $m->id,
                'nome' => $m->nome ?? ('Mesa ' . $m->id),
                'ocupada' => $qtd > 0,
                'qtd_comandas' => $qtd,
                'comanda_id' => $primeira->id ?? null,
                'comanda' => $primeira->comanda ?? null,
                'comandas' => $abertas->map(function ($p) {
                    return ['pedido_id' => (int) $p->id, 'comanda' => $p->comanda];
                })->values()->all(),
            ];
        }
        return response()->json(['ok' => true, 'mesas' => $lista]);
    }


    /** Categorias de delivery */
    public function categorias(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $lista = [];
        $tables = [
            'categoria_produto_deliveries',
            'categoria_produto_delivery',
            'categoria_deliveries',
            'categoria_delivery',
        ];
        foreach ($tables as $table) {
            try {
                if (!\Illuminate\Support\Facades\Schema::hasTable($table)) {
                    continue;
                }
                $cols = \Illuminate\Support\Facades\Schema::getColumnListing($table);
                $colsL = array_map('strtolower', $cols);
                $nomeCol = in_array('nome', $colsL, true) ? 'nome' : (in_array('name', $colsL, true) ? 'name' : null);
                $rows = DB::table($table)->orderBy($nomeCol ?: 'id')->get();
                foreach ($rows as $c) {
                    $nome = $nomeCol ? ($c->{$nomeCol} ?? ('Categoria ' . $c->id)) : ('Categoria ' . $c->id);
                    $lista[] = ['id' => (int) $c->id, 'nome' => $nome];
                }
                if (count($lista)) break;
            } catch (\Throwable $e) {
                continue;
            }
        }
        return response()->json(['ok' => true, 'categorias' => $lista]);
    }

    /** Produtos da tabela produto_deliveries (+ nome em produtos, se existir) */
    public function produtos(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $cat = $request->input('categoria_id');
        $q = trim((string) $request->input('q', ''));

        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('produto_deliveries')) {
                return response()->json(['ok' => false, 'erro' => 'Tabela produto_deliveries nao existe'], 500);
            }

            $pdCols = \Illuminate\Support\Facades\Schema::getColumnListing('produto_deliveries');
            $pdColsL = array_map('strtolower', $pdCols);

            $hasProdutos = \Illuminate\Support\Facades\Schema::hasTable('produtos');
            $pColsL = [];
            if ($hasProdutos) {
                $pColsL = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing('produtos'));
            }

            // monta select so com colunas existentes
            $select = ['pd.id as delivery_id'];

            if (in_array('produto_id', $pdColsL, true)) {
                $select[] = 'pd.produto_id';
            } else {
                $select[] = DB::raw('pd.id as produto_id');
            }

            if (in_array('categoria_id', $pdColsL, true)) {
                $select[] = 'pd.categoria_id';
            } elseif (in_array('categoria_produto_id', $pdColsL, true)) {
                $select[] = 'pd.categoria_produto_id as categoria_id';
            } else {
                $select[] = DB::raw('NULL as categoria_id');
            }

            // valor
            $valorExpr = null;
            if (in_array('valor', $pdColsL, true)) {
                $valorExpr = 'pd.valor';
            } elseif (in_array('valor_venda', $pdColsL, true)) {
                $valorExpr = 'pd.valor_venda';
            } elseif (in_array('preco', $pdColsL, true)) {
                $valorExpr = 'pd.preco';
            }
            if ($hasProdutos) {
                if (in_array('valor_venda', $pColsL, true)) {
                    $valorExpr = $valorExpr
                        ? "COALESCE($valorExpr, p.valor_venda, 0)"
                        : 'COALESCE(p.valor_venda, 0)';
                } elseif (in_array('valor', $pColsL, true)) {
                    $valorExpr = $valorExpr
                        ? "COALESCE($valorExpr, p.valor, 0)"
                        : 'COALESCE(p.valor, 0)';
                }
            }
            if (!$valorExpr) {
                $valorExpr = '0';
            }
            $select[] = DB::raw("$valorExpr as valor");

            // nome
            $nomeParts = [];
            if (in_array('nome', $pdColsL, true)) {
                $nomeParts[] = 'pd.nome';
            }
            if ($hasProdutos && in_array('nome', $pColsL, true)) {
                $nomeParts[] = 'p.nome';
            }
            if ($nomeParts) {
                $select[] = DB::raw('COALESCE(' . implode(', ', $nomeParts) . ', CONCAT("Item ", pd.id)) as nome');
            } else {
                $select[] = DB::raw('CONCAT("Item ", pd.id) as nome');
            }

            if ($hasProdutos && in_array('tela_id', $pColsL, true)) {
                $select[] = 'p.tela_id';
            } else {
                $select[] = DB::raw('NULL as tela_id');
            }

            if ($hasProdutos && in_array('referencia', $pColsL, true)) {
                $select[] = 'p.referencia';
            } else {
                $select[] = DB::raw('NULL as referencia');
            }
            if ($hasProdutos && in_array('codbarras', $pColsL, true)) {
                $select[] = 'p.codBarras';
            } elseif ($hasProdutos && in_array('cod_barras', $pColsL, true)) {
                $select[] = 'p.cod_barras as codBarras';
            } else {
                $select[] = DB::raw('NULL as codBarras');
            }


            $query = DB::table('produto_deliveries as pd');
            if ($hasProdutos && in_array('produto_id', $pdColsL, true)) {
                $query->leftJoin('produtos as p', 'p.id', '=', 'pd.produto_id');
            }

            $query->select($select);

            // status ativo, se existir
            if (in_array('status', $pdColsL, true)) {
                $query->where(function ($w) {
                    $w->where('pd.status', 1)
                      ->orWhere('pd.status', '1')
                      ->orWhere('pd.status', true);
                });
            }
            if (in_array('ativo', $pdColsL, true)) {
                $query->where('pd.ativo', 1);
            }

            // filtro categoria
            if ($cat !== null && $cat !== '') {
                if (in_array('categoria_id', $pdColsL, true)) {
                    $query->where('pd.categoria_id', (int) $cat);
                } elseif (in_array('categoria_produto_id', $pdColsL, true)) {
                    $query->where('pd.categoria_produto_id', (int) $cat);
                }
            }

            // busca texto: id, codigo, barras, nome
            if ($q !== '') {
                $query->where(function ($w) use ($q, $pdColsL, $pColsL, $hasProdutos) {
                    $w->where('pd.id', $q);
                    if (in_array('produto_id', $pdColsL, true)) {
                        $w->orWhere('pd.produto_id', $q);
                    }
                    if (in_array('nome', $pdColsL, true)) {
                        $w->orWhere('pd.nome', 'like', '%' . $q . '%');
                    }
                    if ($hasProdutos) {
                        if (in_array('nome', $pColsL, true)) {
                            $w->orWhere('p.nome', 'like', '%' . $q . '%');
                        }
                        if (in_array('referencia', $pColsL, true)) {
                            $w->orWhere('p.referencia', $q)->orWhere('p.referencia', 'like', $q . '%');
                        }
                        if (in_array('codbarras', $pColsL, true)) {
                            $w->orWhere('p.codBarras', $q);
                        }
                        // nomes de coluna variam
                        foreach (['cod_barras', 'codigo_barras', 'codbarra'] as $cb) {
                            if (in_array($cb, $pColsL, true)) {
                                $w->orWhere('p.' . $cb, $q);
                            }
                        }
                    }
                });
            }

            $rows = $query->orderBy('nome')->limit(300)->get();

            $lista = [];
            foreach ($rows as $r) {
                $produtoId = (int) ($r->produto_id ?? $r->delivery_id ?? 0);
                $lista[] = [
                    'id' => $produtoId,
                    'delivery_id' => (int) ($r->delivery_id ?? 0),
                    'produto_id' => $produtoId,
                    'categoria_id' => isset($r->categoria_id) && $r->categoria_id !== null ? (int) $r->categoria_id : null,
                    'nome' => $r->nome ?? ('Item ' . $produtoId),
                    'valor' => (float) ($r->valor ?? 0),
                    'tela_id' => $r->tela_id ?? null,
                    'referencia' => $r->referencia ?? null,
                    'codBarras' => $r->codBarras ?? ($r->cod_barras ?? null),
                ];
            }

            return response()->json(['ok' => true, 'produtos' => $lista, 'total' => count($lista)]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'erro' => 'Falha ao ler produto_deliveries: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function comandas(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $rows = DB::table('pedidos as pe')
            ->leftJoin('mesas as m', 'm.id', '=', 'pe.mesa_id')
            ->where('pe.desativado', 0)
            ->where('pe.status', 0)
            ->whereNotNull('pe.comanda')
            ->where('pe.comanda', '!=', '')
            ->orderBy('pe.id', 'desc')
            ->limit(100)
            ->get([
                'pe.id', 'pe.comanda', 'pe.mesa_id', 'pe.observacao', 'pe.created_at',
                'm.nome as mesa_nome',
            ]);

        $lista = [];
        foreach ($rows as $p) {
            $total = (float) DB::table('item_pedidos')
                ->where('pedido_id', $p->id)
                ->selectRaw('COALESCE(SUM(quantidade * valor),0) as t')
                ->value('t');
            $total += $this->somaExtrasPedido($p->id);
            $qtd = (int) DB::table('item_pedidos')->where('pedido_id', $p->id)->count();
            $lista[] = [
                'id' => $p->id,
                'comanda' => $p->comanda,
                'mesa_id' => $p->mesa_id,
                'mesa' => $p->mesa_nome,
                'qtd_itens' => $qtd,
                'total' => round($total, 2),
                'observacao' => $p->observacao ?? '',
                'created_at' => $p->created_at,
            ];
        }
        return response()->json(['ok' => true, 'comandas' => $lista]);
    }

    public function abrir(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $comanda = trim((string) $request->input('comanda', ''));
        $mesaId = $request->input('mesa_id');
        $obs = (string) $request->input('observacao', '');
        if ($comanda === '') {
            return response()->json(['ok' => false, 'erro' => 'Informe a comanda'], 422);
        }

        $existe = DB::table('pedidos')
            ->where('comanda', $comanda)
            ->where('desativado', 0)
            ->where('status', 0)
            ->first();
        if ($existe) {
            return response()->json([
                'ok' => true,
                'pedido_id' => $existe->id,
                'mensagem' => 'Comanda ja estava aberta',
                'comanda' => $this->detalheArray($existe->id),
            ]);
        }

        $row = [
            'comanda' => $comanda,
            'observacao' => $obs,
            'status' => 0,
            'nome' => '',
            'rua' => '',
            'numero' => '',
            'bairro_id' => null,
            'referencia' => '',
            'telefone' => '',
            'fechar_mesa' => 0,
            'desativado' => 0,
            'imprimir' => 0,
            'mesa_id' => ($mesaId && $mesaId !== 'null' && $mesaId !== '') ? (int) $mesaId : null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('pedidos', 'origem')) {
            $row['origem'] = 'comanda';
        }
        $id = DB::table('pedidos')->insertGetId($row);

        return response()->json([
            'ok' => true,
            'pedido_id' => $id,
            'mensagem' => 'Comanda aberta',
            'comanda' => $this->detalheArray($id),
        ]);
    }

    public function detalhe(Request $request, $id)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        $p = DB::table('pedidos')->where('id', $id)->where('desativado', 0)->first();
        if (!$p) return response()->json(['ok' => false, 'erro' => 'Comanda nao encontrada'], 404);
        return response()->json(['ok' => true, 'comanda' => $this->detalheArray($id)]);
    }

    private function detalheArray($pedidoId)
    {
        $p = DB::table('pedidos as pe')
            ->leftJoin('mesas as m', 'm.id', '=', 'pe.mesa_id')
            ->where('pe.id', $pedidoId)
            ->first(['pe.*', 'm.nome as mesa_nome']);
        try {
            $itens = DB::table('item_pedidos as i')
                ->leftJoin('produtos as pr', 'pr.id', '=', 'i.produto_id')
                ->where('i.pedido_id', $pedidoId)
                ->orderBy('i.id')
                ->get([
                    'i.id', 'i.produto_id', 'i.quantidade', 'i.valor', 'i.observacao', 'i.status',
                    'i.lote_token', 'i.created_at', 'pr.nome as produto_nome', 'pr.tela_id'
                ]);
        } catch (\Throwable $e) {
            $itens = DB::table('item_pedidos as i')
                ->leftJoin('produtos as pr', 'pr.id', '=', 'i.produto_id')
                ->where('i.pedido_id', $pedidoId)
                ->orderBy('i.id')
                ->get([
                    'i.id', 'i.produto_id', 'i.quantidade', 'i.valor', 'i.observacao', 'i.status',
                    'i.lote_token', 'pr.nome as produto_nome'
                ]);
        }
        $list = [];
        $total = 0;
        foreach ($itens as $it) {
            $extras = $this->textoExtrasItem($it->id);
            $extraUnit = (float) ($extras['valor'] ?? 0);
            $sub = ((float) $it->quantidade) * ((float) $it->valor + $extraUnit);
            $total += $sub;
            $list[] = [
                'id' => $it->id,
                'produto_id' => $it->produto_id,
                'nome' => $it->produto_nome ?: 'Item',
                'quantidade' => (float) $it->quantidade,
                'valor' => (float) $it->valor,
                'subtotal' => round($sub, 2),
                'observacao' => $it->observacao ?? '',
                'adicionais' => $extras['adicionais'] ?? '',
                'retirar' => $extras['retirar'] ?? '',
                'enviado' => !empty($it->lote_token),
                'created_at' => isset($it->created_at) ? $it->created_at : null,
                'enviado_cozinha_at' => isset($it->enviado_cozinha_at) ? $it->enviado_cozinha_at : null,
                'tela_id' => $it->tela_id ?? null,
            ];
        }
        return [
            'id' => $p->id,
            'comanda' => $p->comanda,
            'mesa_id' => $p->mesa_id,
            'mesa' => $p->mesa_nome,
            'observacao' => $p->observacao ?? '',
            'itens' => $list,
            'total' => round($total, 2),
        ];
    }

    /**
     * Lanca varios itens de uma vez (carrinho do app).
     * Body: { pedido_id, itens: [ {produto_id, quantidade, valor, observacao} ] }
     */
    public function lancarItens(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $pedidoId = (int) $request->input('pedido_id');
        $itens = $request->input('itens', []);
        if ($pedidoId <= 0 || !is_array($itens) || count($itens) === 0) {
            return response()->json(['ok' => false, 'erro' => 'Pedido e itens obrigatorios'], 422);
        }

        $pedido = DB::table('pedidos')->where('id', $pedidoId)->where('desativado', 0)->where('status', 0)->first();
        if (!$pedido) {
            return response()->json(['ok' => false, 'erro' => 'Comanda nao esta aberta'], 404);
        }

        $agora = Carbon::now();
        $inseridos = 0;
        foreach ($itens as $it) {
            $produtoId = (int) ($it['produto_id'] ?? $it['id'] ?? 0);
            if ($produtoId <= 0) continue;
            $qtd = (float) str_replace(',', '.', (string) ($it['quantidade'] ?? 1));
            if ($qtd <= 0) $qtd = 1;
            $valor = (float) str_replace(',', '.', (string) ($it['valor'] ?? 0));
            $obs = (string) ($it['observacao'] ?? '');

            // se valor zerado, tenta produto_deliveries / produtos
            if ($valor <= 0) {
                $pd = DB::table('produto_deliveries')->where('produto_id', $produtoId)->first();
                if ($pd && isset($pd->valor)) $valor = (float) $pd->valor;
                if ($valor <= 0) {
                    $pr = DB::table('produtos')->where('id', $produtoId)->first();
                    if ($pr) $valor = (float) ($pr->valor_venda ?? $pr->valor ?? 0);
                }
            }

            $itemId = DB::table('item_pedidos')->insertGetId([
                'pedido_id' => $pedidoId,
                'produto_id' => $produtoId,
                'quantidade' => $qtd,
                'status' => 0,
                'tamanho_pizza_id' => null,
                'observacao' => $obs,
                'valor' => $valor,
                'impresso' => 0,
                'usuario_id' => $uid,
                'lote_token' => null,
                'created_at' => $agora,
                'updated_at' => $agora,
            ]);
            $this->salvarComplementosItem($itemId, $it);
            $inseridos++;
        }

        return response()->json([
            'ok' => true,
            'inseridos' => $inseridos,
            'comanda' => $this->detalheArray($pedidoId),
        ]);
    }

    public function removerItem(Request $request, $id)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $item = DB::table('item_pedidos')->where('id', $id)->first();
        if (!$item) return response()->json(['ok' => false, 'erro' => 'Item nao encontrado'], 404);

        $pedidoId = (int) $item->pedido_id;
        $enviado = !empty($item->lote_token);

        // minutos permitidos para cancelar (app envia; padrao 5)
        $minutos = (int) $request->input('minutos_cancelamento', $request->input('minutos', 5));
        if ($minutos < 0) $minutos = 0;
        if ($minutos > 240) $minutos = 240;

        // referencia de tempo: envio para producao se houver, senao criacao do item
        $ref = null;
        try {
            if (!empty($item->enviado_cozinha_at)) {
                $ref = Carbon::parse($item->enviado_cozinha_at);
            } elseif (!empty($item->created_at)) {
                $ref = Carbon::parse($item->created_at);
            }
        } catch (\Throwable $e) {
            $ref = null;
        }

        $dentroPrazo = true;
        $minutosDecorridos = 0;
        if ($ref) {
            $minutosDecorridos = (int) $ref->diffInMinutes(Carbon::now());
            $dentroPrazo = ($minutosDecorridos <= $minutos);
        }

        // Se ja foi para producao e passou o prazo: bloqueia
        if ($enviado && !$dentroPrazo) {
            return response()->json([
                'ok' => false,
                'erro' => 'Prazo de cancelamento expirado (' . $minutosDecorridos . ' min). Limite: ' . $minutos . ' min.',
            ], 422);
        }

        $modoTela = $this->modoControleTela();
        $jobId = null;
        $imprimiuCancel = false;
        $sinalizouTela = false;
        if ($enviado && $dentroPrazo) {
            if ($modoTela) {
                try {
                    $this->gravarAvisoCancelamento($item);
                    $sinalizouTela = true;
                } catch (\Throwable $e) {}
            } else {
                try {
                    $grupos = $this->agruparItensPorTela($pedidoId, [(int) $id]);
                    foreach ($grupos as $g) {
                        $esc = $this->escposCancelamento($pedidoId, [(int) $id], $g['nome']);
                        if ($esc !== '') {
                            $jobId = $this->enfileirarImpressao($pedidoId, [(int) $id], $esc, 'CANCEL-' . $g['nome']);
                            $imprimiuCancel = true;
                        }
                    }
                    if (!$imprimiuCancel) {
                        $esc = $this->escposCancelamento($pedidoId, [(int) $id], 'PRODUCAO');
                        if ($esc !== '') {
                            $jobId = $this->enfileirarImpressao($pedidoId, [(int) $id], $esc, 'CANCEL-PRODUCAO');
                            $imprimiuCancel = true;
                        }
                    }
                } catch (\Throwable $e) {}
            }
        }

        DB::table('item_pedidos')->where('id', $id)->delete();

        $mensagem = 'Item removido da comanda.';
        if ($enviado && $modoTela) {
            $mensagem = $sinalizouTela
                ? 'Item cancelado. O controle de pedidos mostra CANCELADO com o nome do item.'
                : 'Item cancelado, mas o aviso nao entrou no controle de pedidos.';
        } elseif ($enviado) {
            $mensagem = $imprimiuCancel
                ? 'Item cancelado e impressao de cancelamento enviada a producao.'
                : 'Item cancelado (impressao de cancelamento nao enfileirada).';
        }

        return response()->json([
            'ok' => true,
            'cancelou_producao' => $enviado,
            'modo' => $modoTela ? 'tela' : 'impressao',
            'aviso_tela' => $sinalizouTela,
            'impressao_cancelamento' => $imprimiuCancel,
            'job_id' => $jobId,
            'comanda' => $this->detalheArray($pedidoId),
            'mensagem' => $mensagem,
        ]);
    }

    /**
     * ESC/POS de cancelamento de item (producao).
     */
    protected function escposCancelamento($pedidoId, array $itemIds = [], $ambienteForcado = null)
    {
        $pedido = DB::table('pedidos')->where('id', $pedidoId)->first();
        if (!$pedido) return '';

        $q = DB::table('item_pedidos as i')
            ->leftJoin('produtos as p', 'p.id', '=', 'i.produto_id')
            ->where('i.pedido_id', $pedidoId);
        if (count($itemIds)) {
            $q->whereIn('i.id', $itemIds);
        }
        $itens = $q->get(['i.id', 'i.quantidade', 'i.observacao', 'p.nome as produto_nome', 'p.tela_id']);
        if ($itens->count() === 0) return '';

        $mesa = '';
        if (!empty($pedido->mesa_id)) {
            try {
                $mesa = DB::table('mesas')->where('id', $pedido->mesa_id)->value('nome') ?: '';
            } catch (\Throwable $e) {}
        }

        $ambiente = 'PRODUCAO';
        if ($ambienteForcado) {
            $ambiente = strtoupper(preg_replace('/^CANCEL-/', '', (string) $ambienteForcado));
        } else {
            foreach ($itens as $it) {
                if (!empty($it->tela_id)) {
                    $n = $this->nomeTelaProducao((int) $it->tela_id);
                    if ($n) { $ambiente = strtoupper($n); break; }
                }
            }
        }

        $ESC = "\x1B";
        $GS = "\x1D";
        $out = $ESC . '@';
        $out .= $ESC . 'a' . chr(1);
        $out .= $ESC . '!' . chr(0x18);
        $out .= $this->escposTxt('*** CANCELAMENTO ***') . "\n";
        $out .= $ESC . '!' . chr(0);
        $out .= $this->escposTxt($ambiente) . "\n";
        $out .= $this->escposTxt('COMANDA ' . ($pedido->comanda ?? $pedidoId)) . "\n";
        if ($mesa) $out .= $this->escposTxt('MESA: ' . $mesa) . "\n";
        $out .= $this->escposTxt(date('d/m/Y H:i')) . "\n";
        $out .= str_repeat('-', 32) . "\n";
        $out .= $ESC . 'a' . chr(0);
        foreach ($itens as $it) {
            $qtd = number_format((float) $it->quantidade, 0, ',', '.');
            if ((float)$it->quantidade != (int)$it->quantidade) {
                $qtd = number_format((float) $it->quantidade, 2, ',', '.');
            }
            $nome = strtoupper((string) ($it->produto_nome ?: 'ITEM'));
            $out .= $this->escposTxt('CANCELAR: ' . $qtd . 'x ' . $nome) . "\n";
            $out .= $this->escposLinhasExtras($it->id);
            if (!empty($it->observacao)) {
                $out .= $this->escposTxt('  * ' . $it->observacao) . "\n";
            }
        }
        $out .= str_repeat('-', 32) . "\n";
        $out .= $ESC . 'a' . chr(1);
        $out .= $this->escposTxt('NAO PRODUZIR ESTE ITEM') . "\n\n\n";
        $out .= $GS . 'V' . chr(0);
        return $out;
    }


    /**
     * Envia itens novos (sem lote_token) para producao.
     * Se modo_controle_pedido = impressao, retorna URL raw para o app imprimir via QZ (ou o front do sistema).
     */
    public function enviarProducao(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $pedidoId = (int) $request->input('pedido_id');
        $pedido = DB::table('pedidos')->where('id', $pedidoId)->where('desativado', 0)->first();
        if (!$pedido) return response()->json(['ok' => false, 'erro' => 'Pedido nao encontrado'], 404);

        $pendentes = DB::table('item_pedidos')
            ->where('pedido_id', $pedidoId)
            ->where(function ($q) {
                $q->whereNull('lote_token')->orWhere('lote_token', '');
            })
            ->get();

        if ($pendentes->count() === 0) {
            return response()->json(['ok' => false, 'erro' => 'Nao ha itens novos para enviar'], 422);
        }

        $cfg = null;
        try {
            $cfg = DB::table('delivery_configs')->first();
        } catch (\Throwable $e) {
            try { $cfg = DB::table('delivery_config')->first(); } catch (\Throwable $e2) {}
        }

        $minutos = 2;
        if ($cfg && isset($cfg->minutos_agrupa_comanda) && (int) $cfg->minutos_agrupa_comanda > 0) {
            $minutos = (int) $cfg->minutos_agrupa_comanda;
        }

        $ultimo = DB::table('item_pedidos')
            ->where('pedido_id', $pedidoId)
            ->whereNotNull('lote_token')
            ->where('lote_token', '!=', '')
            ->orderBy('enviado_cozinha_at', 'desc')
            ->first();

        $ehReforco = false;
        if ($ultimo && !empty($ultimo->enviado_cozinha_at)) {
            $diff = Carbon::parse($ultimo->enviado_cozinha_at)->diffInMinutes(Carbon::now());
            if ($diff < $minutos) {
                $token = $ultimo->lote_token;
                $ehReforco = true;
            } else {
                $token = 'L' . $pedidoId . '_' . time() . '_' . substr(md5(uniqid('', true)), 0, 6);
                $ehReforco = true;
            }
        } else {
            $token = 'L' . $pedidoId . '_' . time() . '_' . substr(md5(uniqid('', true)), 0, 6);
            $ehReforco = false;
        }

        $agora = Carbon::now();
        $ids = [];
        foreach ($pendentes as $item) {
            $upd = [
                'lote_token' => $token,
                'updated_at' => $agora,
            ];
            // colunas opcionais
            try {
                $upd['enviado_cozinha_at'] = $agora;
                $upd['eh_reforco'] = $ehReforco ? 1 : 0;
            } catch (\Throwable $e) {}
            DB::table('item_pedidos')->where('id', $item->id)->update($upd);
            $ids[] = $item->id;
        }

        DB::table('pedidos')->where('id', $pedidoId)->update([
            'imprimir' => 1,
            'updated_at' => $agora,
        ]);

        $modo = 'tela';
        if ($cfg && isset($cfg->modo_controle_pedido) && $cfg->modo_controle_pedido === 'impressao') {
            $modo = 'impressao';
        }

        $resp = [
            'ok' => true,
            'modo' => $modo,
            'mensagem' => $modo === 'impressao'
                ? 'Pedido enviado. Impressao via QZ Tray.'
                : 'Pedido enviado para a tela de producao.',
            'item_ids' => $ids,
            'comanda' => $this->detalheArray($pedidoId),
        ];

        if ($modo === 'impressao') {
            $idsStr = implode(',', $ids);
            $resp['print_url'] = url('/pedidos/imprimirItens?ids=' . $idsStr . '&raw=1');
            $resp['print_pedido_url'] = url('/qz/print/pedido/' . $pedidoId);
            $resp['print_auto_url'] = url('/garcom/api/print-auto?pedido_id=' . $pedidoId . '&ids=' . $idsStr);
            try {
                // Uma impressao por ambiente (Cozinha, Bar, ...) — itens separados
                $grupos = $this->agruparItensPorTela($pedidoId, $ids);
                $jobIds = [];
                $ambientes = [];
                $allNet = true;
                $firstB64 = '';
                foreach ($grupos as $g) {
                    if (empty($g['ids'])) {
                        continue;
                    }
                    $esc = $this->escposComanda($pedidoId, $g['ids'], $g['nome']);
                    if ($esc === '') {
                        continue;
                    }
                    if ($firstB64 === '') {
                        $firstB64 = base64_encode($esc);
                    }
                    $jid = $this->enfileirarImpressao($pedidoId, $g['ids'], $esc, $g['nome']);
                    $jobIds[] = $jid;
                    $ambientes[] = $g['nome'];
                    $net = $this->tryNetworkPrint($esc);
                    if ($net) {
                        try {
                            $jf = $this->printQueueDir() . '/' . $jid . '.json';
                            if (is_file($jf)) {
                                $jj = json_decode(file_get_contents($jf), true) ?: [];
                                $jj['status'] = 'impresso';
                                $jj['printed_at'] = date('c');
                                $jj['via'] = 'network';
                                $jj['ambiente'] = $g['nome'];
                                file_put_contents($jf, json_encode($jj));
                            }
                        } catch (\Throwable $e) {}
                    } else {
                        $allNet = false;
                    }
                }
                $resp['escpos_base64'] = $firstB64;
                $resp['print_job_id'] = $jobIds[0] ?? null;
                $resp['print_job_ids'] = $jobIds;
                $resp['print_ambientes'] = $ambientes;
                $resp['agente_url'] = url('/garcom/api/agente-impressao');
                $resp['print_network'] = $allNet && count($jobIds) > 0;
                if ($resp['print_network']) {
                    $resp['mensagem'] = 'Pedido enviado. Impressoes: ' . implode(', ', $ambientes);
                } else {
                    $resp['mensagem'] = 'Pedido na fila (' . count($jobIds) . ' impressao(oes): ' . implode(', ', $ambientes) . '). Sai no PDV com QZ.';
                }
            } catch (\Throwable $e) {
                $resp['escpos_base64'] = '';
            }

            try {
                $cx = DB::table('config_caixas')->where('usuario_id', $uid)->first();
                if (!$cx) {
                    $cx = DB::table('config_caixas')->orderBy('id', 'desc')->first();
                }
                $resp['impressora'] = $cx->impressora_nome ?? '';
                $resp['papel'] = (int) ($cx->impressora_modelo ?? 80);
            } catch (\Throwable $e) {
                $resp['impressora'] = '';
                $resp['papel'] = 80;
            }
        }

        return response()->json($resp);
    }

    /**
     * Pagina minima que tenta imprimir via QZ Tray (mesma ideia do enviarProducao web).
     * Abra em um dispositivo/navegador com QZ instalado e certificado do sistema.
     */

    /** Gera ESC/POS da comanda (producao) — sem cabecalho de empresa */

    /** Nome da tela de producao (Cozinha, Bar, ...) */
    protected function nomeTelaProducao($telaId)
    {
        if (!$telaId) {
            return null;
        }
        try {
            foreach (['tela_pedidos', 'telas_pedido', 'telas'] as $tb) {
                if (\Illuminate\Support\Facades\Schema::hasTable($tb)) {
                    $n = DB::table($tb)->where('id', $telaId)->value('nome');
                    if ($n) {
                        return (string) $n;
                    }
                }
            }
        } catch (\Throwable $e) {}
        return null;
    }

    /**
     * Resolve tela_id do produto (produtos ou via produto_deliveries).
     */
    protected function resolverTelaIdProduto($produtoId)
    {
        $produtoId = (int) $produtoId;
        if ($produtoId <= 0) {
            return 0;
        }
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('produtos')
                && \Illuminate\Support\Facades\Schema::hasColumn('produtos', 'tela_id')) {
                $tid = DB::table('produtos')->where('id', $produtoId)->value('tela_id');
                if ($tid) {
                    return (int) $tid;
                }
            }
        } catch (\Throwable $e) {}
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('produto_deliveries')) {
                $pd = DB::table('produto_deliveries')->where('produto_id', $produtoId)->first();
                if (!$pd) {
                    $pd = DB::table('produto_deliveries')->where('id', $produtoId)->first();
                }
                if ($pd && !empty($pd->produto_id)
                    && \Illuminate\Support\Facades\Schema::hasTable('produtos')
                    && \Illuminate\Support\Facades\Schema::hasColumn('produtos', 'tela_id')) {
                    $tid = DB::table('produtos')->where('id', $pd->produto_id)->value('tela_id');
                    if ($tid) {
                        return (int) $tid;
                    }
                }
            }
        } catch (\Throwable $e) {}
        return 0;
    }

    /**
     * Agrupa itens por AMBIENTE (nome da tela: BAR, COZINHA...).
     * Sempre 1 comanda por ambiente — todos os itens daquele local juntos.
     * Nunca separa por item.
     */
    protected function agruparItensPorTela($pedidoId, array $itemIds)
    {
        $q = DB::table('item_pedidos as i')
            ->leftJoin('produtos as p', 'p.id', '=', 'i.produto_id')
            ->where('i.pedido_id', $pedidoId);
        if (count($itemIds)) {
            $q->whereIn('i.id', $itemIds);
        }
        $rows = $q->get(['i.id', 'i.produto_id', 'p.tela_id']);

        $grupos = [];
        foreach ($rows as $r) {
            $tid = (int) ($r->tela_id ?? 0);
            if ($tid <= 0) {
                $tid = $this->resolverTelaIdProduto($r->produto_id ?? 0);
            }
            $nome = 'PRODUCAO';
            if ($tid > 0) {
                $n = $this->nomeTelaProducao($tid);
                $nome = $n ? strtoupper(trim($n)) : ('TELA ' . $tid);
            }
            $key = preg_replace('/\s+/', ' ', $nome);
            if (!isset($grupos[$key])) {
                $grupos[$key] = [
                    'tela_id' => $tid,
                    'nome' => $key,
                    'ids' => [],
                ];
            } elseif ($grupos[$key]['tela_id'] <= 0 && $tid > 0) {
                $grupos[$key]['tela_id'] = $tid;
            }
            $grupos[$key]['ids'][] = (int) $r->id;
        }

        $lista = array_values($grupos);
        usort($lista, function ($a, $b) {
            if ($a['nome'] === 'PRODUCAO') {
                return 1;
            }
            if ($b['nome'] === 'PRODUCAO') {
                return -1;
            }
            return strcmp($a['nome'], $b['nome']);
        });
        return $lista;
    }

    protected function escposComanda($pedidoId, array $itemIds = [], $ambienteForcado = null)
    {
        $pedido = DB::table('pedidos')->where('id', $pedidoId)->first();
        if (!$pedido) return '';

        $q = DB::table('item_pedidos as i')
            ->leftJoin('produtos as p', 'p.id', '=', 'i.produto_id')
            ->where('i.pedido_id', $pedidoId);
        if (count($itemIds)) {
            $q->whereIn('i.id', $itemIds);
        }
        $itens = $q->get(['i.id', 'i.quantidade', 'i.valor', 'i.observacao', 'p.nome as produto_nome', 'p.tela_id']);

        $mesa = '';
        if (!empty($pedido->mesa_id)) {
            $mesa = DB::table('mesas')->where('id', $pedido->mesa_id)->value('nome') ?: '';
        }

        // Ambiente de producao (cozinha, bar, etc.)
        $ambiente = 'PRODUCAO';
        if ($ambienteForcado !== null && $ambienteForcado !== '') {
            $ambiente = strtoupper((string) $ambienteForcado);
        } else {
            try {
                $telaId = null;
                foreach ($itens as $it) {
                    if (!empty($it->tela_id)) {
                        $telaId = $it->tela_id;
                        break;
                    }
                }
                if ($telaId) {
                    $nomeTela = $this->nomeTelaProducao((int) $telaId);
                    if ($nomeTela) {
                        $ambiente = strtoupper($nomeTela);
                    }
                }
            } catch (\Throwable $e) {}
        }

        $ESC = "\x1B";
        $GS = "\x1D";
        $out = $ESC . '@'; // init
        $out .= $ESC . 'a' . chr(1); // center
        $out .= $ESC . '!' . chr(0x18); // double height/width partial
        $out .= $this->escposTxt($ambiente) . "\n";
        $out .= $ESC . '!' . chr(0);
        $out .= $this->escposTxt('COMANDA ' . ($pedido->comanda ?? $pedidoId)) . "\n";
        if ($mesa) {
            $out .= $this->escposTxt('MESA: ' . $mesa) . "\n";
        }
        $out .= $this->escposTxt(date('d/m/Y H:i')) . "\n";
        $out .= str_repeat('-', 32) . "\n";
        $out .= $ESC . 'a' . chr(0); // left

        foreach ($itens as $it) {
            $qtd = number_format((float) $it->quantidade, 0, ',', '.');
            if ((float)$it->quantidade != (int)$it->quantidade) {
                $qtd = number_format((float) $it->quantidade, 2, ',', '.');
            }
            $nome = strtoupper((string) ($it->produto_nome ?: 'ITEM'));
            $linha = $qtd . 'x ' . $nome;
            $out .= $this->escposTxt($linha) . "\n";
            $out .= $this->escposLinhasExtras($it->id);
            if (!empty($it->observacao)) {
                $out .= $this->escposTxt('  * ' . $it->observacao) . "\n";
            }
        }
        $out .= str_repeat('-', 32) . "\n";
        $out .= $ESC . 'a' . chr(1);
        $out .= $this->escposTxt('ITENS: ' . count($itens)) . "\n\n\n";
        $out .= $GS . 'V' . chr(0); // cut

        return $out;
    }

    protected function escposTxt($s)
    {
        $s = (string) $s;
        // tenta converter para CP850 (impressoras termicas comuns)
        if (function_exists('iconv')) {
            $c = @iconv('UTF-8', 'CP850//TRANSLIT//IGNORE', $s);
            if ($c !== false) return $c;
        }
        return preg_replace('/[^\x20-\x7E]/', '?', $s);
    }


    /** Fila de impressao em storage (sem tabela SQL) */
    protected function printQueueDir()
    {
        $dir = storage_path('app/garcom_print_queue');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return $dir;
    }


    /**
     * Impressao direta TCP/IP (porta 9100) — sem QZ.
     * .env: IMPRESSORA_IP=192.168.x.x  (opcional IMPRESSORA_PORTA=9100)
     */
    protected function tryNetworkPrint($escpos)
    {
        $ip = env('IMPRESSORA_IP', '');
        if (!$ip) {
            try {
                $cx = DB::table('config_caixas')->orderBy('id', 'desc')->first();
                if ($cx) {
                    foreach (['impressora_ip', 'ip_impressora', 'printer_ip'] as $col) {
                        if (isset($cx->$col) && $cx->$col) {
                            $ip = $cx->$col;
                            break;
                        }
                    }
                }
            } catch (\Throwable $e) {}
        }
        $ip = trim((string) $ip);
        if ($ip === '') return false;
        $porta = (int) env('IMPRESSORA_PORTA', 9100);
        if ($porta <= 0) $porta = 9100;
        try {
            $fp = @fsockopen($ip, $porta, $errno, $errstr, 3);
            if (!$fp) return false;
            fwrite($fp, $escpos);
            fclose($fp);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    function enfileirarImpressao($pedidoId, array $itemIds, $escpos, $ambiente = '')
    {
        $ambiente = strtoupper(trim((string) $ambiente));
        $dir = $this->printQueueDir();
        $itemIds = array_values(array_unique(array_map('intval', $itemIds)));
        $impressoraPedido = $this->impressoraConfigPedido();

        // Cancelamento nunca mescla com a comanda de producao
        $ehCancel = (strpos($ambiente, 'CANCEL') === 0);

        // Mescla job pendente do mesmo pedido + mesmo ambiente (1 comanda por ambiente)
        if (!$ehCancel) {
        try {
            foreach (glob($dir . '/job_*.json') ?: [] as $f) {
                $jj = json_decode(file_get_contents($f), true);
                if (!is_array($jj)) {
                    continue;
                }
                if (($jj['status'] ?? '') !== 'pendente') {
                    continue;
                }
                if ((int) ($jj['pedido_id'] ?? 0) !== (int) $pedidoId) {
                    continue;
                }
                $ambJob = strtoupper(trim((string) ($jj['ambiente'] ?? '')));
                if ($ambiente === '' || $ambJob === '' || $ambJob !== $ambiente) {
                    continue;
                }
                $ids = array_values(array_unique(array_merge(
                    array_map('intval', $jj['item_ids'] ?? []),
                    $itemIds
                )));
                // regenera cupom com TODOS os itens do ambiente
                $escMerged = $this->escposComanda($pedidoId, $ids, $ambiente !== '' ? $ambiente : null);
                if ($escMerged === '') {
                    $escMerged = $escpos;
                }
                $jj['item_ids'] = $ids;
                $jj['escpos_base64'] = base64_encode($escMerged);
                $jj['ambiente'] = $ambiente;
                if ($impressoraPedido !== '' && empty($jj['impressora'])) {
                    $jj['impressora'] = $impressoraPedido;
                }
                $jj['updated_at'] = date('c');
                file_put_contents($f, json_encode($jj, JSON_UNESCAPED_UNICODE));
                return $jj['id'];
            }
        } catch (\Throwable $e) {}
        }

        $id = 'job_' . $pedidoId . '_' . time() . '_' . substr(md5(uniqid('', true)), 0, 6);
        $job = [
            'id' => $id,
            'pedido_id' => (int) $pedidoId,
            'item_ids' => $itemIds,
            'ambiente' => $ambiente,
            'impressora' => $impressoraPedido,
            'escpos_base64' => base64_encode($escpos),
            'status' => 'pendente',
            'created_at' => date('c'),
        ];
        file_put_contents($dir . '/' . $id . '.json', json_encode($job, JSON_UNESCAPED_UNICODE));
        return $id;
    }



    public function printAuto(Request $request)
    {
        $pedidoId = (int) $request->input('pedido_id');
        $idsRaw = preg_replace('/[^0-9,]/', '', (string) $request->input('ids', ''));
        $itemIds = array_filter(array_map('intval', explode(',', $idsRaw)));

        $grupos = $this->agruparItensPorTela($pedidoId, $itemIds);
        if (count($grupos) === 0) {
            return response('Pedido nao encontrado', 404)->header('Content-Type', 'text/plain; charset=utf-8');
        }
        $jobIds = [];
        $b64 = '';
        $escpos = '';
        foreach ($grupos as $g) {
            $esc = $this->escposComanda($pedidoId, $g['ids'], $g['nome']);
            if ($esc === '') {
                continue;
            }
            if ($escpos === '') {
                $escpos = $esc;
                $b64 = base64_encode($esc);
            }
            $jobIds[] = $this->enfileirarImpressao($pedidoId, $g['ids'], $esc, $g['nome']);
        }
        $jobId = $jobIds[0] ?? ('job_' . $pedidoId);

        $impressora = '';
        try {
            $cx = DB::table('config_caixas')->orderBy('id', 'desc')->first();
            if ($cx) {
                $impressora = $cx->impressora_nome ?? '';
            }
        } catch (\Throwable $e) {}

        if (count($itemIds)) {
            try {
                DB::table('item_pedidos')->whereIn('id', $itemIds)->update([
                    'impresso' => 1,
                    'updated_at' => \Carbon\Carbon::now(),
                ]);
            } catch (\Throwable $e) {}
        }

        $html = '<!DOCTYPE html><html><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>Impressao comanda #' . $pedidoId . '</title>'
            . '<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>'
            . '</head><body style="font-family:system-ui,sans-serif;padding:24px;background:#0B1F3A;color:#fff;">'
            . '<h2>Comanda #' . (int)$pedidoId . '</h2>'
            . '<p id="msg">Aguardando QZ Tray...</p>'
            . '<p style="opacity:.8;font-size:.9rem">Job: ' . htmlspecialchars($jobId) . '<br>'
            . 'Se o QZ nao estiver neste PC, deixe aberto o <a style="color:#93C5FD" href="' . url('/garcom/api/agente-impressao') . '">Agente de Impressao</a> no caixa.</p>'
            . '<script>'
            . 'var impressora=' . json_encode($impressora) . ';'
            . 'var b64=' . json_encode($b64) . ';'
            . 'function setMsg(t){document.getElementById("msg").innerText=t;}'
            . 'function printWhenReady(tries){'
            . '  tries=tries||0;'
            . '  if(typeof qz==="undefined"){'
            . '    if(tries>40){setMsg("QZ Tray nao encontrado. Abra o Agente de Impressao no PC do caixa com QZ instalado.");return;}'
            . '    setTimeout(function(){printWhenReady(tries+1);},250);return;'
            . '  }'
            . '  setMsg("Conectando ao QZ Tray...");'
            . '  qz.websocket.connect().then(function(){'
            . '    var cfg=impressora?qz.configs.create(impressora):qz.configs.create();'
            . '    return qz.print(cfg,[{type:"raw",format:"command",flavor:"base64",data:b64}]);'
            . '  }).then(function(){setMsg("Impressao enviada com sucesso.");})'
            . '  .catch(function(e){setMsg("Falha QZ: "+(e&&e.message?e.message:e)+". Use o Agente no caixa.");});'
            . '}'
            . 'printWhenReady(0);'
            . '</script></body></html>';

        return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function printComandaData(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $pedidoId = (int) $request->input('pedido_id');
        $idsRaw = preg_replace('/[^0-9,]/', '', (string) $request->input('ids', ''));
        $itemIds = array_filter(array_map('intval', explode(',', $idsRaw)));
        $escpos = $this->escposComanda($pedidoId, $itemIds);
        if ($escpos === '') {
            return response()->json(['ok' => false, 'erro' => 'Pedido nao encontrado'], 404);
        }
        $jobId = $this->enfileirarImpressao($pedidoId, $itemIds, $escpos);
        return response()->json([
            'ok' => true,
            'pedido_id' => $pedidoId,
            'print_job_id' => $jobId,
            'escpos_base64' => base64_encode($escpos),
            'print_auto_url' => url('/garcom/api/print-auto?pedido_id=' . $pedidoId . '&ids=' . implode(',', $itemIds)),
            'agente_url' => url('/garcom/api/agente-impressao'),
        ]);
    }

    /** Lista jobs pendentes da fila (agente do caixa) */
    public function printQueue(Request $request)
    {
        $dir = $this->printQueueDir();
        $jobs = [];
        foreach (glob($dir . '/job_*.json') as $file) {
            $j = json_decode(@file_get_contents($file), true);
            if (!$j || ($j['status'] ?? '') !== 'pendente') continue;
            $jobs[] = [
                'id' => $j['id'],
                'pedido_id' => $j['pedido_id'] ?? 0,
                'escpos_base64' => $j['escpos_base64'] ?? '',
                'impressora' => $j['impressora'] ?? '',
                'created_at' => $j['created_at'] ?? '',
            ];
        }
        usort($jobs, function ($a, $b) {
            return strcmp($a['created_at'], $b['created_at']);
        });
        $impressora = '';
        try {
            $cx = DB::table('config_caixas')->orderBy('id', 'desc')->first();
            if ($cx) $impressora = $cx->impressora_nome ?? '';
        } catch (\Throwable $e) {}
        return response()->json([
            'ok' => true,
            'jobs' => $jobs,
            'impressora' => $impressora,
        ]);
    }

    public function printQueueDone(Request $request)
    {
        $id = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string) $request->input('id', ''));
        if ($id === '') {
            return response()->json(['ok' => false, 'erro' => 'id obrigatorio'], 422);
        }
        $file = $this->printQueueDir() . '/' . $id . '.json';
        if (!is_file($file)) {
            return response()->json(['ok' => false, 'erro' => 'Job nao encontrado'], 404);
        }
        $j = json_decode(file_get_contents($file), true) ?: [];
        $j['status'] = 'impresso';
        $j['printed_at'] = date('c');
        file_put_contents($file, json_encode($j, JSON_UNESCAPED_UNICODE));
        return response()->json(['ok' => true]);
    }

    /**
     * Pagina do AGENTE DE IMPRESSAO — deixe aberta no PC do caixa com QZ Tray.
     * Imprime automaticamente os pedidos enviados pelo app do garcom.
     */
    public function agenteImpressao(Request $request)
    {
        $pollUrl = json_encode(url('/garcom/api/print-queue'));
        $doneUrl = json_encode(url('/garcom/api/print-queue-done'));
        $certUrl = json_encode(url('/qz/digital-certificate.txt'));
        $signUrl = json_encode(url('/frenteCaixa/qz/sign'));

        $html = '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>Agente Impressao Garcom — DTech</title>'
            . '<script src="https://cdn.jsdelivr.net/npm/qz-tray@2.2.4/qz-tray.js"></script>'
            . '<style>'
            . 'body{font-family:system-ui,sans-serif;background:#0B1F3A;color:#fff;margin:0;padding:24px}'
            . '.card{background:#fff;color:#0F172A;border-radius:16px;padding:20px;max-width:560px;margin:0 auto}'
            . 'h1{margin:0 0 8px;font-size:1.2rem}'
            . '.status{font-weight:700;margin:12px 0;padding:12px;border-radius:10px}'
            . '.ok{background:#D1FAE5;color:#065F46}.err{background:#FEE2E2;color:#991B1B}.wait{background:#FEF3C7;color:#92400E}'
            . '.log{font-size:.78rem;max-height:240px;overflow:auto;background:#0F172A;color:#E2E8F0;border-radius:10px;padding:10px;margin-top:12px}'
            . '.log div{border-bottom:1px solid #1E293B;padding:4px 0}'
            . 'button{border:0;border-radius:12px;padding:12px;font-weight:800;background:#1D4ED8;color:#fff;width:100%;margin-top:8px}'
            . 'p.hint{color:#64748B;font-size:.85rem;font-weight:600;margin:0}'
            . '</style></head><body><div class="card">'
            . '<h1>Agente de Impressao (mesmo QZ do PDV)</h1>'
            . '<p class="hint">Usa o certificado e a assinatura do sistema (iguais ao PDV). Preferencia: deixe o PDV aberto — ele tambem imprime a fila automaticamente.</p>'
            . '<div id="st" class="status wait">Iniciando seguranca QZ...</div>'
            . '<button type="button" id="btn">Reconectar</button>'
            . '<div class="log" id="log"></div></div><script>'
            . 'var pollUrl=' . $pollUrl . ',doneUrl=' . $doneUrl . ',certUrl=' . $certUrl . ',signUrl=' . $signUrl . ';'
            . 'var connected=false,busy=false,impressora="",securityReady=false;'
            . 'function log(m){var e=document.getElementById("log"),d=document.createElement("div");d.textContent=new Date().toLocaleTimeString()+" — "+m;e.insertBefore(d,e.firstChild);}'
            . 'function setSt(m,c){var e=document.getElementById("st");e.textContent=m;e.className="status "+(c||"wait");}'
            . 'function setupSecurity(){'
            . 'if(typeof qz==="undefined")return Promise.reject(new Error("qz-tray.js nao carregou"));'
            . 'if(securityReady)return Promise.resolve();'
            . 'qz.security.setCertificatePromise(function(resolve,reject){'
            . 'fetch(certUrl+"?v="+Date.now(),{credentials:"same-origin",cache:"no-store"})'
            . '.then(function(r){if(!r.ok)throw new Error("Cert HTTP "+r.status);return r.text();})'
            . '.then(function(pem){pem=(pem||"").trim();if(pem.indexOf("BEGIN CERTIFICATE")<0)throw new Error("Certificado invalido");resolve(pem);})'
            . '.catch(reject);});'
            . 'try{qz.security.setSignatureAlgorithm("SHA512");}catch(e){}'
            . 'qz.security.setSignaturePromise(function(toSign){return function(resolve,reject){'
            . 'fetch(signUrl,{method:"POST",credentials:"same-origin",'
            . 'headers:{"Content-Type":"application/x-www-form-urlencoded;charset=UTF-8","X-Requested-With":"XMLHttpRequest","Accept":"text/plain"},'
            . 'body:"request="+encodeURIComponent(toSign)'
            . '}).then(function(r){return r.text().then(function(tx){if(!r.ok)throw new Error("Sign HTTP "+r.status);return tx;});})'
            . '.then(function(sig){sig=(sig||"").trim();if(!sig||sig.charAt(0)==="<"||sig.indexOf("{")===0)throw new Error("Assinatura invalida");resolve(sig);})'
            . '.catch(reject);};});'
            . 'securityReady=true;return Promise.resolve();}'
            . 'function connect(){return setupSecurity().then(function(){'
            . 'if(qz.websocket.isActive()){connected=true;setSt("QZ conectado (certificado do sistema). Aguardando...","ok");return;}'
            . 'setSt("Conectando QZ Tray...","wait");'
            . 'return qz.websocket.connect({retries:5,delay:1}).then(function(){'
            . 'connected=true;setSt("QZ conectado (mesmo certificado do PDV). Aguardando pedidos...","ok");log("Conectado");'
            . '}).catch(function(e){connected=false;securityReady=false;setSt("Falha: "+(e&&e.message?e.message:e),"err");});});}'
            . 'function printJob(job){var nome=job.impressora||impressora;var cfg=nome?qz.configs.create(nome):qz.configs.create();'
            . 'return qz.print(cfg,[{type:"raw",format:"command",flavor:"base64",data:job.escpos_base64}]);}'
            . 'function tick(){if(busy||!connected)return;busy=true;'
            . 'fetch(pollUrl,{cache:"no-store",credentials:"same-origin"}).then(function(r){return r.json();}).then(function(j){'
            . 'if(j.impressora)impressora=j.impressora;var jobs=j.jobs||[];if(!jobs.length){busy=false;return;}'
            . 'var job=jobs[0];setSt("Imprimindo #"+job.pedido_id+"...","wait");log("Print "+job.id);'
            . 'return printJob(job).then(function(){log("OK #"+job.pedido_id);setSt("Ultima OK #"+job.pedido_id+". Aguardando...","ok");'
            . 'return fetch(doneUrl,{method:"POST",credentials:"same-origin",headers:{"Content-Type":"application/x-www-form-urlencoded"},body:"id="+encodeURIComponent(job.id)});'
            . '}).catch(function(e){log("Erro: "+e);setSt("Erro: "+(e&&e.message?e.message:e),"err");});'
            . '}).catch(function(e){log("Poll: "+e);}).finally(function(){busy=false;});}'
            . 'document.getElementById("btn").onclick=function(){securityReady=false;connect();};'
            . 'function boot(){var n=0;function w(){if(typeof qz!=="undefined"){connect();setInterval(tick,2000);return;}n++;if(n>50){setSt("qz-tray.js nao carregou","err");return;}setTimeout(w,200);}w();}'
            . 'boot();</script></body></html>';

        return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    }


    /**
     * Adicionais e itens a retirar do produto (produto_deliveries + lista_complemento).
     * $id = produto_id usado pelo app.
     */
    public function complementosProduto(Request $request, $id)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $id = (int) $id;
        $adicionais = [];
        $remover = [];
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('complemento_deliveries')) {
                return response()->json(['ok' => true, 'adicionais' => [], 'remover' => [], 'tem' => false]);
            }
            $deliveryIds = [$id];
            if (\Illuminate\Support\Facades\Schema::hasTable('produto_deliveries')) {
                $pdCols = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing('produto_deliveries'));
                if (in_array('produto_id', $pdCols, true)) {
                    $rowsPd = DB::table('produto_deliveries')->where('produto_id', $id)->orWhere('id', $id)->get(['id']);
                } else {
                    $rowsPd = DB::table('produto_deliveries')->where('id', $id)->get(['id']);
                }
                foreach ($rowsPd as $r) {
                    $deliveryIds[] = (int) $r->id;
                }
            }
            $deliveryIds = array_values(array_unique(array_filter($deliveryIds)));

            $listaTable = null;
            foreach (['lista_complemento_deliveries', 'lista_complemento_delivery'] as $tb) {
                if (\Illuminate\Support\Facades\Schema::hasTable($tb)) {
                    $listaTable = $tb;
                    break;
                }
            }
            if (!$listaTable || !count($deliveryIds)) {
                return response()->json(['ok' => true, 'adicionais' => [], 'remover' => [], 'tem' => false]);
            }

            $lCols = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing($listaTable));
            $cCols = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing('complemento_deliveries'));
            $select = ['c.id', 'c.nome'];
            if (in_array('valor', $cCols, true)) $select[] = 'c.valor';
            if (in_array('tipo', $lCols, true)) $select[] = 'l.tipo as tipo_lista';
            if (in_array('tipo', $cCols, true)) $select[] = 'c.tipo as tipo_comp';
            if (in_array('quantidade_minima', $lCols, true)) $select[] = 'l.quantidade_minima';
            if (in_array('quantidade_maxima', $lCols, true)) $select[] = 'l.quantidade_maxima';

            $rows = DB::table($listaTable . ' as l')
                ->join('complemento_deliveries as c', 'c.id', '=', 'l.complemento_id')
                ->whereIn('l.produto_id', $deliveryIds)
                ->select($select)
                ->orderBy('c.nome')
                ->get();

            $seen = [];
            foreach ($rows as $r) {
                $cid = (int) $r->id;
                if (isset($seen[$cid])) continue;
                $seen[$cid] = true;
                $tipo = 'adicional';
                $tipoLista = isset($r->tipo_lista) ? (string) $r->tipo_lista : '';
                $tipoComp = isset($r->tipo_comp) ? (string) $r->tipo_comp : '';
                if ($tipoLista === 'remover' || $tipoComp === 'remover') $tipo = 'remover';
                $nome = (string) ($r->nome ?? '');
                $parts = explode('>', $nome);
                if (count($parts) > 1) $nome = trim($parts[1]);
                $max = isset($r->quantidade_maxima) ? (int) $r->quantidade_maxima : ($tipo === 'remover' ? 1 : 10);
                if ($max < 1) $max = 1;
                $item = [
                    'id' => $cid,
                    'nome' => $nome,
                    'valor' => $tipo === 'remover' ? 0 : (float) ($r->valor ?? 0),
                    'tipo' => $tipo,
                    'min' => isset($r->quantidade_minima) ? (int) $r->quantidade_minima : 0,
                    'max' => $max,
                ];
                if ($tipo === 'remover') $remover[] = $item;
                else $adicionais[] = $item;
            }
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage()], 500);
        }

        return response()->json([
            'ok' => true,
            'adicionais' => $adicionais,
            'remover' => $remover,
            'tem' => (count($adicionais) + count($remover)) > 0,
        ]);
    }

    /**
     * Quadro igual ao controle de pedidos, filtrado pela tela cadastrada.
     */
    public function producao(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $tela = trim((string) $request->input('tela', ''));
        $telaId = is_numeric($tela) ? (int) $tela : 0;

        $modo = 'tela';
        $separar = false;
        $alertaAmarelo = 10;
        $alertaVermelho = 20;
        $qtdPrior = 5;
        try {
            $cfg = null;
            foreach (['delivery_configs', 'delivery_config'] as $tb) {
                if (\Illuminate\Support\Facades\Schema::hasTable($tb)) {
                    $cfg = DB::table($tb)->first();
                    if ($cfg) break;
                }
            }
            if ($cfg) {
                if (($cfg->modo_controle_pedido ?? 'tela') === 'impressao') $modo = 'impressao';
                $sep = $cfg->separar_cozinha_delivery ?? 0;
                $separar = ($sep == 1 || $sep === true || $sep === '1');
                if (isset($cfg->qtd_pedidos_prioritarios)) {
                    $qtdPrior = max(0, (int) $cfg->qtd_pedidos_prioritarios);
                }
            }
        } catch (\Throwable $e) {}

        if ($telaId > 0) {
            try {
                foreach (['tela_pedidos', 'telas_pedido', 'telas'] as $tb) {
                    if (!\Illuminate\Support\Facades\Schema::hasTable($tb)) continue;
                    $row = DB::table($tb)->where('id', $telaId)->first();
                    if ($row) {
                        if (isset($row->alerta_amarelo)) $alertaAmarelo = (int) $row->alerta_amarelo;
                        if (isset($row->alerta_vermelho)) $alertaVermelho = (int) $row->alerta_vermelho;
                        break;
                    }
                }
            } catch (\Throwable $e) {}
        }

        if ($modo === 'impressao') {
            return response()->json(['ok' => true, 'modo' => 'impressao', 'pedidos' => []]);
        }

        $pedidos = [];
        try {
            $q = DB::table('item_pedidos as i')
                ->join('pedidos as pe', 'pe.id', '=', 'i.pedido_id')
                ->leftJoin('produtos as p', 'p.id', '=', 'i.produto_id')
                ->leftJoin('mesas as m', 'm.id', '=', 'pe.mesa_id')
                ->where(function ($w) {
                    $w->where('i.status', 0)->orWhere('i.status', false)->orWhereNull('i.status');
                })
                ->whereNotNull('i.lote_token')
                ->where('i.lote_token', '!=', '')
                ->where('pe.desativado', 0)
                ->where(function ($w) {
                    $w->where('pe.imprimir', 1)->orWhere('pe.imprimir', true);
                });
            $cols = [
                'i.id', 'i.pedido_id', 'i.quantidade', 'i.observacao', 'i.lote_token',
                'i.produto_id', 'i.created_at',
                'p.nome as produto_nome', 'p.tela_id',
                'pe.comanda', 'm.nome as mesa_nome',
            ];
            try {
                if (\Illuminate\Support\Facades\Schema::hasColumn('item_pedidos', 'enviado_cozinha_at')) {
                    $cols[] = 'i.enviado_cozinha_at';
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('item_pedidos', 'eh_reforco')) {
                    $cols[] = 'i.eh_reforco';
                }
            } catch (\Throwable $e) {}
            $itens = $q->orderBy('i.id')->get($cols);

            $lotes = [];
            foreach ($itens as $i) {
                $tid = (int) ($i->tela_id ?? 0);
                if ($tid <= 0) $tid = $this->resolverTelaIdProduto($i->produto_id ?? 0);
                if ($telaId > 0 && $tid !== $telaId) continue;

                $token = $i->lote_token ?: ('item_' . $i->id);
                $tsRaw = !empty($i->enviado_cozinha_at) ? $i->enviado_cozinha_at : ($i->created_at ?? null);
                $ts = $tsRaw ? strtotime((string) $tsRaw) : time();
                if (!isset($lotes[$token])) {
                    $lotes[$token] = [
                        'tipo' => 'comanda',
                        'lote_token' => $token,
                        'pedido_id' => (int) $i->pedido_id,
                        'comanda' => $i->comanda ?? '',
                        'mesa' => $i->mesa_nome ?? '',
                        'data' => $tsRaw ? date('d/m H:i', $ts) : '',
                        'enviado_ts' => $ts,
                        'eh_reforco' => !empty($i->eh_reforco) ? 1 : 0,
                        'itens' => [],
                    ];
                }
                if (!empty($i->eh_reforco)) $lotes[$token]['eh_reforco'] = 1;
                $extras = $this->textoExtrasItem($i->id);
                $adic = trim((string) ($extras['adicionais'] ?? ''));
                if (!empty($extras['retirar'])) {
                    $adic = trim($adic . ' · sem ' . $extras['retirar']);
                }
                $lotes[$token]['itens'][] = [
                    'id' => (int) $i->id,
                    'nome' => $i->produto_nome ?: 'Item',
                    'quantidade' => (float) $i->quantidade,
                    'adicionais' => $adic,
                    'observacao' => $i->observacao ?? '',
                    'eh_reforco' => !empty($i->eh_reforco) ? 1 : 0,
                ];
            }
            foreach ($lotes as $lote) {
                $dif = (int) ((time() - ($lote['enviado_ts'] ?? time())) / 60);
                $cor = 'white';
                if ($dif > $alertaAmarelo) $cor = 'yellow';
                if ($dif > $alertaVermelho) $cor = 'red';
                $lote['cor'] = $cor;
                $pedidos[] = $lote;
            }
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => 'Falha ao ler comandas: ' . $e->getMessage()], 500);
        }

        if (!$separar) {
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('item_pedido_deliveries')
                    && \Illuminate\Support\Facades\Schema::hasTable('pedido_deliveries')) {
                    $dels = DB::table('item_pedido_deliveries as i')
                        ->join('pedido_deliveries as pe', 'pe.id', '=', 'i.pedido_id')
                        ->leftJoin('produto_deliveries as pd', 'pd.id', '=', 'i.produto_id')
                        ->leftJoin('produtos as p', 'p.id', '=', 'pd.produto_id')
                        ->where(function ($w) {
                            $w->where('i.status', 0)->orWhere('i.status', false);
                        })
                        ->whereIn('pe.estado', ['ap', 'fz'])
                        ->get([
                            'i.id', 'i.pedido_id', 'i.quantidade', 'i.observacao', 'i.created_at',
                            'p.nome as produto_nome', 'p.tela_id', 'pd.nome as pd_nome',
                        ]);
                    $grupos = [];
                    foreach ($dels as $i) {
                        $tid = (int) ($i->tela_id ?? 0);
                        if ($telaId > 0 && $tid !== $telaId) continue;
                        $pid = (int) $i->pedido_id;
                        if (!isset($grupos[$pid])) {
                            $ts = !empty($i->created_at) ? strtotime((string) $i->created_at) : time();
                            $grupos[$pid] = [
                                'tipo' => 'delivery',
                                'lote_token' => '',
                                'pedido_id' => $pid,
                                'comanda' => '',
                                'mesa' => '',
                                'cliente' => '',
                                'data' => $i->created_at ? date('d/m H:i', $ts) : '',
                                'enviado_ts' => $ts,
                                'itens' => [],
                            ];
                            try {
                                if (\Illuminate\Support\Facades\Schema::hasColumn('pedido_deliveries', 'cliente_id')
                                    && \Illuminate\Support\Facades\Schema::hasTable('cliente_deliveries')) {
                                    $cid = DB::table('pedido_deliveries')->where('id', $pid)->value('cliente_id');
                                    if ($cid) {
                                        $grupos[$pid]['cliente'] = (string) (DB::table('cliente_deliveries')->where('id', $cid)->value('nome') ?: '');
                                    }
                                }
                            } catch (\Throwable $e) {}
                        }
                        $nome = $i->produto_nome ?: ($i->pd_nome ?: 'Produto');
                        $grupos[$pid]['itens'][] = [
                            'id' => (int) $i->id,
                            'nome' => $nome,
                            'quantidade' => (float) $i->quantidade,
                            'adicionais' => '',
                            'observacao' => $i->observacao ?? '',
                            'eh_reforco' => 0,
                        ];
                    }
                    foreach ($grupos as $g) {
                        if (!count($g['itens'])) continue;
                        $dif = (int) ((time() - ($g['enviado_ts'] ?? time())) / 60);
                        $cor = 'white';
                        if ($dif > $alertaAmarelo) $cor = 'yellow';
                        if ($dif > $alertaVermelho) $cor = 'red';
                        $g['cor'] = $cor;
                        $pedidos[] = $g;
                    }
                }
            } catch (\Throwable $e) {}
        }

        usort($pedidos, function ($a, $b) {
            return ($a['enviado_ts'] ?? 0) <=> ($b['enviado_ts'] ?? 0);
        });
        $idx = 0;
        foreach ($pedidos as $k => $item) {
            $pedidos[$k]['prioritario'] = ($idx < $qtdPrior) ? 1 : 0;
            unset($pedidos[$k]['enviado_ts']);
            $idx++;
        }

        $avisos = self::listarCancelamentosTela((int) $request->input('tela', 0));
        if (count($avisos)) {
            $pedidos = array_merge($avisos, $pedidos);
        }
        $desfazerQtd = 0;
        try {
            $pedidos = self::aplicarEstadoProducao($pedidos);
            $est = self::estadoProducaoLer();
            $desfazerQtd = count($est['entregues'] ?? []);
        } catch (\Throwable $e) {}

        return response()->json([
            'ok' => true,
            'modo' => 'tela',
            'pedidos' => array_values($pedidos),
            'desfazer_qtd' => $desfazerQtd,
        ]);
    }

    public static function estadoProducaoArquivo()
    {
        $dir = storage_path('app');
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        return $dir . '/cozinha_estado_app.json';
    }

    public static function estadoProducaoLer()
    {
        $f = self::estadoProducaoArquivo();
        $vazio = ['lotes' => [], 'entregues' => []];
        if (!is_file($f)) return $vazio;
        $j = json_decode(@file_get_contents($f), true);
        if (!is_array($j)) return $vazio;
        if (!isset($j['lotes']) || !is_array($j['lotes'])) $j['lotes'] = [];
        if (!isset($j['entregues']) || !is_array($j['entregues'])) $j['entregues'] = [];
        $ok = ['aguardando', 'iniciado', 'pausado', 'pronto'];
        foreach ($j['lotes'] as $k => $info) {
            if (!is_array($info)) {
                $j['lotes'][$k] = ['estado' => 'aguardando', 'partes' => []];
                continue;
            }
            $estado = (string) ($info['estado'] ?? 'aguardando');
            if (!in_array($estado, $ok, true)) $estado = 'aguardando';
            $partes = [];
            if (!empty($info['partes']) && is_array($info['partes'])) {
                foreach ($info['partes'] as $parte) {
                    if (!is_array($parte)) continue;
                    $ids = [];
                    foreach ((array) ($parte['item_ids'] ?? []) as $id) {
                        $id = (int) $id;
                        if ($id > 0) $ids[$id] = $id;
                    }
                    if (!count($ids)) continue;
                    $pe = (string) ($parte['estado'] ?? 'aguardando');
                    if (!in_array($pe, $ok, true)) $pe = 'aguardando';
                    $partes[] = [
                        'id' => (string) ($parte['id'] ?? substr(md5(implode(',', $ids)), 0, 8)),
                        'item_ids' => array_values($ids),
                        'estado' => $pe,
                    ];
                }
            } elseif (!empty($info['parcial']) && is_array($info['itens'] ?? null)) {
                $ids = [];
                foreach ($info['itens'] as $id => $st) {
                    if ($st) {
                        $id = (int) $id;
                        if ($id > 0) $ids[$id] = $id;
                    }
                }
                if (count($ids)) {
                    $partes[] = ['id' => 'legado', 'item_ids' => array_values($ids), 'estado' => 'iniciado'];
                }
            }
            $j['lotes'][$k] = ['estado' => $estado, 'partes' => $partes];
        }
        return $j;
    }

    public static function estadoProducaoSalvar(array $j)
    {
        $j['lotes'] = $j['lotes'] ?? [];
        $j['entregues'] = array_values($j['entregues'] ?? []);
        if (count($j['entregues']) > 5) {
            $j['entregues'] = array_slice($j['entregues'], -5);
        }
        file_put_contents(self::estadoProducaoArquivo(), json_encode($j, JSON_UNESCAPED_UNICODE));
    }

    public static function chaveEstadoPedido(array $p)
    {
        if (($p['tipo'] ?? '') === 'delivery') {
            return 'D' . (int) ($p['pedido_id'] ?? 0);
        }
        $lote = trim((string) ($p['lote_token'] ?? ''));
        if ($lote !== '') return $lote;
        return 'P' . (int) ($p['pedido_id'] ?? 0);
    }

    public static function chaveEstadoRequest(Request $request)
    {
        $tipo = (string) $request->input('tipo', 'comanda');
        $lote = trim((string) $request->input('lote_token', ''));
        $pedidoId = (int) $request->input('pedido_id', 0);
        if ($tipo === 'delivery') return 'D' . $pedidoId;
        if ($lote !== '') return $lote;
        return 'P' . $pedidoId;
    }

    public static function idsAbertosDoPedido($tipo, $lote, $pedidoId)
    {
        try {
            if ($tipo === 'delivery' && (int) $pedidoId > 0 && \Illuminate\Support\Facades\Schema::hasTable('item_pedido_deliveries')) {
                return array_values(array_map('intval', DB::table('item_pedido_deliveries')
                    ->where('pedido_id', (int) $pedidoId)
                    ->where(function ($w) {
                        $w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
                    })->pluck('id')->all()));
            }
            $lote = trim((string) $lote);
            if ($lote !== '' && \Illuminate\Support\Facades\Schema::hasTable('item_pedidos')) {
                return array_values(array_map('intval', DB::table('item_pedidos')
                    ->where('lote_token', $lote)
                    ->where(function ($w) {
                        $w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
                    })->pluck('id')->all()));
            }
        } catch (\Throwable $e) {}
        return [];
    }

    protected static function idsDoCartao(array $est, $key, $parteId, array $allOpen)
    {
        $partes = $est['lotes'][$key]['partes'] ?? [];
        $open = [];
        foreach ($allOpen as $id) $open[(int) $id] = true;
        $parteId = (string) $parteId;
        if ($parteId !== '') {
            foreach ($partes as $parte) {
                if ((string) ($parte['id'] ?? '') !== $parteId) continue;
                $ids = [];
                foreach ((array) ($parte['item_ids'] ?? []) as $id) {
                    $id = (int) $id;
                    if (isset($open[$id])) $ids[] = $id;
                }
                return $ids;
            }
            return [];
        }
        if (!count($partes)) return array_values(array_map('intval', $allOpen));
        $used = [];
        foreach ($partes as $parte) {
            foreach ((array) ($parte['item_ids'] ?? []) as $id) $used[(int) $id] = true;
        }
        $resto = [];
        foreach ($allOpen as $id) {
            $id = (int) $id;
            if (!isset($used[$id])) $resto[] = $id;
        }
        return $resto;
    }

    protected static function estadoDoCartao(array $est, $key, $parteId)
    {
        $parteId = (string) $parteId;
        if ($parteId !== '') {
            foreach (($est['lotes'][$key]['partes'] ?? []) as $parte) {
                if ((string) ($parte['id'] ?? '') === $parteId) return (string) ($parte['estado'] ?? 'aguardando');
            }
            return 'aguardando';
        }
        return (string) ($est['lotes'][$key]['estado'] ?? 'aguardando');
    }

    protected static function removerIdsDasPartes(array &$est, $key, array $ids)
    {
        $kill = [];
        foreach ($ids as $id) $kill[(int) $id] = true;
        $novas = [];
        foreach (($est['lotes'][$key]['partes'] ?? []) as $parte) {
            $keep = [];
            foreach ((array) ($parte['item_ids'] ?? []) as $id) {
                $id = (int) $id;
                if ($id > 0 && !isset($kill[$id])) $keep[] = $id;
            }
            if (count($keep)) {
                $parte['item_ids'] = $keep;
                $novas[] = $parte;
            }
        }
        $est['lotes'][$key]['partes'] = $novas;
    }

    protected static function adicionarParte(array &$est, $key, array $ids, $estado)
    {
        $limpos = [];
        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id > 0) $limpos[$id] = $id;
        }
        if (!count($limpos)) return;
        if (!isset($est['lotes'][$key]) || !is_array($est['lotes'][$key])) {
            $est['lotes'][$key] = ['estado' => 'aguardando', 'partes' => []];
        }
        $est['lotes'][$key]['partes'][] = [
            'id' => substr(md5(uniqid((string) mt_rand(), true)), 0, 8),
            'item_ids' => array_values($limpos),
            'estado' => $estado,
        ];
    }

    protected static function setParteEstado(array &$est, $key, $parteId, $estado)
    {
        foreach ($est['lotes'][$key]['partes'] as $i => $parte) {
            if ((string) ($parte['id'] ?? '') === (string) $parteId) {
                $est['lotes'][$key]['partes'][$i]['estado'] = $estado;
                return true;
            }
        }
        return false;
    }

    protected static function limparPartes(array &$est, $key, array $allOpen)
    {
        if (!isset($est['lotes'][$key])) return;
        $open = [];
        foreach ($allOpen as $id) $open[(int) $id] = true;
        $novas = [];
        foreach (($est['lotes'][$key]['partes'] ?? []) as $parte) {
            $ids = [];
            foreach ((array) ($parte['item_ids'] ?? []) as $id) {
                $id = (int) $id;
                if (isset($open[$id])) $ids[] = $id;
            }
            if (count($ids)) {
                $parte['item_ids'] = $ids;
                $novas[] = $parte;
            }
        }
        $est['lotes'][$key]['partes'] = $novas;
    }

    protected static function colapsarSeUnico(array &$est, $key, array $allOpen)
    {
        if (!isset($est['lotes'][$key])) return;
        $partes = $est['lotes'][$key]['partes'] ?? [];
        if (!count($partes)) return;
        $estado = null;
        $cobertos = [];
        foreach ($partes as $parte) {
            $e = (string) ($parte['estado'] ?? 'aguardando');
            if ($estado === null) $estado = $e;
            elseif ($estado !== $e) return;
            foreach ((array) ($parte['item_ids'] ?? []) as $id) $cobertos[(int) $id] = true;
        }
        foreach ($allOpen as $id) {
            if (!isset($cobertos[(int) $id])) return;
        }
        $est['lotes'][$key]['estado'] = $estado ?: 'aguardando';
        $est['lotes'][$key]['partes'] = [];
    }

    public static function marcarIdsEntregues($tipo, array $ids)
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (!count($ids)) return 0;
        $table = $tipo === 'delivery' ? 'item_pedido_deliveries' : 'item_pedidos';
        return DB::table($table)->whereIn('id', $ids)->update(['status' => 1, 'updated_at' => Carbon::now()]);
    }

    public static function reabrirIds($tipo, array $ids)
    {
        $ids = array_values(array_filter(array_map('intval', $ids)));
        if (!count($ids)) return 0;
        $table = $tipo === 'delivery' ? 'item_pedido_deliveries' : 'item_pedidos';
        return DB::table($table)->whereIn('id', $ids)->update(['status' => 0, 'updated_at' => Carbon::now()]);
    }

    public static function acaoProducao($acao, $tipo, $lote, $pedidoId, $parteId, array $itemIds)
    {
        $tipo = $tipo === 'delivery' ? 'delivery' : 'comanda';
        $lote = trim((string) $lote);
        $pedidoId = (int) $pedidoId;
        $parteId = trim((string) $parteId);
        $key = $tipo === 'delivery' ? ('D' . $pedidoId) : ($lote !== '' ? $lote : ('P' . $pedidoId));
        if ($key === 'P0' || $key === 'D0' || $key === '') {
            return ['ok' => false, 'erro' => 'Pedido invalido'];
        }
        $mapAcao = [
            'iniciar' => 'iniciado',
            'pausar' => 'pausado',
            'finalizar' => 'pronto',
            'reiniciar' => 'iniciado',
            'entregue' => 'entregue',
        ];
        if (!isset($mapAcao[$acao])) return ['ok' => false, 'erro' => 'Acao invalida'];

        $est = self::estadoProducaoLer();
        if (!isset($est['lotes'][$key]) || !is_array($est['lotes'][$key])) {
            $est['lotes'][$key] = ['estado' => 'aguardando', 'partes' => []];
        }
        $allOpen = self::idsAbertosDoPedido($tipo, $lote, $pedidoId);
        $cardIds = self::idsDoCartao($est, $key, $parteId, $allOpen);
        if (!count($cardIds) && $parteId === '' && !count($est['lotes'][$key]['partes'])) {
            $cardIds = $allOpen;
        }

        if ($acao === 'entregue') {
            $ids = count($cardIds) ? $cardIds : $allOpen;
            if (!count($ids)) return ['ok' => false, 'erro' => 'Nada para entregar'];
            try {
                self::marcarIdsEntregues($tipo, $ids);
            } catch (\Throwable $e) {
                return ['ok' => false, 'erro' => $e->getMessage()];
            }
            self::removerIdsDasPartes($est, $key, $ids);
            $restantes = array_values(array_diff(array_map('intval', $allOpen), array_map('intval', $ids)));
            if (!count($restantes)) {
                unset($est['lotes'][$key]);
            } else {
                self::limparPartes($est, $key, $restantes);
                self::colapsarSeUnico($est, $key, $restantes);
            }
            $est['entregues'][] = [
                'key' => $key,
                'tipo' => $tipo,
                'lote_token' => $lote,
                'pedido_id' => $pedidoId,
                'item_ids' => array_values(array_map('intval', $ids)),
                'parte_id' => $parteId,
                'at' => date('c'),
            ];
            self::estadoProducaoSalvar($est);
            return ['ok' => true, 'mensagem' => 'Pedido entregue'];
        }

        $novo = $mapAcao[$acao];
        $sel = [];
        foreach ($itemIds as $id) {
            $id = (int) $id;
            if ($id > 0) $sel[$id] = $id;
        }
        $base = count($cardIds) ? $cardIds : $allOpen;
        $sel = array_values(array_intersect(array_values($sel), array_map('intval', $base)));

        if ($acao === 'iniciar' && count($sel) && count($sel) < count($base)) {
            $estadoAntes = self::estadoDoCartao($est, $key, $parteId);
            $sobra = array_values(array_diff(array_map('intval', $base), $sel));
            self::removerIdsDasPartes($est, $key, $sel);
            if ($parteId === '' && count($sobra) && $estadoAntes !== 'aguardando') {
                self::adicionarParte($est, $key, $sobra, $estadoAntes);
            }
            self::adicionarParte($est, $key, $sel, 'iniciado');
            self::limparPartes($est, $key, $allOpen);
            self::colapsarSeUnico($est, $key, $allOpen);
            self::estadoProducaoSalvar($est);
            return ['ok' => true, 'mensagem' => 'Itens separados e em producao'];
        }

        if (!count($base) && $parteId !== '') return ['ok' => false, 'erro' => 'Cartao sem itens'];
        if ($parteId !== '') {
            if (!self::setParteEstado($est, $key, $parteId, $novo)) {
                return ['ok' => false, 'erro' => 'Parte nao encontrada'];
            }
        } elseif (count($est['lotes'][$key]['partes']) && count($cardIds) && count($cardIds) < count($allOpen)) {
            self::adicionarParte($est, $key, $cardIds, $novo);
        } else {
            $est['lotes'][$key]['estado'] = $novo;
            $est['lotes'][$key]['partes'] = [];
        }
        self::limparPartes($est, $key, $allOpen);
        self::colapsarSeUnico($est, $key, $allOpen);
        self::estadoProducaoSalvar($est);
        $msgs = [
            'iniciar' => 'Producao iniciada',
            'pausar' => 'Pedido pausado',
            'finalizar' => 'Pedido pronto',
            'reiniciar' => 'Pedido reiniciado',
        ];
        return ['ok' => true, 'mensagem' => $msgs[$acao] ?? 'Atualizado'];
    }

    public static function aplicarEstadoProducao(array $pedidos)
    {
        $est = self::estadoProducaoLer();
        $out = [];
        foreach ($pedidos as $p) {
            if (!is_array($p) || ($p['tipo'] ?? '') === 'cancelamento') {
                $out[] = $p;
                continue;
            }
            if (empty($p['tipo'])) {
                if (!empty($p['lote_token'])) $p['tipo'] = 'comanda';
                elseif (!isset($p['comanda']) || $p['comanda'] === null || $p['comanda'] === '') $p['tipo'] = 'delivery';
                else $p['tipo'] = 'comanda';
            }
            $key = self::chaveEstadoPedido($p);
            $info = $est['lotes'][$key] ?? ['estado' => 'aguardando', 'partes' => []];
            $estadoLote = (string) ($info['estado'] ?? 'aguardando');
            $partes = is_array($info['partes'] ?? null) ? $info['partes'] : [];
            $itens = is_array($p['itens'] ?? null) ? $p['itens'] : [];
            if (!count($partes) || !count($itens)) {
                $p['estado'] = $estadoLote;
                $p['estado_key'] = $key;
                $p['parte_id'] = '';
                foreach ($itens as $i => $it) {
                    $p['itens'][$i]['estado'] = $estadoLote;
                }
                $out[] = $p;
                continue;
            }
            $byId = [];
            foreach ($itens as $it) {
                $iid = (string) ($it['id'] ?? '');
                if ($iid !== '') $byId[$iid] = $it;
            }
            $used = [];
            $cards = [];
            foreach ($partes as $parte) {
                $subset = [];
                foreach ((array) ($parte['item_ids'] ?? []) as $id) {
                    $id = (string) (int) $id;
                    if ($id === '0' || !isset($byId[$id]) || isset($used[$id])) continue;
                    $it = $byId[$id];
                    $it['estado'] = (string) ($parte['estado'] ?? 'aguardando');
                    $subset[] = $it;
                    $used[$id] = true;
                }
                if (!count($subset)) continue;
                $card = $p;
                $card['itens'] = $subset;
                $card['estado'] = (string) ($parte['estado'] ?? 'aguardando');
                $card['estado_key'] = $key;
                $card['parte_id'] = (string) ($parte['id'] ?? '');
                $cards[] = $card;
            }
            $resto = [];
            foreach ($byId as $id => $it) {
                if (isset($used[$id])) continue;
                $it['estado'] = 'aguardando';
                $resto[] = $it;
            }
            if (count($resto)) {
                $card = $p;
                $card['itens'] = $resto;
                $card['estado'] = 'aguardando';
                $card['estado_key'] = $key;
                $card['parte_id'] = '';
                $out[] = $card;
            }
            foreach ($cards as $card) $out[] = $card;
            continue;
        }
        return $out;
    }

    protected function responderAcaoProducao(Request $request, $acao)
    {
        $ids = $request->input('item_ids', []);
        if (!is_array($ids)) $ids = preg_split('/[,\s]+/', (string) $ids);
        $ids = array_values(array_filter(array_map('intval', (array) $ids)));
        $res = self::acaoProducao(
            $acao,
            (string) $request->input('tipo', 'comanda'),
            (string) $request->input('lote_token', ''),
            (int) $request->input('pedido_id', 0),
            (string) $request->input('parte_id', ''),
            $ids
        );
        return response()->json($res, !empty($res['ok']) ? 200 : 422);
    }

    public function producaoIniciar(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        return $this->responderAcaoProducao($request, 'iniciar');
    }

    public function producaoPausar(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        return $this->responderAcaoProducao($request, 'pausar');
    }

    public function producaoFinalizar(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        return $this->responderAcaoProducao($request, 'finalizar');
    }

    public function producaoReiniciar(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        return $this->responderAcaoProducao($request, 'reiniciar');
    }

    public function producaoEntregue(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        return $this->responderAcaoProducao($request, 'entregue');
    }

    public function producaoDesfazerUltimos(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        $est = self::estadoProducaoLer();
        if (!count($est['entregues'])) {
            return response()->json(['ok' => false, 'erro' => 'Nenhum pedido entregue para desfazer'], 422);
        }
        $ultimo = array_pop($est['entregues']);
        $tipo = (string) ($ultimo['tipo'] ?? 'comanda');
        $lote = (string) ($ultimo['lote_token'] ?? '');
        $pedidoId = (int) ($ultimo['pedido_id'] ?? 0);
        $key = (string) ($ultimo['key'] ?? '');
        $ids = array_values(array_filter(array_map('intval', (array) ($ultimo['item_ids'] ?? []))));
        try {
            if (count($ids)) self::reabrirIds($tipo, $ids);
            else $this->reabrirItensEntregues($tipo, $lote, $pedidoId);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage()], 500);
        }
        if ($key !== '') {
            if (!isset($est['lotes'][$key]) || !is_array($est['lotes'][$key])) {
                $est['lotes'][$key] = ['estado' => 'aguardando', 'partes' => []];
            }
            if (count($ids)) {
                $abertos = self::idsAbertosDoPedido($tipo, $lote, $pedidoId);
                self::removerIdsDasPartes($est, $key, $ids);
                if (count($est['lotes'][$key]['partes'])) {
                    self::adicionarParte($est, $key, $ids, 'pronto');
                    self::colapsarSeUnico($est, $key, $abertos);
                } else {
                    $est['lotes'][$key]['estado'] = 'pronto';
                    $est['lotes'][$key]['partes'] = [];
                }
            } else {
                $est['lotes'][$key] = ['estado' => 'pronto', 'partes' => []];
            }
        }
        self::estadoProducaoSalvar($est);
        return response()->json([
            'ok' => true,
            'mensagem' => 'Pedido voltou para a tela',
            'restantes' => count($est['entregues']),
        ]);
    }


    protected function reabrirItensEntregues($tipo, $lote, $pedidoId)
    {
        $agora = Carbon::now();
        if ($tipo === 'delivery' && $pedidoId > 0 && \Illuminate\Support\Facades\Schema::hasTable('item_pedido_deliveries')) {
            return DB::table('item_pedido_deliveries')
                ->where('pedido_id', $pedidoId)
                ->update(['status' => 0, 'updated_at' => $agora]);
        }
        if ($lote !== '') {
            return DB::table('item_pedidos')->where('lote_token', $lote)->update(['status' => 0, 'updated_at' => $agora]);
        }
        return 0;
    }

    public function producaoPronto(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $tipo = (string) $request->input('tipo', 'comanda');
        $lote = trim((string) $request->input('lote_token', ''));
        $pedidoId = (int) $request->input('pedido_id', 0);
        $agora = Carbon::now();
        $n = 0;

        try {
            if ($tipo === 'delivery' && $pedidoId > 0 && \Illuminate\Support\Facades\Schema::hasTable('item_pedido_deliveries')) {
                $n = DB::table('item_pedido_deliveries')
                    ->where('pedido_id', $pedidoId)
                    ->where(function ($w) {
                        $w->where('status', 0)->orWhere('status', false);
                    })
                    ->update(['status' => 1, 'updated_at' => $agora]);
            } elseif ($lote !== '') {
                $n = DB::table('item_pedidos')
                    ->where('lote_token', $lote)
                    ->where(function ($w) {
                        $w->where('status', 0)->orWhere('status', false)->orWhereNull('status');
                    })
                    ->update(['status' => 1, 'updated_at' => $agora]);
            } else {
                return response()->json(['ok' => false, 'erro' => 'Informe o lote ou o pedido'], 422);
            }
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage()], 500);
        }

        return response()->json(['ok' => true, 'atualizados' => $n, 'mensagem' => 'Pedido pronto']);
    }

    public function producaoDesfazer(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $tipo = (string) $request->input('tipo', 'comanda');
        $lote = trim((string) $request->input('lote_token', ''));
        $pedidoId = (int) $request->input('pedido_id', 0);
        $agora = Carbon::now();
        $n = 0;

        try {
            if ($tipo === 'delivery' && $pedidoId > 0 && \Illuminate\Support\Facades\Schema::hasTable('item_pedido_deliveries')) {
                $n = DB::table('item_pedido_deliveries')
                    ->where('pedido_id', $pedidoId)
                    ->update(['status' => 0, 'updated_at' => $agora]);
            } elseif ($lote !== '') {
                $n = DB::table('item_pedidos')
                    ->where('lote_token', $lote)
                    ->update(['status' => 0, 'updated_at' => $agora]);
            } else {
                return response()->json(['ok' => false, 'erro' => 'Nada para desfazer'], 422);
            }
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage()], 500);
        }

        return response()->json(['ok' => true, 'atualizados' => $n, 'mensagem' => 'Ultimo pedido voltou para a tela']);
    }

    public function producaoCienteCancelamento(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        $id = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string) $request->input('id', ''));
        if ($id === '' || strpos($id, 'cancel_') !== 0) {
            return response()->json(['ok' => false, 'erro' => 'Aviso invalido'], 422);
        }
        self::vistoCancelamento($id);
        return response()->json(['ok' => true, 'mensagem' => 'Cancelamento confirmado']);
    }

    protected function modoControleTela()
    {
        try {
            foreach (['delivery_configs', 'delivery_config'] as $tb) {
                if (!\Illuminate\Support\Facades\Schema::hasTable($tb)) continue;
                if (!\Illuminate\Support\Facades\Schema::hasColumn($tb, 'modo_controle_pedido')) continue;
                $modo = DB::table($tb)->value('modo_controle_pedido');
                return ($modo !== 'impressao');
            }
        } catch (\Throwable $e) {}
        return true;
    }

    protected function gravarAvisoCancelamento($item)
    {
        $extras = $this->textoExtrasItem($item->id);
        $nome = 'ITEM';
        $telaId = 0;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('produtos')) {
                $pr = DB::table('produtos')->where('id', $item->produto_id)->first();
                if ($pr && !empty($pr->nome)) $nome = (string) $pr->nome;
                if ($pr && !empty($pr->tela_id)) $telaId = (int) $pr->tela_id;
            }
        } catch (\Throwable $e) {}
        if ($telaId <= 0) {
            $telaId = (int) $this->resolverTelaIdProduto($item->produto_id ?? 0);
        }

        $pedido = DB::table('pedidos')->where('id', $item->pedido_id)->first();
        $mesa = '';
        if ($pedido && !empty($pedido->mesa_id)) {
            try {
                $mesa = (string) (DB::table('mesas')->where('id', $pedido->mesa_id)->value('nome') ?: '');
            } catch (\Throwable $e) {}
        }
        $mesa = trim((string) preg_replace('/^\s*mesa\s+/i', '', trim($mesa)));

        self::salvarAvisoCancelamento([
            'tela_id' => $telaId,
            'comanda' => $pedido->comanda ?? '',
            'mesa' => $mesa,
            'pedido_id' => (int) ($item->pedido_id ?? 0),
            'quantidade' => (float) ($item->quantidade ?? 1),
            'nome' => $nome,
            'adicionais' => $extras['adicionais'] ?? '',
            'retirar' => $extras['retirar'] ?? '',
            'observacao' => (string) ($item->observacao ?? ''),
        ]);
    }

    public static function dirCancelamentos()
    {
        $dir = storage_path('app/cozinha_cancelamentos');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return $dir;
    }

    public static function salvarAvisoCancelamento(array $dados)
    {
        $id = 'cancel_' . date('YmdHis') . '_' . substr(md5(uniqid('', true)), 0, 6);
        $dados['id'] = $id;
        $dados['created_at'] = date('c');
        file_put_contents(self::dirCancelamentos() . '/' . $id . '.json', json_encode($dados, JSON_UNESCAPED_UNICODE));
        return $id;
    }

    public static function vistoCancelamento($id)
    {
        $id = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string) $id);
        if ($id === '') return;
        $f = self::dirCancelamentos() . '/' . $id . '.json';
        if (is_file($f)) @unlink($f);
    }

    public static function listarCancelamentosTela($telaId)
    {
        $telaId = (int) $telaId;
        $dir = self::dirCancelamentos();
        $lista = [];
        foreach (glob($dir . '/cancel_*.json') ?: [] as $f) {
            $j = json_decode(@file_get_contents($f), true);
            if (!is_array($j)) continue;
            $tid = (int) ($j['tela_id'] ?? 0);
            if ($telaId > 0 && $tid > 0 && $tid !== $telaId) continue;
            $id = $j['id'] ?? basename($f, '.json');
            $adic = trim((string) ($j['adicionais'] ?? ''));
            $ret = trim((string) ($j['retirar'] ?? ''));
            if ($ret !== '') {
                $adic = trim($adic . ($adic !== '' ? ' | ' : '') . 'SEM ' . $ret);
            }
            $lista[] = [
                'agrupado' => 1,
                'tipo' => 'cancelamento',
                'lote_token' => $id,
                'cancel_id' => $id,
                'pedido_id' => (int) ($j['pedido_id'] ?? 0),
                'comanda' => $j['comanda'] ?? '',
                'mesa' => $j['mesa'] ?? '',
                'data' => !empty($j['created_at']) ? date('d/m H:i', strtotime($j['created_at'])) : date('d/m H:i'),
                'cor' => 'red',
                'prioritario' => 1,
                'eh_reforco' => 0,
                'observacao' => 'CANCELADO — NAO PRODUZIR',
                'itens' => [[
                    'id' => $id,
                    'nome' => $j['nome'] ?? 'ITEM',
                    'quantidade' => $j['quantidade'] ?? 1,
                    'adicionais' => $adic,
                    'saboresPizza' => '',
                    'tamanhoPizza' => false,
                    'observacao' => $j['observacao'] ?? '',
                    'eh_reforco' => 0,
                ]],
                'tela_id' => $tid,
            ];
        }
        return $lista;
    }

    protected function salvarComplementosItem($itemId, $it)
    {
        $lista = [];
        if (is_array($it)) {
            $lista = $it['complementos'] ?? $it['adicionais'] ?? [];
        }
        if (!is_array($lista) || !count($lista)) return;

        $tb = null;
        foreach (['item_pedido_complemento_locals', 'item_pedido_complemento_local'] as $t) {
            if (\Illuminate\Support\Facades\Schema::hasTable($t)) {
                $tb = $t;
                break;
            }
        }
        if (!$tb) return;
        $cols = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing($tb));
        $agora = Carbon::now();
        foreach ($lista as $ad) {
            $cid = 0;
            $qtd = 1;
            if (is_array($ad)) {
                $cid = (int) ($ad['id'] ?? $ad['complemento_id'] ?? 0);
                $qtd = (float) ($ad['quantidade'] ?? 1);
            } else {
                $cid = (int) $ad;
            }
            if ($cid <= 0) continue;
            if ($qtd <= 0) $qtd = 1;
            $row = [];
            if (in_array('item_pedido', $cols, true)) $row['item_pedido'] = $itemId;
            elseif (in_array('item_pedido_id', $cols, true)) $row['item_pedido_id'] = $itemId;
            else continue;
            if (in_array('complemento_id', $cols, true)) $row['complemento_id'] = $cid;
            if (in_array('quantidade', $cols, true)) $row['quantidade'] = $qtd;
            if (in_array('created_at', $cols, true)) $row['created_at'] = $agora;
            if (in_array('updated_at', $cols, true)) $row['updated_at'] = $agora;
            try { DB::table($tb)->insert($row); } catch (\Throwable $e) {}
        }
    }

    protected function textoExtrasItem($itemId)
    {
        $adds = [];
        $rems = [];
        $valor = 0.0;
        try {
            $tb = null;
            foreach (['item_pedido_complemento_locals', 'item_pedido_complemento_local'] as $t) {
                if (\Illuminate\Support\Facades\Schema::hasTable($t)) {
                    $tb = $t;
                    break;
                }
            }
            if (!$tb || !\Illuminate\Support\Facades\Schema::hasTable('complemento_deliveries')) {
                return ['adicionais' => '', 'retirar' => '', 'valor' => 0];
            }
            $fk = \Illuminate\Support\Facades\Schema::hasColumn($tb, 'item_pedido') ? 'item_pedido' : 'item_pedido_id';
            $cCols = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing('complemento_deliveries'));
            $select = ['ic.complemento_id', 'ic.quantidade', 'c.nome'];
            if (in_array('valor', $cCols, true)) $select[] = 'c.valor';
            if (in_array('tipo', $cCols, true)) $select[] = 'c.tipo';
            $rows = DB::table($tb . ' as ic')
                ->leftJoin('complemento_deliveries as c', 'c.id', '=', 'ic.complemento_id')
                ->where('ic.' . $fk, $itemId)
                ->select($select)
                ->get();
            $tiposLista = $this->tiposListaDoItem($itemId);
            foreach ($rows as $r) {
                $nome = (string) ($r->nome ?? '');
                $parts = explode('>', $nome);
                if (count($parts) > 1) $nome = trim($parts[1]);
                if ($nome === '') continue;
                $q = (float) ($r->quantidade ?? 1);
                if ($q <= 0) $q = 1;
                $label = ($q > 1 ? (rtrim(rtrim(number_format($q, 2, ',', '.'), '0'), ',') . 'x ') : '') . $nome;
                $tipo = $tiposLista[(int) ($r->complemento_id ?? 0)] ?? ($r->tipo ?? 'adicional');
                if ($tipo === 'remover') {
                    $rems[] = $label;
                } else {
                    $adds[] = $label;
                    $valor += ((float) ($r->valor ?? 0)) * $q;
                }
            }
        } catch (\Throwable $e) {}
        return [
            'adicionais' => implode(', ', $adds),
            'retirar' => implode(', ', $rems),
            'valor' => round($valor, 2),
        ];
    }

    protected function somaExtrasPedido($pedidoId)
    {
        try {
            $tb = null;
            foreach (['item_pedido_complemento_locals', 'item_pedido_complemento_local'] as $t) {
                if (\Illuminate\Support\Facades\Schema::hasTable($t)) {
                    $tb = $t;
                    break;
                }
            }
            if (!$tb) return 0.0;
            $fk = \Illuminate\Support\Facades\Schema::hasColumn($tb, 'item_pedido') ? 'item_pedido' : 'item_pedido_id';
            $rows = DB::table($tb . ' as ic')
                ->join('item_pedidos as i', 'i.id', '=', 'ic.' . $fk)
                ->leftJoin('complemento_deliveries as c', 'c.id', '=', 'ic.complemento_id')
                ->where('i.pedido_id', $pedidoId)
                ->get(['i.quantidade as qtd_item', 'ic.quantidade as qtd_extra', 'c.valor', 'c.tipo']);
            $t = 0.0;
            foreach ($rows as $r) {
                if (($r->tipo ?? '') === 'remover') continue;
                $qi = (float) ($r->qtd_item ?? 1);
                $qe = (float) ($r->qtd_extra ?? 1);
                if ($qi <= 0) $qi = 1;
                if ($qe <= 0) $qe = 1;
                $t += $qi * $qe * (float) ($r->valor ?? 0);
            }
            return round($t, 2);
        } catch (\Throwable $e) {
            return 0.0;
        }
    }

    protected function tiposListaDoItem($itemId)
    {
        $map = [];
        try {
            $item = DB::table('item_pedidos')->where('id', $itemId)->first();
            if (!$item) return $map;
            $produtoId = (int) ($item->produto_id ?? 0);
            $deliveryIds = [$produtoId];
            if (\Illuminate\Support\Facades\Schema::hasTable('produto_deliveries')) {
                $pdCols = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing('produto_deliveries'));
                if (in_array('produto_id', $pdCols, true)) {
                    $rowsPd = DB::table('produto_deliveries')->where('produto_id', $produtoId)->orWhere('id', $produtoId)->get(['id']);
                } else {
                    $rowsPd = DB::table('produto_deliveries')->where('id', $produtoId)->get(['id']);
                }
                foreach ($rowsPd as $r) $deliveryIds[] = (int) $r->id;
            }
            $deliveryIds = array_values(array_unique(array_filter($deliveryIds)));
            $listaTable = null;
            foreach (['lista_complemento_deliveries', 'lista_complemento_delivery'] as $t) {
                if (\Illuminate\Support\Facades\Schema::hasTable($t)) { $listaTable = $t; break; }
            }
            if (!$listaTable || !count($deliveryIds)) return $map;
            $lCols = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing($listaTable));
            if (!in_array('tipo', $lCols, true)) return $map;
            $rows = DB::table($listaTable)->whereIn('produto_id', $deliveryIds)->get(['complemento_id', 'tipo']);
            foreach ($rows as $r) {
                $map[(int) $r->complemento_id] = (string) ($r->tipo ?: 'adicional');
            }
        } catch (\Throwable $e) {}
        return $map;
    }

    protected function escposLinhasExtras($itemId)
    {
        $ex = $this->textoExtrasItem($itemId);
        $out = '';
        if (!empty($ex['adicionais'])) {
            $out .= $this->escposTxt('  + ' . $ex['adicionais']) . "\n";
        }
        if (!empty($ex['retirar'])) {
            $out .= $this->escposTxt('  - SEM ' . $ex['retirar']) . "\n";
        }
        return $out;
    }

    protected function impressoraConfigPedido()
    {
        try {
            foreach (['delivery_configs', 'delivery_config'] as $tb) {
                if (!\Illuminate\Support\Facades\Schema::hasTable($tb)) continue;
                if (!\Illuminate\Support\Facades\Schema::hasColumn($tb, 'impressora_pedido')) continue;
                $n = trim((string) DB::table($tb)->value('impressora_pedido'));
                if ($n !== '') return $n;
            }
        } catch (\Throwable $e) {}
        return '';
    }

    /** Telas de producao local (sem delivery) */
    public function telas(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $lista = [];
        try {
            $table = null;
            foreach (['tela_pedidos', 'telas_pedido', 'telas'] as $tb) {
                if (\Illuminate\Support\Facades\Schema::hasTable($tb)) {
                    $table = $tb;
                    break;
                }
            }
            if (!$table) {
                return response()->json(['ok' => true, 'telas' => []]);
            }
            $rows = DB::table($table)->orderBy('id')->get();
            foreach ($rows as $r) {
                $nome = $r->nome ?? ($r->name ?? ('Tela ' . $r->id));
                if (preg_match('/delivery|entrega/i', (string) $nome)) {
                    continue;
                }
                $lista[] = ['id' => (int) $r->id, 'nome' => $nome];
            }
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage()], 500);
        }
        return response()->json(['ok' => true, 'telas' => $lista]);
    }

    /** Mesas ocupadas com varias comandas e total somado */
    public function mesasOcupadas(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $out = [];
        try {
            $pedidos = DB::table('pedidos as pe')
                ->leftJoin('mesas as m', 'm.id', '=', 'pe.mesa_id')
                ->where('pe.desativado', 0)
                ->where('pe.status', 0)
                ->whereNotNull('pe.mesa_id')
                ->orderBy('m.nome')
                ->get(['pe.id', 'pe.comanda', 'pe.mesa_id', 'm.nome as mesa_nome']);

            $byMesa = [];
            foreach ($pedidos as $p) {
                $mid = (int) $p->mesa_id;
                if (!isset($byMesa[$mid])) {
                    $byMesa[$mid] = [
                        'mesa_id' => $mid,
                        'mesa' => $p->mesa_nome ?: ('Mesa ' . $mid),
                        'comandas' => [],
                        'total' => 0,
                    ];
                }
                $total = (float) DB::table('item_pedidos')
                    ->where('pedido_id', $p->id)
                    ->selectRaw('COALESCE(SUM(quantidade * valor),0) as t')
                    ->value('t');
                $qtd = (int) DB::table('item_pedidos')->where('pedido_id', $p->id)->count();
                $byMesa[$mid]['comandas'][] = [
                    'pedido_id' => (int) $p->id,
                    'comanda' => $p->comanda,
                    'qtd_itens' => $qtd,
                    'total' => round($total, 2),
                ];
                $byMesa[$mid]['total'] += $total;
            }
            foreach ($byMesa as &$m) {
                $m['total'] = round($m['total'], 2);
                $m['qtd_comandas'] = count($m['comandas']);
                $out[] = $m;
            }
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage()], 500);
        }
        return response()->json(['ok' => true, 'mesas' => $out]);
    }

    /**
     * Todos os itens de TODAS as comandas abertas da mesa (soma consumo)
     */
    public function mesaItens(Request $request, $mesaId)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $pedidos = DB::table('pedidos')
            ->where('mesa_id', (int) $mesaId)
            ->where('desativado', 0)
            ->where('status', 0)
            ->get();

        $itens = [];
        $total = 0;
        $comandas = [];
        foreach ($pedidos as $p) {
            $comandas[] = ['pedido_id' => (int) $p->id, 'comanda' => $p->comanda];
            $rows = DB::table('item_pedidos as i')
                ->leftJoin('produtos as pr', 'pr.id', '=', 'i.produto_id')
                ->where('i.pedido_id', $p->id)
                ->get(['i.id', 'i.produto_id', 'i.quantidade', 'i.valor', 'i.observacao', 'pr.nome as produto_nome', 'i.pedido_id']);
            foreach ($rows as $it) {
                $sub = ((float) $it->quantidade) * ((float) $it->valor);
                $total += $sub;
                $itens[] = [
                    'id' => $it->id,
                    'pedido_id' => $it->pedido_id,
                    'comanda' => $p->comanda,
                    'produto_id' => $it->produto_id,
                    'nome' => $it->produto_nome ?: 'Item',
                    'quantidade' => (float) $it->quantidade,
                    'valor' => (float) $it->valor,
                    'subtotal' => round($sub, 2),
                ];
            }
        }
        $mesaNome = DB::table('mesas')->where('id', (int) $mesaId)->value('nome') ?: ('Mesa ' . $mesaId);
        return response()->json([
            'ok' => true,
            'mesa_id' => (int) $mesaId,
            'mesa' => $mesaNome,
            'comandas' => $comandas,
            'itens' => $itens,
            'total' => round($total, 2),
        ]);
    }

    /** Indicar / trocar mesa da comanda (permite varias comandas na mesma mesa) */
    public function atualizarMesa(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        $pedidoId = (int) $request->input('pedido_id');
        $mesaId = $request->input('mesa_id');
        if ($pedidoId <= 0) {
            return response()->json(['ok' => false, 'erro' => 'pedido_id obrigatorio'], 422);
        }

        $pedido = DB::table('pedidos')->where('id', $pedidoId)->where('desativado', 0)->where('status', 0)->first();
        if (!$pedido) {
            return response()->json(['ok' => false, 'erro' => 'Comanda nao esta aberta'], 404);
        }

        $mesaVal = null;
        if ($mesaId !== null && $mesaId !== '' && $mesaId !== 'null' && (int) $mesaId > 0) {
            $mesaVal = (int) $mesaId;
            $existe = DB::table('mesas')->where('id', $mesaVal)->first();
            if (!$existe) {
                return response()->json(['ok' => false, 'erro' => 'Mesa nao encontrada'], 404);
            }
        }

        DB::table('pedidos')->where('id', $pedidoId)->update([
            'mesa_id' => $mesaVal,
            'updated_at' => \Carbon\Carbon::now(),
        ]);

        return response()->json([
            'ok' => true,
            'mensagem' => $mesaVal ? 'Mesa atualizada' : 'Mesa removida da comanda',
            'comanda' => $this->detalheArray($pedidoId),
        ]);
    }

    /**
     * Finaliza venda no PDV do app (sem CSRF web).
     * Fecha uma ou varias comandas (apontar mesa = todas da mesa).
     */
    public function finalizarVenda(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;

        try {
            $data = $request->all();
            if ($request->isJson()) {
                $data = $request->json()->all();
            }
            if (isset($data['venda']) && is_array($data['venda'])) {
                $data = $data['venda'];
            }

            $itens = $data['itens'] ?? [];
            if (!is_array($itens) || count($itens) === 0) {
                return response()->json(['ok' => false, 'erro' => 'Sem itens'], 422);
            }

            $desconto = (float) str_replace(',', '.', (string) ($data['desconto'] ?? 0));
            $acrescimo = (float) str_replace(',', '.', (string) ($data['acrescimo'] ?? 0));
            $valorTotal = (float) str_replace(',', '.', (string) ($data['valor_total'] ?? 0));
            $troco = (float) str_replace(',', '.', (string) ($data['troco'] ?? 0));
            $recebido = (float) str_replace(',', '.', (string) ($data['dinheiro_recebido'] ?? 0));
            $tipoPag = (string) ($data['tipo_pagamento'] ?? $data['tipo_pagamento_1'] ?? '01');

            if ($valorTotal <= 0) {
                $valorTotal = 0;
                foreach ($itens as $it) {
                    $q = (float) str_replace(',', '.', (string) ($it['quantidade'] ?? 1));
                    $v = (float) str_replace(',', '.', (string) ($it['valor'] ?? 0));
                    $valorTotal += $q * $v;
                }
                $valorTotal = $valorTotal + $acrescimo - $desconto;
            }
            if ($recebido <= 0) {
                $recebido = $valorTotal;
            }

            $naturezaId = 1;
            try {
                $cfgNota = DB::table('config_notas')->first();
                if ($cfgNota && isset($cfgNota->nat_op_padrao)) {
                    $naturezaId = (int) $cfgNota->nat_op_padrao;
                }
            } catch (\Throwable $e) {}

            $agora = \Carbon\Carbon::now();
            $vendaId = DB::table('venda_caixas')->insertGetId([
                'cliente_id' => null,
                'usuario_id' => $uid,
                'natureza_id' => $naturezaId,
                'valor_total' => $valorTotal,
                'acrescimo' => $acrescimo,
                'troco' => $troco,
                'dinheiro_recebido' => $recebido,
                'forma_pagamento' => ' ',
                'tipo_pagamento' => $tipoPag,
                'estado' => 'DISPONIVEL',
                'NFcNumero' => 0,
                'chave' => '',
                'path_xml' => '',
                'nome' => '',
                'cpf' => '',
                'observacao' => (string) ($data['observacao'] ?? 'App Garcom PDV'),
                'desconto' => $desconto,
                'pedido_delivery_id' => 0,
                'tipo_pagamento_1' => $tipoPag,
                'valor_pagamento_1' => $valorTotal,
                'tipo_pagamento_2' => '',
                'valor_pagamento_2' => 0,
                'tipo_pagamento_3' => '',
                'valor_pagamento_3' => 0,
                'created_at' => $agora,
                'updated_at' => $agora,
            ]);

            $colsItem = [];
            try {
                $colsItem = array_map('strtolower', \Illuminate\Support\Facades\Schema::getColumnListing('item_venda_caixas'));
            } catch (\Throwable $e) {}

            foreach ($itens as $it) {
                $produtoId = (int) ($it['produto_id'] ?? $it['id'] ?? 0);
                if ($produtoId <= 0) {
                    continue;
                }
                $qtd = (float) str_replace(',', '.', (string) ($it['quantidade'] ?? 1));
                $valor = (float) str_replace(',', '.', (string) ($it['valor'] ?? 0));
                $itemPedidoId = $it['item_pedido_id'] ?? $it['itemPedido'] ?? null;
                if ($itemPedidoId === '' || $itemPedidoId === 'null') {
                    $itemPedidoId = null;
                }

                $row = [
                    'venda_caixa_id' => $vendaId,
                    'produto_id' => $produtoId,
                    'quantidade' => $qtd,
                    'valor' => $valor,
                    'observacao' => (string) ($it['observacao'] ?? $it['obs'] ?? ''),
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ];
                if (in_array('item_pedido_id', $colsItem, true)) {
                    $row['item_pedido_id'] = $itemPedidoId ? (int) $itemPedidoId : null;
                }
                DB::table('item_venda_caixas')->insert($row);
            }

            // fecha uma ou varias comandas
            $pedidoIds = $data['pedido_ids'] ?? [];
            if (!is_array($pedidoIds)) {
                $pedidoIds = [];
            }
            $codigo = (int) ($data['codigo_comanda'] ?? $data['pedido_id'] ?? 0);
            if ($codigo > 0 && !in_array($codigo, $pedidoIds, true)) {
                $pedidoIds[] = $codigo;
            }
            // se apontou mesa_id, fecha todas abertas da mesa
            $mesaId = (int) ($data['mesa_id'] ?? 0);
            if ($mesaId > 0) {
                $pids = DB::table('pedidos')
                    ->where('mesa_id', $mesaId)
                    ->where('desativado', 0)
                    ->where('status', 0)
                    ->pluck('id')
                    ->all();
                foreach ($pids as $pid) {
                    if (!in_array((int) $pid, $pedidoIds, true)) {
                        $pedidoIds[] = (int) $pid;
                    }
                }
            }

            foreach ($pedidoIds as $pid) {
                $pid = (int) $pid;
                if ($pid <= 0) {
                    continue;
                }
                DB::table('item_pedidos')->where('pedido_id', $pid)->update(['status' => 1, 'updated_at' => $agora]);
                DB::table('pedidos')->where('id', $pid)->update([
                    'status' => 1,
                    'desativado' => 1,
                    'updated_at' => $agora,
                ]);
            }

            return response()->json([
                'ok' => true,
                'venda_id' => $vendaId,
                'mensagem' => 'Venda finalizada',
                'troco' => $troco,
                'comandas_fechadas' => $pedidoIds,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'erro' => 'Falha ao finalizar: ' . $e->getMessage(),
            ], 500);
        }
    }

public function config(Request $request)
    {
        $uid = $this->requireAuth($request);
        if ($uid instanceof \Illuminate\Http\JsonResponse) return $uid;
        $cfg = null;
        try {
            $cfg = DB::table('delivery_configs')->first();
        } catch (\Throwable $e) {
            try { $cfg = DB::table('delivery_config')->first(); } catch (\Throwable $e2) {}
        }
        $modo = $cfg->modo_controle_pedido ?? 'tela';
        $minCancel = 5;
        try {
            if ($cfg && isset($cfg->minutos_cancelamento_item) && (int)$cfg->minutos_cancelamento_item > 0) {
                $minCancel = (int) $cfg->minutos_cancelamento_item;
            }
        } catch (\Throwable $e) {}
        $envMin = getenv('GARCOM_MINUTOS_CANCELAMENTO');
        if ($envMin !== false && $envMin !== '' && (int)$envMin >= 0) {
            $minCancel = (int) $envMin;
        }
        return response()->json([
            'ok' => true,
            'modo_controle_pedido' => $modo,
            'minutos_cancelamento_item' => $minCancel,
        ]);
    }
}
