<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PedidoDelivery;
use App\Models\ClienteDelivery;
use Illuminate\Support\Str;

class MercadoPagoDeliveryController extends Controller
{
	private function bootMP(){
		$token = getenv('MERCADOPAGO_ACCESS_TOKEN');
		if(empty($token)){
			return false;
		}
		\MercadoPago\SDK::setAccessToken($token);
		return true;
	}

	private function calcTotalPedido(PedidoDelivery $pedido, $desconto = 0, $valorEntrega = 0){
		$total = 0;
		foreach($pedido->itens as $i){
			foreach($i->itensAdicionais as $a){
				$total += $a->adicional->valor * $i->quantidade;
			}
			if(count($i->sabores) > 0){
				$maiorValor = 0;
				$somaValores = 0;
				foreach($i->sabores as $it){
					$v = $it->maiorValor($it->produto->id, $i->tamanho_id);
					$somaValores += $v;
					if($v > $maiorValor) $maiorValor = $v;
				}
				if(getenv('DIVISAO_VALOR_PIZZA') == 1){
					$maiorValor = number_format(($somaValores/sizeof($i->sabores)), 2, '.', '');
				}
				$total += ($maiorValor * $i->quantidade);
			}else{
				$total += ($i->produto->valor * $i->quantidade);
			}
		}
		$total -= (float)$desconto;
		$total += (float)$valorEntrega;
		if($total < 0) $total = 0;
		return round($total, 2);
	}

