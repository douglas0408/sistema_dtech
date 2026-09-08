<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PedidoQrcode;
use App\Models\PedidoAutoatendimento;

class PedidoControleModulosController extends Controller
{
	public function controleQr(Request $request)
	{
		return $this->lista($request, 'qr', false);
	}

	public function controleAuto(Request $request)
	{
		return $this->lista($request, 'auto', false);
	}

	public function relatorioQr(Request $request)
	{
		return $this->lista($request, 'qr', true);
	}

	public function relatorioAuto(Request $request)
	{
		return $this->lista($request, 'auto', true);
	}

	private function lista(Request $request, $tipo, $relatorio)
	{
		$ini = $request->data_inicial;
		$fim = $request->data_final;
		$numero = trim((string) ($request->numero_comanda ?? $request->numero ?? ''));

		$model = $tipo === 'qr' ? PedidoQrcode::query() : PedidoAutoatendimento::query();
		$q = $model->orderBy('id', 'desc');

		$msg = '*Listando os 30 últimos registros deste módulo';
		if (!empty($ini) && !empty($fim)) {
			$q->whereBetween('created_at', [$this->parseDate($ini), $this->parseDate($fim, true)]);
			$msg = '*Listando os resultados do filtro';
		} elseif (!$relatorio) {
			$q->limit(30);
		} else {
			$q->limit(200);
			$msg = '*Últimos 200 registros deste módulo';
		}

		if ($numero !== '') {
			$q->where(function ($w) use ($numero) {
				$w->where('comanda', $numero)
					->orWhere('comanda', 'like', '%'.$numero.'%')
					->orWhere('id', $numero);
			});
		}

		$comandas = $q->get();
		$totalGeral = 0;
		$qtdItens = 0;
		foreach ($comandas as $c) {
			try { $totalGeral += (float) $c->somaItems(); } catch (\Throwable $e) {}
			try { $qtdItens += $c->itens ? count($c->itens) : 0; } catch (\Throwable $e) {}
		}

		$titulo = $tipo === 'qr'
			? ($relatorio ? 'Relatório QRCode' : 'Controle de Pedidos QRCode')
			: ($relatorio ? 'Relatório Autoatendimento' : 'Controle de Autoatendimento');
		$base = $tipo === 'qr' ? '/qrcode' : '/autoatendimento';

		return view('pedido.controle_modulo')
			->with('comandas', $comandas)
			->with('tipo', $tipo)
			->with('relatorio', $relatorio)
			->with('mensagem', $msg)
			->with('title', $titulo)
			->with('data_inicial', $ini)
			->with('data_final', $fim)
			->with('numero_comanda', $numero)
			->with('totalGeral', $totalGeral)
			->with('qtdItens', $qtdItens)
			->with('acaoFiltro', $relatorio ? $base.'/relatorio' : $base.'/controle');
	}

	private function parseDate($date, $plusDay = false)
	{
		$raw = str_replace('/', '-', (string) $date);
		if ($plusDay == false) {
			return date('Y-m-d', strtotime($raw));
		}
		return date('Y-m-d', strtotime('+1 day', strtotime($raw)));
	}
}
