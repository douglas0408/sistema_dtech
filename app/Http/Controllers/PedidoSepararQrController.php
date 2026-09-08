<?php
namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\ItemPedido;
use App\Models\Mesa;
use Illuminate\Http\Request;

class PedidoSepararQrController extends Controller
{
	private function ehQr($p)
	{
		if (!$p) return false;
		$cmd = trim((string)($p->comanda ?? ''));
		if (stripos($cmd, 'AA-') === 0 || stripos($cmd, 'QR-') === 0) return true;
		$obs = (string)($p->observacao ?? '');
		if (stripos($obs, '[QR]') !== false || stripos($obs, 'Autoatendimento') !== false) return true;
		$ref = trim((string)($p->referencia_cliente ?? ''));
		if ($ref !== '') return true;
		try {
			if (!empty($p->mesa_ativa)) return true;
		} catch (\Throwable $e) {}
		return false;
	}

	public function emAbertoComandas()
	{
		try {
			$comandas = Pedido::where('desativado', 0)
				->where('status', 0)
				->where('comanda', '!=', '')
				->whereNotNull('comanda')
				->orderBy('comanda')
				->get();
			$lista = [];
			foreach ($comandas as $p) {
				if ($this->ehQr($p)) continue;
				$soma = 0; $itensCount = 0; $mesaNome = null;
				try { $soma = method_exists($p, 'somaItems') ? $p->somaItems() : 0; } catch (\Throwable $e) {}
				try { $itensCount = $p->itens ? count($p->itens) : 0; } catch (\Throwable $e) {}
				try { if ($p->mesa_id && $p->mesa) $mesaNome = $p->mesa->nome; } catch (\Throwable $e) {}
				$lista[] = [
					'id' => $p->id,
					'comanda' => $p->comanda,
					'mesa_id' => $p->mesa_id,
					'mesa_nome' => $mesaNome,
					'soma' => $soma,
					'itens_count' => $itensCount,
				];
			}
			return response()->json($lista, 200);
		} catch (\Throwable $e) {
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	public function abrir(Request $request)
	{
		if (!$request->comanda) {
			session()->flash('mensagem_erro', 'Informe a comanda!');
			return redirect()->back();
		}

		$existentes = Pedido::where('comanda', $request->comanda)
			->where('desativado', false)
			->orderBy('id', 'desc')
			->get();

		$comanda = null;
		foreach ($existentes as $p) {
			if ($this->ehQr($p)) continue;
			$comanda = $p;
			break;
		}

		if (empty($comanda)) {
			$res = Pedido::create([
				'comanda' => $request->comanda,
				'observacao' => $request->observacao ?? '',
				'status' => false,
				'nome' => '',
				'rua' => '',
				'numero' => '',
				'bairro_id' => null,
				'referencia' => '',
				'telefone' => '',
				'fechar_mesa' => false,
				'desativado' => false,
				'imprimir' => false,
				'mesa_id' => ($request->mesa_id && $request->mesa_id != 'null') ? $request->mesa_id : null,
				'mesa_ativa' => 0,
			]);
			return redirect('/pedidos/ver/'.$res->id);
		}

		return redirect('/pedidos/ver/'.$comanda->id);
	}
}
