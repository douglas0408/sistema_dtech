<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venda;
use App\Models\ItemVenda;
use App\Models\ItemPedido;
use App\Models\VendaCaixa;
use App\Models\ItemVendaCaixa;
use App\Models\Compra;
use App\Models\Estoque;
use App\Models\Produto;
use App\Models\Usuario;
use App\Models\Funcionario;
use App\Models\ContaReceber;
use Dompdf\Dompdf;

class RelatorioController extends Controller
{

	public function __construct(){
		$this->middleware(function ($request, $next) {
			$value = session('user_logged');
			if(!$value){
				return redirect("/login");
			}else{
				if($value['acesso_cliente'] == 0){
					return redirect("/sempermissao");
				}
			}
			return $next($request);
		});
	}

	public function index(){
		$usuarios = Usuario::all();
		$funcionarios = Funcionario::orderBy('nome')->get();
		return view('relatorios/index')
		->with('relatorioJS', true)
		->with('usuarios', $usuarios)
		->with('funcionarios', $funcionarios)
		->with('title', 'Relatórios');
	}

	public function filtroVendas(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$total_resultados = $request->total_resultados;
		$ordem = $request->ordem;

		if($data_inicial && $data_final){
			$data_inicial = $this->parseDate($data_inicial);
			$data_final = $this->parseDate($data_final, true);
		}


		$vendas = Venda
		::select(\DB::raw('DATE_FORMAT(vendas.data_registro, "%d-%m-%Y") as data, sum(vendas.valor_total) as total'))
		->orWhere(function($q) use ($data_inicial, $data_final){
			if($data_inicial && $data_final){
				return $q->whereBetween('vendas.data_registro', [$data_inicial, 
					$data_final]);
			}
		});
		if($request->funcionario_id && \Illuminate\Support\Facades\Schema::hasColumn('vendas', 'funcionario_id')){
			$vendas->where('vendas.funcionario_id', $request->funcionario_id);
		}
		$vendas = $vendas
		->groupBy('data')
		->orderBy($ordem == 'data' ? 'data' : 'total', $ordem == 'data' ? 'desc' : $ordem)

		->limit($total_resultados ?? 1000000)
		->get();


		$vendasCaixa = VendaCaixa
		::select(\DB::raw('DATE_FORMAT(venda_caixas.data_registro, "%d-%m-%Y") as data, sum(venda_caixas.valor_total) as total'))

		->orWhere(function($q) use ($data_inicial, $data_final){
			if($data_inicial && $data_final){
				return $q->whereBetween('venda_caixas.data_registro', [$data_inicial, 
					$data_final]);
			}
		})
		->groupBy('data')
		->orderBy($ordem == 'data' ? 'data' : 'total', $ordem == 'data' ? 'desc' : $ordem)
		->limit($total_resultados ?? 1000000)
		->get();
		if($request->funcionario_id){
			$vendasCaixa = collect();
		}


		// echo $vendasCaixa;
		// die();

		$arr = $this->uneArrayVendas($vendas, $vendasCaixa);

		$porVendedor = [];
		try{
			if(\Illuminate\Support\Facades\Schema::hasColumn('vendas', 'funcionario_id')){
				$qv = Venda::query()
				->leftJoin('funcionarios', 'funcionarios.id', '=', 'vendas.funcionario_id')
				->select(\DB::raw('IFNULL(funcionarios.nome, "Sem vendedor") as vendedor, sum(vendas.valor_total) as total, count(vendas.id) as qtd'));
				if($data_inicial && $data_final){
					$qv->whereBetween('vendas.data_registro', [$data_inicial, $data_final]);
				}
				if($request->funcionario_id){
					$qv->where('vendas.funcionario_id', $request->funcionario_id);
				}
				$porVendedor = $qv->groupBy('funcionarios.id', 'funcionarios.nome')
				->orderBy('total', 'desc')
				->get();
			}
		}catch(\Throwable $e){
			$porVendedor = [];
		}

		
		if($total_resultados){
			$arr = array_slice($arr, 0, $total_resultados);
		}
		usort($arr, function($a, $b) use ($ordem){
			if($ordem == 'asc') return $a['total'] > $b['total'];
			else if($ordem == 'desc') return $a['total'] < $b['total'];
			else return $a['data'] < $b['data'];
		});



		if(sizeof($arr) == 0 && count($porVendedor) == 0){

			session()->flash("mensagem_erro", "Relatório sem registro!");
			return redirect('/relatorios');
		}

		$p = view('relatorios/relatorio_venda')
		->with('ordem', $ordem == 'asc' ? 'Menos' : 'Mais')

		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final)
		->with('vendas', $arr)
		->with('porVendedor', $porVendedor);

		// return $p;

