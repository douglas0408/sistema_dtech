<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PedidoDelivery;
use App\Models\VendaCaixa;
use NFePHP\DA\NFe\PedidoPrint;
use NFePHP\DA\NFe\Cupom;

/**
 * Impressao termica QZ Tray — ESC/POS raw
 */
class QzPrintController extends Controller
{
    public function pedido($id)
    {
        try {
            $pedido = PedidoDelivery::where('id', $id)->first();
            if (!$pedido) {
                try {
                    $row = \Illuminate\Support\Facades\DB::table('pedido_deliveries')->where('id', $id)->first();
                    if ($row) {
                        $pedido = PedidoDelivery::find($row->id);
                    }
                } catch (\Throwable $e) {}
            }
            if (!$pedido) {
                return response("PEDIDO NAO ENCONTRADO\n", 404)
                    ->header('Content-Type', 'text/plain; charset=utf-8');
            }
            try {
                $pedido->load(['itens.produto.produto', 'cliente', 'endereco']);
            } catch (\Throwable $e) {
                try { $pedido->load(['itens', 'cliente', 'endereco']); } catch (\Throwable $e2) {}
            }
            $ped = new PedidoPrint($pedido);
            $body = $ped->renderEscPos();
            return response($body, 200)
                ->header('Content-Type', 'text/plain; charset=utf-8')
                ->header('Cache-Control', 'no-store');
        } catch (\Throwable $e) {
            return response("\x1B\x40ERRO PEDIDO: " . $e->getMessage() . "\n\n\x1D\x56\x00", 500)
                ->header('Content-Type', 'text/plain; charset=utf-8');
        }
    }

    public function cupom($id)
    {
        try {
            $venda = VendaCaixa::where('id', $id)->first();
            if (!$venda) {
                return response("VENDA NAO ENCONTRADA\n", 404)
                    ->header('Content-Type', 'text/plain; charset=utf-8');
            }
            try {
                $venda->load(['itens.produto']);
            } catch (\Throwable $e) {}

            $public = getenv('SERVIDOR_WEB') ? 'public/' : '';
            $pathLogo = $public . 'imgs/logo.jpg';
            $cupom = new Cupom($venda, $pathLogo);
            $body = $cupom->renderEscPos();
            if ($body === null || $body === '') {
                $body = "\x1B\x40CUPOM VAZIO\n\n\x1D\x56\x00";
            }
            return response($body, 200)
                ->header('Content-Type', 'text/plain; charset=utf-8')
                ->header('Cache-Control', 'no-store');
        } catch (\Throwable $e) {
            return response("\x1B\x40ERRO CUPOM: " . $e->getMessage() . "\n\n\x1D\x56\x00", 500)
                ->header('Content-Type', 'text/plain; charset=utf-8');
        }
    }
}
