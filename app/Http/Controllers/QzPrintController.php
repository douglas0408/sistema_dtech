<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PedidoDelivery;
use App\Models\VendaCaixa;
use NFePHP\DA\NFe\PedidoPrint;
use NFePHP\DA\NFe\Cupom;

/**
 * Impressao termica QZ Tray — ESC/POS raw
 * Endpoints isolados para nao alterar controllers legados.
 */
class QzPrintController extends Controller
{
    public function pedido($id)
    {
        $pedido = PedidoDelivery::where('id', $id)->first();
        if (!$pedido) {
            return response('Pedido nao encontrado', 404)
                ->header('Content-Type', 'text/plain; charset=utf-8');
        }
        try {
            $pedido->load(['itens.produto.produto', 'cliente', 'endereco']);
        } catch (\Throwable $e) {
            try {
                $pedido->load(['itens', 'cliente', 'endereco']);
            } catch (\Throwable $e2) {}
        }

        $ped = new PedidoPrint($pedido);
        $body = $ped->renderEscPos();
        return response($body)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    public function cupom($id)
    {
        $venda = VendaCaixa::where('id', $id)->first();
        if (!$venda) {
            return response('Venda nao encontrada', 404)
                ->header('Content-Type', 'text/plain; charset=utf-8');
        }
        try {
            $venda->load(['itens.produto']);
        } catch (\Throwable $e) {}

        $public = getenv('SERVIDOR_WEB') ? 'public/' : '';
        $pathLogo = $public . 'imgs/logo.jpg';
        $cupom = new Cupom($venda, $pathLogo);
        $body = $cupom->renderEscPos();
        return response($body)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