	/** Cria pagamento PIX e devolve QR Code */
	public function criarPix(Request $request){
		if(!$this->bootMP()){
			return response()->json(['erro' => 'MERCADOPAGO_ACCESS_TOKEN nao configurado no .env'], 400);
		}

		$data = $request->input('data', $request->all());
		$pedido = PedidoDelivery::where('id', $data['pedido_id'] ?? 0)->where('estado', 'nv')->first();
		if(!$pedido){
			return response()->json(['erro' => 'Pedido nao encontrado'], 404);
		}

		$desconto = isset($data['desconto']) ? (float)str_replace(',', '.', $data['desconto']) : 0;
		$valorEntrega = ($data['endereco_id'] ?? 'balcao') != 'balcao' ? (float)($data['valor_entrega'] ?? 0) : 0;
		$total = $this->calcTotalPedido($pedido, $desconto, $valorEntrega);

		$cliente = $pedido->cliente;
		$email = $cliente->email ?? ('cliente'.$cliente->id.'@delivery.local');

		try{
			$payment = new \MercadoPago\Payment();
			$payment->transaction_amount = (float)$total;
			$payment->description = 'Pedido Delivery #'.$pedido->id;
			$payment->payment_method_id = 'pix';
			$payment->external_reference = (string)$pedido->id;
			$payment->payer = [
				'email' => $email,
				'first_name' => $cliente->nome ?? 'Cliente',
				'last_name' => $cliente->sobre_nome ?? 'Delivery',
			];
			$payment->save();

			if($payment->error){
				return response()->json(['erro' => $payment->error], 400);
			}

			$qrCode = null;
			$qrBase64 = null;
			$copiaCola = null;
			if(isset($payment->point_of_interaction) && isset($payment->point_of_interaction->transaction_data)){
				$td = $payment->point_of_interaction->transaction_data;
				$qrCode = $td->qr_code ?? null;
				$qrBase64 = $td->qr_code_base64 ?? null;
				$copiaCola = $qrCode;
			}

			$pedido->forma_pagamento = 'pix';
			$pedido->valor_total = $total;
			$pedido->desconto = $desconto;
			$pedido->troco_para = 0;
			$pedido->telefone = $data['telefone'] ?? $pedido->telefone;
			$pedido->observacao = isset($data['observacao']) ? substr($data['observacao'], 0, 50) : $pedido->observacao;
			$pedido->endereco_id = (($data['endereco_id'] ?? 'balcao') == 'balcao') ? null : $data['endereco_id'];
			$pedido->mp_payment_id = (string)$payment->id;
			$pedido->mp_status = $payment->status;
			// data_registro so apos pagamento aprovado — evita aparecer no PDV antes de pagar
			if(in_array($payment->status, ['approved', 'authorized'], true)){
				$pedido->data_registro = date('Y-m-d H:i:s');
			} else {
				$pedido->data_registro = null;
			}
			$pedido->save();

			return response()->json([
				'ok' => true,
				'payment_id' => $payment->id,
				'status' => $payment->status,
				'qr_code' => $copiaCola,
				'qr_code_base64' => $qrBase64,
				'pedido_id' => $pedido->id,
				'total' => $total,
			]);
		}catch(\Exception $e){
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	/** Pagamento com cartao (token gerado no frontend) */
	public function criarCartao(Request $request){
		if(!$this->bootMP()){
			return response()->json(['erro' => 'MERCADOPAGO_ACCESS_TOKEN nao configurado no .env'], 400);
		}

		$data = $request->input('data', $request->all());
		$pedido = PedidoDelivery::where('id', $data['pedido_id'] ?? 0)->where('estado', 'nv')->first();
		if(!$pedido){
			return response()->json(['erro' => 'Pedido nao encontrado'], 404);
		}

		$token = $data['token'] ?? $request->token;
		if(empty($token)){
			return response()->json(['erro' => 'Token do cartao ausente'], 400);
		}

		$desconto = isset($data['desconto']) ? (float)str_replace(',', '.', $data['desconto']) : 0;
		$valorEntrega = ($data['endereco_id'] ?? 'balcao') != 'balcao' ? (float)($data['valor_entrega'] ?? 0) : 0;
		$total = $this->calcTotalPedido($pedido, $desconto, $valorEntrega);

		$cliente = $pedido->cliente;
		$email = $cliente->email ?? ('cliente'.$cliente->id.'@delivery.local');

		try{
			$payment = new \MercadoPago\Payment();
			$payment->transaction_amount = (float)$total;
			$payment->token = $token;
			$payment->description = 'Pedido Delivery #'.$pedido->id;
			$payment->installments = (int)($data['installments'] ?? 1);
			$payment->payment_method_id = $data['payment_method_id'] ?? null;
			$payment->external_reference = (string)$pedido->id;
			$payment->payer = [
				'email' => $email,
				'identification' => [
					'type' => $data['doc_type'] ?? 'CPF',
					'number' => preg_replace('/\D/', '', $data['doc_number'] ?? ''),
				],
			];
			$payment->save();

			if($payment->error){
				return response()->json(['erro' => $payment->error], 400);
			}

			$pedido->forma_pagamento = 'cartao';
			$pedido->valor_total = $total;
			$pedido->desconto = $desconto;
			$pedido->troco_para = 0;
			$pedido->telefone = $data['telefone'] ?? $pedido->telefone;
			$pedido->observacao = isset($data['observacao']) ? substr($data['observacao'], 0, 50) : $pedido->observacao;
			$pedido->endereco_id = (($data['endereco_id'] ?? 'balcao') == 'balcao') ? null : $data['endereco_id'];
			$pedido->mp_payment_id = (string)$payment->id;
			$pedido->mp_status = $payment->status;
			$aprovado = in_array($payment->status, ['approved', 'authorized'], true);
			// So libera para a loja/PDV apos pagamento aprovado
			$pedido->data_registro = $aprovado ? date('Y-m-d H:i:s') : null;
			$pedido->save();

			return response()->json([
				'ok' => true,
				'aprovado' => $aprovado,
				'payment_id' => $payment->id,
				'status' => $payment->status,
				'status_detail' => $payment->status_detail,
				'pedido_id' => $pedido->id,
			]);
		}catch(\Exception $e){
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}

	/** Consulta status do pagamento MP */
	public function statusPagamento($paymentId){
		if(!$this->bootMP()){
			return response()->json(['erro' => 'Token MP nao configurado'], 400);
		}
		try{
			$payment = \MercadoPago\Payment::find_by_id($paymentId);
			if(!$payment || !$payment->id){
				return response()->json(['erro' => 'Pagamento nao encontrado'], 404);
			}
			$pedido = PedidoDelivery::where('mp_payment_id', (string)$paymentId)->first();
			if($pedido){
				$pedido->mp_status = $payment->status;
				// Pagamento aprovado: libera pedido para aprovacao da loja (data_registro)
				if(in_array($payment->status, ['approved', 'authorized'], true)){
					if(empty($pedido->data_registro)){
						$pedido->data_registro = date('Y-m-d H:i:s');
					}
					if(empty($pedido->valor_total) || $pedido->valor_total <= 0){
						// mantem valor ja calculado; se zero, nao força
					}
				}
				// continua nv ate a loja aprovar (ap)
				$pedido->save();
			}
			return response()->json([
				'status' => $payment->status,
				'status_detail' => $payment->status_detail,
				'pedido_id' => $pedido ? $pedido->id : null,
			]);
		}catch(\Exception $e){
			return response()->json(['erro' => $e->getMessage()], 500);
		}
	}
}
