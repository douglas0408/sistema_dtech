<?php
namespace App\Http\Controllers;

use App\Models\Motoboy;

class PdvDeliveryMotoboyController extends Controller
{
    public function lista()
    {
        try {
            $list = Motoboy::orderBy('nome')->get(['id', 'nome', 'telefone1']);
            $out = [];
            foreach ($list as $m) {
                $out[] = [
                    'id' => $m->id,
                    'nome' => $m->nome,
                    'telefone' => $m->telefone1 ?? '',
                ];
            }
            return response()->json(['motoboys' => $out]);
        } catch (\Exception $e) {
            return response()->json(['motoboys' => [], 'erro' => $e->getMessage()], 500);
        }
    }
}