		return $this->emitirRelatorio($request, $p, "relatorio_venda.pdf");
	}

	public function filtroCompras(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$total_resultados = $request->total_resultados;
		$ordem = $request->ordem;

		if($data_final && $data_final){
			$data_inicial = $this->parseDate($data_inicial);
			$data_final = $this->parseDate($data_final, true);
		}

		$compras = Compra
		::select(\DB::raw('DATE_FORMAT(compras.created_at, "%d-%m-%Y") as data, sum(compras.valor) as total,
			count(id) as compras_diarias'))
		// ->join('item_compras', 'item_compras.compra_id', '=', 'item_compras.id')
		->orWhere(function($q) use ($data_inicial, $data_final){
			if($data_final && $data_final){
				return $q->whereBetween('compras.created_at', [$data_inicial, 
					$data_final]);
			}
		})
		->groupBy('data')
		->orderBy('total', $ordem)

		->limit($total_resultados ?? 1000000)
		->get();

		if(sizeof($compras) == 0){

			session()->flash("mensagem_erro", "Relatório sem registro!");
			return redirect('/relatorios');
		}

		$p = view('relatorios/relatorio_compra')
		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final)
		->with('compras', $compras);

		// return $p;

		return $this->emitirRelatorio($request, $p, "relatorio de compras.pdf");
	}

	public function filtroVendaProdutos(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$total_resultados = $request->total_resultados;
		$ordem = $request->ordem;

		if($data_final && $data_final){
			$data_inicial = $this->parseDate($data_inicial);
			$data_final = $this->parseDate($data_final, true);
		}

		$itensVenda = ItemVenda
		::select(\DB::raw('produtos.id as id, produtos.nome as nome, produtos.valor_venda as valor_venda, sum(item_vendas.quantidade) as total, sum(item_vendas.quantidade * item_vendas.valor) as total_dinheiro'))
		->join('produtos', 'produtos.id', '=', 'item_vendas.produto_id')
		->orWhere(function($q) use ($data_inicial, $data_final){
			if($data_final && $data_final){
				return $q->whereBetween('item_vendas.created_at', [$data_inicial, 
					$data_final]);
			}
		})
		->groupBy('produtos.id')
		->orderBy('total', $ordem)

		// ->limit($total_resultados ?? 1000000)
		->get();



		$itensVendaCaixa = ItemVendaCaixa
		::select(\DB::raw('produtos.id as id, produtos.nome as nome, produtos.valor_venda as valor_venda, sum(item_venda_caixas.quantidade) as total, sum(item_venda_caixas.quantidade * item_venda_caixas.valor) as total_dinheiro'))
		->join('produtos', 'produtos.id', '=', 'item_venda_caixas.produto_id')
		->orWhere(function($q) use ($data_inicial, $data_final){
			if($data_final && $data_final){
				return $q->whereBetween('item_venda_caixas.created_at', [$data_inicial, 
					$data_final]);
			}
		})
		->groupBy('produtos.id')
		->orderBy('total', $ordem)

		// ->limit($total_resultados ?? 1000000)
		->get();

		$arr = $this->uneArrayProdutos($itensVenda, $itensVendaCaixa);

		if(sizeof($arr) == 0){

			session()->flash("mensagem_erro", "Relatório sem registro!");
			return redirect('/relatorios');
		}

		if($total_resultados){
			$arr = array_slice($arr, 0, $total_resultados);
		}

		usort($arr, function($a, $b) use ($ordem){
			if($ordem == 'asc') return $a['total'] > $b['total'];
			else return $a['total'] < $b['total'];
		});
		$p = view('relatorios/relatorio_venda_produtos')
		->with('ordem', $ordem == 'asc' ? 'Menos' : 'Mais')
		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final)
		->with('itens', $arr);

		// return $p;	

		return $this->emitirRelatorio($request, $p, "relatorio de produtos.pdf");
	}


	public function filtroVendaClientes(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$total_resultados = $request->total_resultados;
		$ordem = $request->ordem;

		if($data_final && $data_final){
			$data_inicial = $this->parseDate($data_inicial);
			$data_final = $this->parseDate($data_final, true);
		}

		$vendas = Venda
		::select(\DB::raw('clientes.id as id, clientes.razao_social as nome, count(*) as total, sum(valor_total) as total_dinheiro'))
		->join('clientes', 'clientes.id', '=', 'vendas.cliente_id')
		->orWhere(function($q) use ($data_inicial, $data_final){
			if($data_final && $data_final){
				return $q->whereBetween('vendas.data_registro', [$data_inicial, 
					$data_final]);
			}
		})
		->groupBy('clientes.id')
		->orderBy('total', $ordem)

		->limit($total_resultados ?? 1000000)
		->get();

		if(sizeof($vendas) == 0){

			session()->flash("mensagem_erro", "Relatório sem registro!");
			return redirect('/relatorios');
		}


		$p = view('relatorios/relatorio_clientes')
		->with('ordem', $ordem == 'asc' ? 'Menos' : 'Mais')
		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final)
		->with('vendas', $vendas);

		// return $p;



		return $this->emitirRelatorio($request, $p, "relatorio de compras.pdf");
	}

	public function filtroEstoqueMinimo(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$total_resultados = $request->total_resultados;
		$ordem = $request->ordem;
		
		if($data_final && $data_final){
			$data_inicial = $this->parseDate($data_inicial);
			$data_final = $this->parseDate($data_final, true);
		}

		$produtos = Produto::all();
		$arrDesfalque = [];
		foreach($produtos as $p){
			if($p->estoque_minimo > 0){
				$estoque = Estoque::where('produto_id', $p->id)->first();
				$temp = null;
				if($estoque == null){
					$temp = [
						'id' => $p->id,
						'nome' => $p->nome,
						'estoque_minimo' => $p->estoque_minimo,
						'estoque_atual' => 0,
						'total_comprar' => $p->estoque_minimo,
						'valor_compra' => 0
					];
				}else{
					$temp = [
						'id' => $p->id,
						'nome' => $p->nome,
						'estoque_minimo' => $p->estoque_minimo,
						'estoque_atual' => $estoque->quantidade,
						'total_comprar' => $p->estoque_minimo - $estoque->quantidade,
						'valor_compra' => $estoque->valor_compra
					];
				}

				array_push($arrDesfalque, $temp);

			}
		}

		if($total_resultados){
			$arrDesfalque = array_slice($arrDesfalque, 0, $total_resultados);
		}

		// print_r($arrDesfalque);

		$p = view('relatorios/relatorio_estoque_minimo')
		->with('ordem', $ordem == 'asc' ? 'Menos' : 'Mais')
		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final)
		->with('itens', $arrDesfalque);

		// return $p;

		return $this->emitirRelatorio($request, $p, "relatorio de estoque minimo.pdf");
	}

	public function filtroVendaDiaria(Request $request){
		$data = $request->data_inicial;
		$total_resultados = $request->total_resultados;
		$ordem = $request->ordem;

		$data_inicial = null;
		$data_final = null;

		if(strlen($data) == 0){
			session()->flash("mensagem_erro", "Informe o dia para gerar o relatório!");
			return redirect('/relatorios');
		}else{
			$data_inicial = $this->parseDateDay($data);
			$data_final = $this->parseDateDay($data, true);
		}

		$vendas = Venda
		::select(\DB::raw('vendas.id, DATE_FORMAT(vendas.data_registro, "%d-%m-%Y %H:%i") as data, valor_total, desconto'))
		->join('item_vendas', 'item_vendas.venda_id', '=', 'vendas.id')
		->orWhere(function($q) use ($data_inicial, $data_final){
			if($data_final && $data_final){
				return $q->whereBetween('vendas.created_at', [$data_inicial, 
					$data_final]);
			}
		})
		->groupBy('vendas.id')

		->limit($total_resultados ?? 1000000)
		->get();

		$vendasCaixa = VendaCaixa
		::select(\DB::raw('venda_caixas.id, DATE_FORMAT(venda_caixas.data_registro, "%d-%m-%Y %H:%i") as data, valor_total, desconto'))
		->join('item_venda_caixas', 'item_venda_caixas.venda_caixa_id', '=', 'venda_caixas.id')

		->orWhere(function($q) use ($data_inicial, $data_final){
			if($data_final && $data_final){
				return $q->whereBetween('venda_caixas.created_at', [$data_inicial, 
					$data_final]);
			}
		})
		->groupBy('venda_caixas.id')
		->limit($total_resultados ?? 1000000)
		->get();


		$arr = $this->uneArrayVendasDay($vendas, $vendasCaixa);
		if($total_resultados){
			$arr = array_slice($arr, 0, $total_resultados);
		}

		// usort($arr, function($a, $b) use ($ordem){
		// 	if($ordem == 'asc') return $a['total'] > $b['total'];
		// 	else if($ordem == 'desc') return $a['total'] < $b['total'];
		// 	else return $a['data'] < $b['data'];
		// });

		if(sizeof($arr) == 0){

			session()->flash("mensagem_erro", "Relatório sem registro!");
			return redirect('/relatorios');
		}

		$p = view('relatorios/relatorio_diario')
		->with('ordem', $ordem == 'asc' ? 'Menos' : 'Mais')

		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final)
		->with('vendas', $arr);

		// return $p;

		return $this->emitirRelatorio($request, $p, "relatorio de vendas.pdf");
	}

	private function uneArrayVendas($vendas, $vendasCaixa){
		$adicionados = [];
		$arr = [];

		foreach($vendas as $v){

			$temp = [
				'data' => $v->data,
				'total' => $v->total,
				// 'itens' => $v->itens
			];
			array_push($adicionados, $v->data);
			array_push($arr, $temp);
			
		}

		foreach($vendasCaixa as $v){


			if(!in_array($v->data, $adicionados)){


				$temp = [
					'data' => $v->data,
					'total' => $v->total,
					// 'itens' => $v->itens
				];
				array_push($adicionados, $v->data);
				array_push($arr, $temp);
			}else{
				for($aux = 0; $aux < count($arr); $aux++){
					if($arr[$aux]['data'] == $v->data){
						$arr[$aux]['total'] += $v->total;
						// $arr[$aux]['itens'] += $i->itens;
					}
				}
			}

		}
		return $arr;
	}

	private function uneArrayVendasDay($vendas, $vendasCaixa){
		$adicionados = [];
		$arr = [];

		foreach($vendas as $v){

			$temp = [
				'id' => $v->id,
				'data' => $v->data,
				'total' => $v->valor_total,
				'itens' => $v->itens,
				'desconto' => $v->desconto
			];
			array_push($adicionados, $v->data);
			array_push($arr, $temp);
			
		}

		foreach($vendasCaixa as $v){

			$temp = [
				'id' => $v->id,
				'data' => $v->data,
				'total' => $v->valor_total,
				'itens' => $v->itens,
				'desconto' => $v->desconto
			];

			array_push($adicionados, $v->data);
			array_push($arr, $temp);
			
		}
		return $arr;
	}

	private function uneArrayProdutos($itemVenda, $itemVendasCaixa){
		$adicionados = [];
		$arr = [];

		foreach($itemVenda as $i){

			$temp = [
				'id' => $i->id,
				'nome' => $i->nome,
				'valor_venda' => $i->valor_venda,
				'total' => $i->total,
				'total_dinheiro' => $i->total_dinheiro,
			];
			array_push($adicionados, $i->id);
			array_push($arr, $temp);
			
		}

		foreach($itemVendasCaixa as $i){
			if(!in_array($i->id, $adicionados)){
				$temp = [
					'id' => $i->id,
					'nome' => $i->nome,
					'valor_venda' => $i->valor_venda,
					'total' => $i->total,
					'total_dinheiro' => $i->total_dinheiro,
				];
				array_push($adicionados, $i->id);
				array_push($arr, $temp);
			}else{
				for($aux = 0; $aux < count($arr); $aux++){
					if($arr[$aux]['id'] == $i->id){
						$arr[$aux]['total'] += $i->total;
						$arr[$aux]['total_dinheiro'] += $i->total;
					}
				}
			}
		}

		return $arr;
	}

	private static function parseDate($date, $plusDay = false){
		if($plusDay == false)
			return date('Y-m-d', strtotime(str_replace("/", "-", $date)));
		else
			return date('Y-m-d', strtotime("+1 day",strtotime(str_replace("/", "-", $date))));
	}

	private static function parseDateDay($date, $plusDay = false){
		if($plusDay == false)
			return date('Y-m-d', strtotime(str_replace("/", "-", $date))) . " 00:00";
		else
			return date('Y-m-d', strtotime(str_replace("/", "-", $date))) . " 23:59";

	}



	public function filtroLucro(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$tipo = $request->tipo;

		if($tipo == 'detalhado'){
			if(!$data_inicial){
				session()->flash("mensagem_erro", "Informe a data para gerar o relatório!");
				return redirect('/relatorios');
			}

			$data_inicial = $this->parseDate($data_inicial);
			$data_final = $this->parseDate($data_inicial, true);

			$vendas = Venda
			::whereBetween('vendas.created_at', [$data_inicial, 
				$data_final])
			->groupBy('created_at')
			->get();

			$vendasCaixa = VendaCaixa
			::whereBetween('venda_caixas.created_at', [$data_inicial, 
				$data_final])
			->groupBy('created_at')
			->get();


			$arr = [];
			foreach($vendas as $v){
				$total = $v->valor_total;
				$somaValorCompra = 0;
				foreach($v->itens as $i){
				//pega valor de compra
					$vCompra = 0;
					$vCompra = $i->produto->valor_compra;
					if(!$vCompra == 0){
						$estoque = Estoque::ultimoValorCompra($i->produto_id);

						if($estoque != null){
							$vCompra = $estoque->valor_compra;
						}
					}

					$somaValorCompra = $i->quantidade * $vCompra;
				}

				$lucro = $total - $somaValorCompra;
				if($somaValorCompra == 0){
					$somaValorCompra = 1;
				}

				$temp = [
					'valor_venda' => $total,
					'valor_compra' => $somaValorCompra,
					'lucro' => $lucro,
					'lucro_percentual' => 
					number_format((($somaValorCompra - $total)/$somaValorCompra*100)*-1, 2),
					'local' => 'NF-e',
					'cliente' => $v->cliente->razao_social,
					'horario' => \Carbon\Carbon::parse($v->created_at)->format('H:i')
				];
				array_push($arr, $temp);
			}

			foreach($vendasCaixa as $v){
				$total = $v->valor_total;
				$somaValorCompra = 0;
				foreach($v->itens as $i){
				//pega valor de compra
					$vCompra = 0;
					$vCompra = $i->produto->valor_compra;
					if(!$vCompra == 0){
						$estoque = Estoque::ultimoValorCompra($i->produto_id);

						if($estoque != null){
							$vCompra = $estoque->valor_compra;
						}
					}

					$somaValorCompra = $i->quantidade * $vCompra;
				}

				$lucro = $total - $somaValorCompra;

				if($somaValorCompra == 0){
					$somaValorCompra = 1;
				}

				$temp = [
					'valor_venda' => $total,
					'valor_compra' => $somaValorCompra,
					'lucro' => $lucro,
					'lucro_percentual' => 
					number_format((($somaValorCompra - $total)/$somaValorCompra*100)*-1, 2),
					'local' => 'PDV',
					'cliente' => $v->cliente ? $v->cliente->razao_social : 'Cliente padrão',
					'horario' => \Carbon\Carbon::parse($v->created_at)->format('H:i')
				];
				array_push($arr, $temp);

			}

			if(sizeof($arr) == 0){

				session()->flash("mensagem_erro", "Relatório sem registro!");
				return redirect('/relatorios');
			}


			$p = view('relatorios/lucro_detalhado')
			->with('data_inicial', $request->data_inicial)
			->with('lucros', $arr);

			// return $p;

			return $this->emitirRelatorio($request, $p, "relatorio de lucro detalhado.pdf");



		}else{

			if($data_final && $data_final){
				$data_inicial = $this->parseDate($data_inicial);
				$data_final = $this->parseDate($data_final, true);
			}
			if(!$data_inicial || !$data_final){
				session()->flash("mensagem_erro", "Informe o periodo corretamente para gerar o relatório!");
				return redirect('/relatorios');

				$vendas = Venda
				::whereBetween('vendas.created_at', [$data_inicial, 
					$data_final])
				->groupBy('created_at')
				->get();
			}

			$vendas = Venda
			::whereBetween('vendas.created_at', [$data_inicial, 
				$data_final])
			->groupBy('created_at')
			->get();

			$vendasCaixa = VendaCaixa
			::whereBetween('venda_caixas.created_at', [$data_inicial, 
				$data_final])
			->groupBy('created_at')
			->get();


			$tempVenda = [];
			foreach($vendas as $v){
				$total = $v->valor_total;
				$somaValorCompra = 0;
				foreach($v->itens as $i){
				//pega valor de compra
					$vCompra = 0;
					$vCompra = $i->produto->valor_compra;
					if(!$vCompra == 0){
						$estoque = Estoque::ultimoValorCompra($i->produto_id);

						if($estoque != null){
							$vCompra = $estoque->valor_compra;
						}
					}

					$somaValorCompra = $i->quantidade * $vCompra;
				}

				$lucro = $total - $somaValorCompra;

				if(!isset($tempVenda[\Carbon\Carbon::parse($v->created_at)->format('d/m/Y')])){
					$tempVenda[\Carbon\Carbon::parse($v->created_at)->format('d/m/Y')] = $lucro;
				}else{
					$tempVenda[\Carbon\Carbon::parse($v->created_at)->format('d/m/Y')] += $lucro;
				}

			}

			$tempCaixa = [];
			foreach($vendasCaixa as $v){
				$total = $v->valor_total;
				$somaValorCompra = 0;
				foreach($v->itens as $i){
				//pega valor de compra
					$vCompra = 0;
					$vCompra = $i->produto->valor_compra;
					if(!$vCompra == 0){
						$estoque = Estoque::ultimoValorCompra($i->produto_id);

						if($estoque != null){
							$vCompra = $estoque->valor_compra;
						}
					}

					$somaValorCompra = $i->quantidade * $vCompra;
				}

				$lucro = $total - $somaValorCompra;

				if(!isset($tempCaixa[\Carbon\Carbon::parse($v->created_at)->format('d/m/Y')])){
					$tempCaixa[\Carbon\Carbon::parse($v->created_at)->format('d/m/Y')] = $lucro;
				}else{
					$tempCaixa[\Carbon\Carbon::parse($v->created_at)->format('d/m/Y')] += $lucro;
				}

			}

			// print_r($tempVenda);
			// print_r($tempCaixa);

			$arr = $this->criarArrayDeDatas($data_inicial, $data_final, $tempVenda, $tempCaixa);


			$p = view('relatorios/lucro')
			->with('data_inicial', $request->data_inicial)
			->with('data_final', $request->data_final)
			->with('lucros', $arr);

			// return $p;

			return $this->emitirRelatorio($request, $p, "relatorio de lucro.pdf");
		}
	}

	private function gerarLucroDetalhado(){

	}

	private function criarArrayDeDatas($inicio, $fim, $tempVenda, $tempCaixa){
		$diferenca = strtotime($fim) - strtotime($inicio);
		$dias = floor($diferenca / (60 * 60 * 24));
		$global = [];
		$dataAtual = $inicio;
		for($aux = 0; $aux < $dias+1; $aux++){
			// echo \Carbon\Carbon::parse($dataAtual)->format('d/m/Y');

			
			$rs['data'] = $this->parseViewData($dataAtual);
			if(isset($tempCaixa[\Carbon\Carbon::parse($dataAtual)->format('d/m/Y')])){
				$rs['valor_caixa'] = $tempCaixa[\Carbon\Carbon::parse($dataAtual)->format('d/m/Y')];
			}else{
				$rs['valor_caixa'] = 0;
			}
			if(isset($tempVenda[\Carbon\Carbon::parse($dataAtual)->format('d/m/Y')])){
				$rs['valor'] = $tempVenda[\Carbon\Carbon::parse($dataAtual)->format('d/m/Y')];
			}else{
				$rs['valor'] = 0;
			}

			array_push($global, $rs);


			$dataAtual = date('Y-m-d', strtotime($dataAtual. '+1day'));
		}


		return $global;
	}

	private function parseViewData($date){
		return date('d/m/Y', strtotime(str_replace("/", "-", $date)));
	}


	public function cobrancaPendente(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$usuario = $request->usuario;
		
		if($data_final && $data_final){
			$data_inicial = $this->parseDate($data_inicial);
			$data_final = $this->parseDate($data_final, true);
		}

		$contas = ContaReceber::
		whereBetween('data_vencimento', [$data_inicial, 
			$data_final])
		->where('status', false);

		if($usuario != 'todos'){
			$contas->where('usuario_id', $usuario);
		}

		$contas = $contas->get();

		// print_r($arrDesfalque);
		if($usuario != 'todos'){
			$usuario = Usuario::find($usuario)->first()->nome;
		}

		$p = view('relatorios/relatorio_cobranca_pedente')
		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final)
		->with('usuario', $usuario)
		->with('contas', $contas);

		// return $p;

		return $this->emitirRelatorio($request, $p, "relatorio de estoque minimo.pdf");
	}

	public function estoqueProduto(Request $request){
		$ordem = $request->ordem;
		$total_resultados = $request->total_resultados;

		$produtos = Produto
		::select(\DB::raw('produtos.id, produtos.nome, produtos.unidade_venda, estoques.quantidade'))
		->join('estoques', 'produtos.id', '=', 'estoques.produto_id')
		->limit($total_resultados ?? 1000000)
		->orderBy('produtos.nome');
		if($ordem == 'qtd'){
		// ->orderBy('total', $ordem)
			$produtos = $produtos->orderBy('estoques.quantidade', 'desc');
		}

		$produtos = $produtos->get();

		// echo $produtos;
		// die();


		$p = view('relatorios/relatorio_estoque')
		->with('ordem', $ordem == 'asc' ? 'Menos' : 'Mais')
		->with('produtos', $produtos);

		// return $p;

		return $this->emitirRelatorio($request, $p, "relatorio de estoque.pdf");
	}

	public function relatorioAtendimento(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$usuario = $request->usuario;
		
		if($data_final && $data_final){
			$data_inicial = $this->parseDate($data_inicial);
			$data_final = $this->parseDate($data_final, true);
		}

		$itens = ItemPedido::
		select('item_pedidos.*');

		if($data_final && $data_final){
			$itens->whereBetween('item_pedidos.created_at', [$data_inicial, 
			$data_final]);
		}
		

		if($usuario != 'todos'){
			$itens->where('usuario_id', $usuario);
		}

		$itens = $itens->get();

		if($usuario != 'todos'){
			$usuario = Usuario::find($usuario)->first()->nome;
		}

		$p = view('relatorios/relatorio_atendimento')
		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final)
		->with('usuario', $usuario)
		->with('title', 'Relatório de atendimento')
		->with('itens', $itens);

		return $this->emitirRelatorio($request, $p, 'relatorio_atendimento.pdf');
	}

	public function filtroVendasVendedor(Request $request){
		$data_inicial = $request->data_inicial;
		$data_final = $request->data_final;
		$funcionarioId = (int)$request->funcionario_id;
		$di = ($data_inicial && $data_final) ? $this->parseDate($data_inicial) : null;
		$df = ($data_inicial && $data_final) ? $this->parseDate($data_final, true) : null;

		$colData = \Illuminate\Support\Facades\Schema::hasColumn('vendas', 'data_registro') ? 'data_registro' : 'created_at';
		$temFuncionario = \Illuminate\Support\Facades\Schema::hasColumn('vendas', 'funcionario_id');

		$q = Venda::with(['cliente', 'itens.produto'])->orderBy($colData);
		if($di && $df){
			$q->whereBetween($colData, [$di, $df]);
		}
		$q->where(function($w){
			$w->whereNull('estado')->orWhere('estado', '!=', 'CANCELADO');
		});
		$vendas = $q->get();

		$funcs = Funcionario::orderBy('nome')->get();
		$porId = [];
		$porUsuario = [];
		foreach($funcs as $f){
			$porId[$f->id] = $f;
			if($f->usuario_id) $porUsuario[$f->usuario_id] = $f;
		}

		$tipos = Venda::tiposPagamento();
		$formas = [
			'a_vista' => 'A vista',
			'30_dias' => '30 dias',
			'personalizado' => 'Personalizado',
			'conta_crediario' => 'Conta crediario'
		];

		$grupos = [];
		foreach($vendas as $v){
			$fid = 0;
			if($temFuncionario){
				try{ $fid = (int)($v->funcionario_id ?? 0); }catch(\Throwable $e){}
			}
			if($fid < 1 && isset($porUsuario[$v->usuario_id])){
				$fid = (int)$porUsuario[$v->usuario_id]->id;
			}
			if($funcionarioId > 0 && $fid !== $funcionarioId) continue;

			$nome = ($fid > 0 && isset($porId[$fid])) ? $porId[$fid]->nome : 'Sem vendedor';
			if(!isset($grupos[$nome])){
				$grupos[$nome] = [
					'nome' => $nome,
					'vendas' => [],
					'bruto' => 0,
					'desconto' => 0,
					'liquido' => 0,
					'comissao' => 0,
					'qtd' => 0
				];
			}

			$bruto = (float)$v->valor_total;
			$desconto = (float)$v->desconto;
			$liquido = $bruto - $desconto;
			if($liquido < 0) $liquido = 0;
			$comissao = 0;
			try{
				$c = \App\Models\ComissaoVenda::where('venda_id', $v->id)->where('tabela', 'vendas')->first();
				if($c) $comissao = (float)$c->valor;
			}catch(\Throwable $e){}

			$tipoNome = isset($tipos[$v->tipo_pagamento]) ? $tipos[$v->tipo_pagamento] : ($v->tipo_pagamento ?: '--');
			$formaNome = isset($formas[$v->forma_pagamento]) ? $formas[$v->forma_pagamento] : ($v->forma_pagamento ?: '--');
			$itensTxt = [];
			foreach($v->itens as $it){
				$pn = ($it->produto->nome ?? 'Item');
				$itensTxt[] = $pn.' x '.number_format((float)$it->quantidade, 2, ',', '.');
			}

			$grupos[$nome]['vendas'][] = [
				'id' => $v->id,
				'data' => $v->$colData ? \Carbon\Carbon::parse($v->$colData)->format('d/m/Y H:i') : '',
				'cliente' => $v->cliente->razao_social ?? '--',
				'pagamento' => $tipoNome.' / '.$formaNome,
				'itens' => implode('; ', $itensTxt),
				'bruto' => $bruto,
				'desconto' => $desconto,
				'liquido' => $liquido,
				'comissao' => $comissao
			];
			$grupos[$nome]['bruto'] += $bruto;
			$grupos[$nome]['desconto'] += $desconto;
			$grupos[$nome]['liquido'] += $liquido;
			$grupos[$nome]['comissao'] += $comissao;
			$grupos[$nome]['qtd']++;
		}

		ksort($grupos);
		if(count($grupos) == 0){
			session()->flash("mensagem_erro", "Relatório sem registro!");
			return redirect('/relatorios');
		}

		$p = view('relatorios/relatorio_vendas_vendedor')
		->with('grupos', $grupos)
		->with('data_inicial', $request->data_inicial)
		->with('data_final', $request->data_final);

		return $this->emitirRelatorio($request, $p, 'vendas_por_vendedor.pdf');
	}

	private function nomeData($d){
		$d = trim((string)$d);
		if($d === '') return '';
		$d = str_replace('/', '-', $d);
		$ts = strtotime($d);
		return $ts ? date('Y-m-d', $ts) : preg_replace('/[^0-9\-]/', '', $d);
	}

	protected function emitirRelatorio(Request $request, $html, $arquivo = 'relatorio.pdf'){
		if(is_object($html) && method_exists($html, 'render')){
			$html = $html->render();
		}
		$html = (string)$html;
		if(stripos($html, '<body') !== false){
			$html = preg_replace('/^.*<body[^>]*>/is', '', $html);
			$html = preg_replace('/<\/body>.*$/is', '', $html);
		}
		$html = preg_replace('/<link[^>]*>/i', '', $html);
		$html = preg_replace('/<!DOCTYPE[^>]*>/i', '', $html);
		$saida = strtolower(trim((string)$request->input('saida', 'a4')));
		if($saida === '') $saida = 'a4';
		$d1 = $this->nomeData($request->input('data_inicial'));
		$d2 = $this->nomeData($request->input('data_final'));
		$base = pathinfo($arquivo, PATHINFO_FILENAME);
		$base = preg_replace('/[^A-Za-z0-9_\- ]+/', '', str_replace(['.pdf'], '', $base));
		$base = trim($base) !== '' ? $base : 'Relatorio';
		$periodo = $d1;
		if($d2 && $d2 !== $d1) $periodo .= '_a_'.$d2;
		if($periodo === '') $periodo = date('Y-m-d');
		$nomePdf = $base.'_'.$periodo.'.pdf';
		if($saida === 'pdf'){
			$domPdf = new Dompdf(["enable_remote" => true]);
			$domPdf->loadHtml($html);
			$domPdf->setPaper("A4");
			$domPdf->render();
			return $domPdf->stream($nomePdf, ['Attachment' => true]);
		}
		$titulo = ucwords(str_replace(['_', '-'], ' ', $base));
		if($d1 || $d2){
			$titulo .= ' — '.($d1 ?: '').(($d2 && $d2 !== $d1) ? ' a '.$d2 : '');
		}
		$qzConfig = null;
		try{
			$uid = function_exists('get_id_user') ? get_id_user() : 0;
			if(class_exists('\App\Models\ConfigCaixa')){
				$qzConfig = \App\Models\ConfigCaixa::where('usuario_id', $uid)->first();
			}
		}catch(\Throwable $e){}
		$mm = (int)$request->input('mm', $qzConfig ? (int)($qzConfig->impressora_modelo ?? 80) : 80);
		if($mm < 50) $mm = 58;
		$cols = $mm >= 70 ? 48 : 32;
		if($saida === 'qzraw'){
			$body = $this->relatorioEscPos($html, $titulo, $cols);
			return response($body)->header('Content-Type', 'text/plain; charset=ISO-8859-1');
		}
		return view('relatorios/saida_a4')
			->with('html', $html)
			->with('titulo', $titulo)
			->with('title', $titulo)
			->with('qzImpressora', $qzConfig ? ($qzConfig->impressora_nome ?? '') : '')
			->with('qzPapel', $qzConfig ? (int)($qzConfig->impressora_modelo ?? 80) : 80);
	}

	private function relatorioEscPos($html, $titulo, $cols){
		$cols = (int)$cols;
		if($cols < 24) $cols = 32;
		$html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', (string)$html);
		$html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html);
		$html = preg_replace('/<canvas\b[^>]*>.*?<\/canvas>/is', '', $html);
		$linhas = [];
		$tit = $this->relAscii($titulo ?: 'RELATORIO');
		$linhas[] = $this->relCenter($tit, $cols);
		if(preg_match('/<h4[^>]*>(.*?)<\/h4>/is', $html, $hm)){
			$linhas[] = $this->relAscii(html_entity_decode(strip_tags($hm[1]), ENT_QUOTES, 'UTF-8'));
		}
		$linhas[] = str_repeat('-', $cols);
		$totalGeral = 0;
		$qtdLinhas = 0;
		if(preg_match_all('/<tr[^>]*>(.*?)<\/tr>/is', $html, $rows)){
			foreach($rows[1] as $rowHtml){
				if(!preg_match_all('/<t[dh][^>]*>(.*?)<\/t[dh]>/is', $rowHtml, $cells)){
					continue;
				}
				$vals = [];
				foreach($cells[1] as $c){
					$c = html_entity_decode(strip_tags($c), ENT_QUOTES, 'UTF-8');
					$c = $this->relAscii($c);
					$c = trim(preg_replace('/\s+/', ' ', $c));
					if($c !== '') $vals[] = $c;
				}
				if(!$vals) continue;
				if(!(count($vals) === 1 && in_array($vals[0], ['DATA','TOTAL','QTD','STATUS'], true))){
					$ultimo = preg_replace('/[^0-9,.\-]/', '', end($vals));
					$ultimo = str_replace('.', '', $ultimo);
					$ultimo = str_replace(',', '.', $ultimo);
					if(is_numeric($ultimo)){
						$totalGeral += (float)$ultimo;
						$qtdLinhas++;
					}
				}
				$linhas[] = $this->relCols($vals, $cols);
			}
		}
		$linhas[] = str_repeat('-', $cols);
		if($qtdLinhas > 0){
			$linhas[] = $this->relCols(['TOTAL GERAL', number_format($totalGeral, 2, ',', '.')], $cols);
			$linhas[] = $this->relCols(['ITENS', (string)$qtdLinhas], $cols);
		}
		$linhas[] = $this->relCenter('FIM DO RELATORIO', $cols);
		$ESC = "\x1B";
		$GS = "\x1D";
		$out = $ESC.'@';
		$out .= $ESC."a\x00";
		$out .= $ESC."!\x00";
		$out .= implode("\n", $linhas);
		$out .= "\n\n\n";
		$out .= $GS.'V'.chr(65).chr(6);
		return $out;
	}

	private function relAscii($s){
		$s = (string)$s;
		$map = [
			'Á'=>'A','À'=>'A','Ã'=>'A','Â'=>'A','Ä'=>'A',
			'É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E',
			'Í'=>'I','Ì'=>'I','Î'=>'I','Ï'=>'I',
			'Ó'=>'O','Ò'=>'O','Õ'=>'O','Ô'=>'O','Ö'=>'O',
			'Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U',
			'Ç'=>'C','Ñ'=>'N',
			'á'=>'A','à'=>'A','ã'=>'A','â'=>'A','ä'=>'A',
			'é'=>'E','è'=>'E','ê'=>'E','ë'=>'E',
			'í'=>'I','ì'=>'I','î'=>'I','ï'=>'I',
			'ó'=>'O','ò'=>'O','õ'=>'O','ô'=>'O','ö'=>'O',
			'ú'=>'U','ù'=>'U','û'=>'U','ü'=>'U',
			'ç'=>'C','ñ'=>'N','º'=>'O','ª'=>'A',
		];
		$s = strtr($s, $map);
		$s = strtoupper($s);
		$s = preg_replace('/[^\x20-\x7E\n\-]/', '', $s);
		return trim($s);
	}

	private function relCenter($s, $cols){
		$s = trim($s);
		if(strlen($s) >= $cols) return substr($s, 0, $cols);
		$pad = (int)floor(($cols - strlen($s)) / 2);
		return str_repeat(' ', $pad).$s;
	}

	private function relWrap($s, $cols){
		$s = trim($s);
		if($s === '') return [];
		$out = [];
		while(strlen($s) > $cols){
			$out[] = substr($s, 0, $cols);
			$s = ltrim(substr($s, $cols));
		}
		if($s !== '') $out[] = $s;
		return $out;
	}

	private function relCols($vals, $cols){
		$n = count($vals);
		if($n === 1){
			return implode("\n", $this->relWrap($vals[0], $cols));
		}
		$right = array_pop($vals);
		$left = implode(' ', $vals);
		$rw = 12;
		if($rw > $cols - 10) $rw = (int)floor($cols * 0.35);
		$lw = $cols - $rw - 1;
		if($lw < 8) $lw = (int)floor($cols * 0.6);
		$left = strlen($left) > $lw ? substr($left, 0, $lw) : str_pad($left, $lw, ' ');
		$right = strlen($right) > $rw ? substr($right, 0, $rw) : str_pad($right, $rw, ' ', STR_PAD_LEFT);
		return $left.' '.$right;
	}
}
