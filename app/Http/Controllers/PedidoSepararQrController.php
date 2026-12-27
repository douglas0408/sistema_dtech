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
		$origem = strtolower(trim((string)($p->origem ?? '')));
		if (in_array($origem, ['qrcode', 'auto', 'aa', 'autoatendimento'], true)) return true;
		return false;
	}

	public function emAbertoComandas()
	{
		try {
			$ctl = app(\App\Http\Controllers\PedidoController::class);
			return response()->json($ctl->montarListaComandasPdv(), 200);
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
