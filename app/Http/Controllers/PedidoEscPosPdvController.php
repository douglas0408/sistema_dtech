<?php
namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\ItemPedido;
use App\Models\TelaPedido;
use App\Models\Mesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PedidoEscPosPdvController extends Controller
{
	public function raw(Request $request, $id)
	{
		try {
			$tipoReq = (string)$request->get('tipo', '');
			$ctx = $this->resolver($id, $tipoReq);
			if (!$ctx) {
				$viaDelivery = $this->viaDelivery($id);
				if ($viaDelivery !== null) {
					return $viaDelivery;
				}
				return $this->plain("PEDIDO NAO ENCONTRADO\n", 200);
			}
			$pedido = $ctx['pedido'];
			$itens = $ctx['itens'];
			$tipo = $ctx['tipo'];
			if (!$itens || count($itens) == 0) {
				return $this->plain("PEDIDO SEM ITENS\n", 200);
			}

			$grupos = [];
			foreach ($itens as $it) {
				$nomeTela = $this->telaDoItem($it);
				$grupos[$nomeTela][] = $it;
			}

			$ESC = "\x1B"; $GS = "\x1D";
			$out = '';
			foreach ($grupos as $tela => $lista) {
				$out .= $this->ticket($pedido, $tela, $lista, $ESC, $GS, $tipo);
			}
			if ($out === '') $out = "PEDIDO SEM ITENS\n";
			return $this->plain($out, 200);
		} catch (\Throwable $e) {
			return $this->plain("ERRO IMPRESSAO\n".$this->ascii($e->getMessage())."\n", 200);
		}
	}

	private function telaDoItem($it)
	{
		$nomeTela = 'PRODUCAO';
		try {
			$prod = is_object($it) ? ($it->produto ?? null) : null;
			if (!$prod && !empty($it->produto_id)) {
				$prod = \App\Models\Produto::find($it->produto_id);
				if (!$prod && class_exists('\\App\\Models\\ProdutoDelivery')) {
					$pd = \App\Models\ProdutoDelivery::with('produto')->find($it->produto_id);
					if ($pd && $pd->produto) $prod = $pd->produto;
				}
			}
			if ($prod && !empty($prod->tela_id) && class_exists(TelaPedido::class)) {
				$tl = TelaPedido::find($prod->tela_id);
				if ($tl && !empty($tl->nome)) $nomeTela = $tl->nome;
			}
		} catch (\Throwable $e) {}
		return $nomeTela;
	}

	private function coletarItensAuto($id)
	{
		$mapa = [];
		$add = function ($rows) use (&$mapa) {
			foreach ($rows as $it) {
				$key = isset($it->id) ? ('id-'.$it->id) : spl_object_hash($it);
				$mapa[$key] = $it;
			}
		};
		try {
			if (class_exists('\\App\\Models\\ItemPedidoAutoatendimento')) {
				$add(\App\Models\ItemPedidoAutoatendimento::with('produto')->where('pedido_autoatendimento_id', $id)->get());
				$add(\App\Models\ItemPedidoAutoatendimento::with('produto')->where('pedido_id', $id)->get());
			}
		} catch (\Throwable $e) {}
		try {
			if (Schema::hasTable('item_pedidos_autoatendimento')) {
				$add(DB::table('item_pedidos_autoatendimento')->where(function ($w) use ($id) {
					$w->where('pedido_autoatendimento_id', $id)->orWhere('pedido_id', $id);
				})->get());
			}
		} catch (\Throwable $e) {}
		return array_values($mapa);
	}

	private function viaDelivery($id)
	{
		$id = (int) $id;
		if ($id <= 0) return null;
		$existe = false;
		try {
			if (class_exists('\\App\\Models\\PedidoDelivery')) {
				$existe = \App\Models\PedidoDelivery::where('id', $id)->exists();
			}
		} catch (\Throwable $e) {}
		if (!$existe) {
			try {
				if (Schema::hasTable('pedido_deliveries')) {
					$existe = DB::table('pedido_deliveries')->where('id', $id)->exists();
				}
			} catch (\Throwable $e) {}
		}
		if (!$existe) return null;
		try {
			return app(\App\Http\Controllers\PedidoDeliveryController::class)->print($id);
		} catch (\Throwable $e) {
			return $this->plain("ERRO IMPRESSAO\n".$this->ascii($e->getMessage())."\n", 200);
		}
	}

	private function resolver($id, $tipoReq = '')
	{
		$id = (int)$id;

		if ($tipoReq === 'auto' || $tipoReq === '') {
			$itens = $this->coletarItensAuto($id);
			$aa = null;
			try {
				if (class_exists('\\App\\Models\\PedidoAutoatendimento')) {
					$aa = \App\Models\PedidoAutoatendimento::find($id);
				}
			} catch (\Throwable $e) {}
			if (!$aa) {
				try {
					if (Schema::hasTable('pedidos_autoatendimento')) {
						$aa = DB::table('pedidos_autoatendimento')->where('id', $id)->first();
					}
				} catch (\Throwable $e) {}
			}
			if ($aa || count($itens) > 0) {
				$senha = is_object($aa) ? ($aa->senha ?? '') : '';
				$cmd = is_object($aa) ? ($aa->comanda ?? '') : '';
				$fake = (object) [
					'id' => $id,
					'comanda' => $cmd ?: ('AA-'.($senha ?: $id)),
					'observacao' => 'Autoatendimento',
					'mesa' => null,
					'senha' => $senha,
				];
				if (count($itens) == 0 && $aa) {
					try { $itens = $aa->itens ?? []; } catch (\Throwable $e) {}
				}
				return ['pedido' => $fake, 'itens' => $itens, 'tipo' => 'auto'];
			}
			if ($tipoReq === 'auto') return null;
		}

		if ($tipoReq === 'qrcode' || $tipoReq === '') {
			try {
				if (class_exists('\\App\\Models\\PedidoQrcode')) {
					$qr = \App\Models\PedidoQrcode::with(['mesa', 'itens.produto'])->find($id);
					if ($qr) {
						$itens = [];
						try { $itens = $qr->itens; } catch (\Throwable $e) {}
						if (!$itens || count($itens) == 0) {
							if (class_exists('\\App\\Models\\ItemPedidoQrcode')) {
								$itens = \App\Models\ItemPedidoQrcode::with('produto')->where('pedido_id', $id)->get();
							}
						}
						if (!$itens || count($itens) == 0) {
							$itens = ItemPedido::with('produto')->where('pedido_id', $id)->get();
						}
						return ['pedido' => $qr, 'itens' => $itens, 'tipo' => 'qrcode'];
					}
				}
			} catch (\Throwable $e) {}
		}

		try {
			$pedido = Pedido::withoutGlobalScopes()->with(['mesa', 'itens.produto'])->find($id);
			if ($pedido) {
				$itens = $pedido->itens;
				if (!$itens || count($itens) == 0) {
					$itens = ItemPedido::with('produto')->where('pedido_id', $id)->get();
				}
				$tipo = 'comanda';
				$origem = (string)($pedido->origem ?? '');
				$obs = (string)($pedido->observacao ?? '');
				$cmd = (string)($pedido->comanda ?? '');
				if ($origem === 'qrcode' || stripos($obs, '[QR]') !== false || stripos($cmd, 'QR-') === 0) $tipo = 'qrcode';
				if ($origem === 'auto' || stripos($cmd, 'AA-') === 0 || stripos($obs, 'Autoatendimento') !== false) $tipo = 'auto';
				return ['pedido' => $pedido, 'itens' => $itens, 'tipo' => $tipo];
			}
		} catch (\Throwable $e) {}

		return null;
	}

	private function ticket($pedido, $tela, $lista, $ESC, $GS, $tipo = 'comanda')
	{
		$comanda = trim((string)($pedido->comanda ?? ''));
		$isAA = ($tipo === 'auto') || (stripos($comanda, 'AA-') === 0);
		$isQR = ($tipo === 'qrcode') || (stripos($comanda, 'QR-') === 0);

		$out = $ESC.'@'.$ESC."a\x01".$ESC."!\x10";
		$out .= $this->ascii($tela ?: 'PRODUCAO')."\n";
		$out .= $ESC."!\x00";
		if ($isAA) {
			$senha = $pedido->senha ?? preg_replace('/^AA-/i', '', $comanda);
			$out .= "SENHA ".$this->ascii($senha !== '' ? $senha : ($pedido->id ?? ''))."\n";
		} elseif ($isQR) {
			$mesaNome = '';
			try {
				if (!empty($pedido->mesa) && !empty($pedido->mesa->nome)) $mesaNome = $pedido->mesa->nome;
			} catch (\Throwable $e) {}
			$mesaNome = preg_replace('/^\s*mesa\s+/i', '', (string)$mesaNome);
			$out .= ($mesaNome !== '' ? "MESA ".$this->ascii($mesaNome) : "QRCODE ".$this->ascii($pedido->id ?? ''))."\n";
		} else {
			$out .= "COMANDA ".$this->ascii($comanda !== '' ? $comanda : ($pedido->id ?? ''))."\n";
			try {
				if (!empty($pedido->mesa) && !empty($pedido->mesa->nome)) {
					$out .= "MESA ".$this->ascii($pedido->mesa->nome)."\n";
				}
			} catch (\Throwable $e) {}
		}
		$out .= date('d/m/Y H:i')."\n";
		$out .= $ESC."a\x00";
		$out .= str_repeat('-', 42)."\n";

		foreach ($lista as $it) {
			$nome = 'ITEM';
			try {
				if (is_object($it) && !empty($it->produto)) {
					$nome = $it->produto->nome ?? $nome;
					if (isset($it->produto->produto) && $it->produto->produto) {
						$nome = $it->produto->produto->nome ?? $nome;
					}
				} elseif (is_object($it) && !empty($it->produto_id)) {
					$pr = \App\Models\Produto::find($it->produto_id);
					if ($pr) $nome = $pr->nome ?: $nome;
				}
			} catch (\Throwable $e) {}
			$qtd = is_object($it) ? (float)($it->quantidade ?? 1) : 1;
			$out .= $qtd.'X '.$this->ascii($nome)."\n";
			$obs = is_object($it) ? $this->ascii($it->observacao ?? '') : '';
			if ($obs !== '' && stripos($obs, '[QR]') === false && stripos($obs, '[AA]') === false) {
				$out .= '  '.$obs."\n";
			}
		}
		$out .= str_repeat('-', 42)."\n\n\n";
		$out .= $GS.'V'.chr(65).chr(3);
		return $out;
	}

	private function ascii($s)
	{
		$map = ['Á'=>'A','À'=>'A','Ã'=>'A','Â'=>'A','É'=>'E','Ê'=>'E','Í'=>'I','Ó'=>'O','Ô'=>'O','Õ'=>'O','Ú'=>'U','Ü'=>'U','Ç'=>'C',
			'á'=>'A','à'=>'A','ã'=>'A','â'=>'A','é'=>'E','ê'=>'E','í'=>'I','ó'=>'O','ô'=>'O','õ'=>'O','ú'=>'U','ü'=>'U','ç'=>'C'];
		$s = strtoupper(strtr((string)$s, $map));
		return trim(preg_replace('/[^\x20-\x7E\-]/', '', $s));
	}

	private function plain($body, $code)
	{
		return response($body, $code)->header('Content-Type', 'text/plain; charset=ISO-8859-1');
	}
}
