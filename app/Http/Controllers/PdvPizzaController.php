<?php
namespace App\Http\Controllers;

use App\Models\ProdutoDelivery;
use App\Models\TamanhoPizza;
use App\Models\CategoriaProdutoDelivery;

class PdvPizzaController extends Controller
{
    public function dados()
    {
        $divisao = 0;
        try {
            $v = getenv('DIVISAO_VALOR_PIZZA');
            if ($v === false || $v === null || $v === '') {
                $v = function_exists('env') ? env('DIVISAO_VALOR_PIZZA', 0) : 0;
            }
            $divisao = ($v == 1 || $v === '1' || strtolower((string)$v) === 'true') ? 1 : 0;
        } catch (\Throwable $e) {}

        $catIds = [];
        try {
            $cats = CategoriaProdutoDelivery::all();
            foreach ($cats as $c) {
                $n = strtolower((string)($c->nome ?? ''));
                if (preg_match('/pizza/i', $n)) {
                    $catIds[] = (int)$c->id;
                }
            }
        } catch (\Throwable $e) {}

        $tamanhos = [];
        try {
            foreach (TamanhoPizza::orderBy('id')->get() as $t) {
                $tamanhos[] = [
                    'id' => (int)$t->id,
                    'nome' => method_exists($t, 'nome') ? $t->nome() : $t->nome,
                    'pedacos' => (int)($t->pedacos ?? 0),
                    'maximo_sabores' => (int)($t->maximo_sabores ?? 1),
                ];
            }
        } catch (\Throwable $e) {}

        $sabores = [];
        try {
            $q = ProdutoDelivery::with(['produto', 'pizza', 'categoria']);
            if ($catIds) {
                $q->whereIn('categoria_id', $catIds);
            }
            $list = $q->get();
            foreach ($list as $pd) {
                $nomeCat = strtolower((string)optional($pd->categoria)->nome);
                $temPizza = ($pd->pizza && count($pd->pizza) > 0);
                $catPizza = (bool)preg_match('/pizza/i', $nomeCat);
                if (!$catPizza || !$temPizza) {
                    continue;
                }
                $vals = [];
                foreach ($pd->pizza as $pp) {
                    $vals[(string)$pp->tamanho_id] = (float)$pp->valor;
                }
                $temValor = false;
                foreach ($vals as $vv) {
                    if ((float)$vv > 0) { $temValor = true; break; }
                }
                if (!$temValor) {
                    continue;
                }
                $sabores[] = [
                    'id' => (int)$pd->id,
                    'produto_id' => (int)($pd->produto_id ?? 0),
                    'nome' => optional($pd->produto)->nome ?: ('Sabor #'.$pd->id),
                    'valores' => $vals,
                ];
            }
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage(), 'tamanhos' => [], 'sabores' => [], 'divisao' => $divisao], 200);
        }

        return response()->json([
            'ok' => true,
            'divisao' => $divisao,
            'tamanhos' => $tamanhos,
            'sabores' => $sabores,
            'categoria_ids' => $catIds,
        ]);
    }
}