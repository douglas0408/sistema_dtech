<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Mesa;

class PdvComandaController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('user_logged')) {
                if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                    return response()->json(['erro' => 'Não autenticado'], 401);
                }
                return redirect('/login');
            }
            return $next($request);
        });
    }

    public function listaMesas()
    {
        try {
            $mesas = Mesa::orderBy('nome')->get();
            $out = [];
            foreach ($mesas as $m) {
                $out[] = [
                    'id' => $m->id,
                    'nome' => $m->nome ?? ('Mesa ' . $m->id),
                ];
            }
            return response()->json($out);
        } catch (\Throwable $e) {
            return response()->json(['erro' => $e->getMessage()], 500);
        }
    }

    public function indicarMesa(Request $request)
    {
        try {
            $pedidoId = (int) $request->input('pedido_id', $request->get('pedido_id'));
            $mesaId = $request->input('mesa_id', $request->get('mesa_id'));

            if ($mesaId === '' || $mesaId === '0' || $mesaId === null || $mesaId === 'null') {
                $mesaId = null;
            } else {
                $mesaId = (int) $mesaId;
            }

            if ($pedidoId <= 0) {
                return response()->json(['erro' => 'Pedido/comanda inválido'], 422);
            }

            $pedido = Pedido::find($pedidoId);
            if (!$pedido) {
                return response()->json(['erro' => 'Comanda/pedido não encontrado'], 404);
            }

            if ($mesaId !== null) {
                $mesa = Mesa::find($mesaId);
                if (!$mesa) {
                    return response()->json(['erro' => 'Mesa não encontrada'], 404);
                }
            }

            $pedido->mesa_id = $mesaId;
            $pedido->save();

            $mesaNome = null;
            if ($mesaId) {
                $mesaNome = optional(Mesa::find($mesaId))->nome;
            }

            return response()->json([
                'ok' => true,
                'pedido_id' => $pedido->id,
                'comanda' => $pedido->comanda,
                'mesa_id' => $pedido->mesa_id,
                'mesa_nome' => $mesaNome,
                'msg' => $mesaNome
                    ? ('Mesa "' . $mesaNome . '" na comanda ' . $pedido->comanda)
                    : ('Mesa removida da comanda ' . $pedido->comanda),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['erro' => $e->getMessage()], 500);
        }
    }
}
