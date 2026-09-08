<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\PedidoQrcode;
use App\Models\PedidoAutoatendimento;
use App\Models\ItemPedido;
use App\Models\ItemPedidoQrcode;
use App\Models\ItemPedidoAutoatendimento;
use App\Models\Produto;
use App\Models\TamanhoPizza;
use App\Models\ComplementoDelivery;
use App\Models\DeliveryConfig;

class PedidoModuloCrudController extends Controller
{
	public function listaQr(Request $request)
	{
		return $this->lista($request, 'qr');
	}

	public function listaAuto(Request $request)
	{
		return $this->lista($request, 'auto');
	}

	public function verQr($id)
	{
		return $this->ver($id, 'qr');
	}

	public function verAuto($id)
	{
		return $this->ver($id, 'auto');
	}

	public function desativarQr($id)
	{
		return $this->desativar($id, 'qr');
	}

	public function desativarAuto($id)
	{
		return $this->desativar($id, 'auto');
	}

	public function deleteItemQr($id)
	{
		return $this->deleteItem($id, 'qr');
	}

	public function deleteItemAuto($id)
	{
		return $this->deleteItem($id, 'auto');
	}

	private function model($tipo)
	{
		return $tipo === 'qr' ? PedidoQrcode::query() : PedidoAutoatendimento::query();
	}

	private function base($tipo)
	{
		return $tipo === 'qr' ? '/qrcode' : '/autoatendimento';
	}

	private function lista(Request $request, $tipo)
	{
		$verTodos = $request->get('todos') == '1';
		$q = $this->model($tipo)->orderBy('id', 'desc');
		if (!$verTodos) {
			$q->where(function ($w) {
				$w->where('desativado', 0)->orWhere('desativado', false)->orWhereNull('desativado');
			});
		}
		$pedidos = $q->limit(200)->get();
		$mesas = [];
		try { $mesas = Mesa::all(); } catch (\Throwable $e) {}

		$titulo = $tipo === 'qr' ? 'Pedidos QRCode' : 'Pedidos Autoatendimento';
		return view('pedido.list_modulo')
			->with('pedidos', $pedidos)
			->with('mesas', $mesas)
			->with('tipo', $tipo)
			->with('base', $this->base($tipo))
			->with('verTodos', $verTodos)
			->with('title', $titulo);
	}

	private function ver($id, $tipo)
	{
		$pedido = $this->model($tipo)->where('id', $id)->first();
		if (!$pedido) {
			$pedido = Pedido::withoutGlobalScopes()->find($id);
		}
		if (!$pedido) {
			session()->flash('mensagem_erro', 'Pedido nao encontrado neste modulo.');
			return redirect($this->base($tipo).'/pedidos');
		}

		$produtos = Produto::orderBy('nome')->get();
		$tamanhos = TamanhoPizza::all();
		$pizzas = [];
		foreach ($produtos as $p) {
			try {
				if ($p->delivery) {
					$p->delivery->pizza;
					foreach ($p->delivery->pizza as $pz) {
						$pz->tamanho;
					}
					if (!empty($p->delivery) && !empty($p->delivery->pizza) && sizeof($p->delivery->pizza) > 0) {
						$pizzas[] = $p;
					}
				}
			} catch (\Throwable $e) {}
		}
		$adicionais = ComplementoDelivery::all();
		foreach ($adicionais as $a) {
			try { $a->nome = $a->nome(); } catch (\Throwable $e) {}
		}
		$cfgDel = DeliveryConfig::first();
		$modoImpressao = $cfgDel && (($cfgDel->modo_controle_pedido ?? 'tela') === 'impressao');
		$atalhosCaixa = \App\Models\ConfigCaixa::where('usuario_id', get_id_user())->first();

		return view('pedido.ver')
			->with('pedido', $pedido)
			->with('produtos', $produtos)
			->with('pizzas', $pizzas)
			->with('tamanhos', $tamanhos)
			->with('adicionais', $adicionais)
			->with('modoImpressao', $modoImpressao)
			->with('impressora_nome', $atalhosCaixa->impressora_nome ?? '')
			->with('impressora_modelo', $atalhosCaixa->impressora_modelo ?? 80)
			->with('pedidoJs', true)
			->with('title', ($tipo === 'qr' ? 'QRCode ' : 'Autoatendimento ').($pedido->comanda ?: $id));
	}

	private function desativar($id, $tipo)
	{
		$item = $this->model($tipo)->where('id', $id)->first();
		if (!$item) {
			$item = Pedido::withoutGlobalScopes()->find($id);
		}
		if (!$item) {
			session()->flash('mensagem_erro', 'Pedido nao encontrado.');
			return redirect($this->base($tipo).'/pedidos');
		}
		$item->desativado = true;
		$item->save();
		session()->flash('mensagem_sucesso', 'Pedido desativado.');
		return redirect($this->base($tipo).'/pedidos');
	}

	private function deleteItem($id, $tipo)
	{
		$item = null;
		if ($tipo === 'qr') {
			$item = ItemPedidoQrcode::find($id);
		} else {
			$item = ItemPedidoAutoatendimento::find($id);
		}
		if (!$item) {
			$item = ItemPedido::find($id);
		}
		if (!$item) {
			session()->flash('mensagem_erro', 'Item nao encontrado.');
			return redirect($this->base($tipo).'/pedidos');
		}
		$pedidoId = $item->pedido_id;
		try {
			\App\Models\PedidoDelete::create([
				'pedido_id' => $item->pedido_id,
				'produto' => method_exists($item, 'nomeDoProduto') ? $item->nomeDoProduto() : 'Item',
				'quantidade' => $item->quantidade,
				'valor' => $item->valor,
				'data_insercao' => \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i:s')
			]);
		} catch (\Throwable $e) {}
		$item->delete();
		session()->flash('mensagem_sucesso', 'Item removido.');
		return redirect($this->base($tipo).'/ver/'.$pedidoId);
	}
}
