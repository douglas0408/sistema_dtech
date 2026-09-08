@extends('default.layout')
@section('content')
<style>
.fx-wrap{padding:4px 0 20px;}
.fx-head{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;margin-bottom:14px;}
.fx-head h3{margin:0;font-size:18px;font-weight:900;color:#1B1D29;}
.fx-table-wrap{background:#fff;border:1.5px solid #E4E8F0;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(27,29,41,.04);}
.fx-table{width:100%;border-collapse:collapse;}
.fx-table th{background:#F8F9FC;font-size:11px;text-transform:uppercase;color:#7E8299;padding:12px 10px;text-align:left;font-weight:800;border-bottom:1px solid #E4E8F0;}
.fx-table td{padding:12px 10px;border-bottom:1px solid #F1F3F8;font-size:13px;color:#1B1D29;}
.fx-table tr:hover td{background:#F8FBFF;}
.fx-val{font-weight:900;color:#0BB783;}
.fx-btn{display:inline-flex;align-items:center;gap:5px;border-radius:10px;padding:8px 12px;font-size:12px;font-weight:800;background:#3699FF;color:#fff;text-decoration:none;}
.fx-btn:hover{color:#fff;opacity:.92;text-decoration:none;}
.fx-empty{text-align:center;padding:36px;color:#7E8299;font-weight:700;}
</style>

<div class="card card-custom gutter-b">
	<div class="card-body fx-wrap">
		<div class="fx-head">
			<h3><i class="la la-archive text-warning"></i> Caixas fechados</h3>
			<a href="/frenteCaixa/list" class="btn btn-light-primary font-weight-bold" style="border-radius:10px;">
				<i class="la la-list"></i> Lista de vendas
			</a>
		</div>

		<div class="fx-table-wrap">
			<div style="overflow-x:auto;">
				<table class="fx-table">
					<thead>
						<tr>
							<th>#</th>
							<th>Abertura</th>
							<th>Finalização</th>
							<th>Total</th>
							<th>Ações</th>
						</tr>
					</thead>
					<tbody>
						@forelse($fechamentos as $f)
						<tr>
							<td><strong>{{ $f['id'] }}</strong></td>
							<td>{{ $f['inicio'] }}</td>
							<td>{{ $f['fim'] }}</td>
							<td class="fx-val">R$ {{ number_format($f['total'], 2, ',', '.') }}</td>
							<td>
								<a class="fx-btn" href="/frenteCaixa/listaFechamento/{{ $f['id'] }}">
									<i class="la la-eye"></i> Detalhes / Imprimir
								</a>
							</td>
						</tr>
						@empty
						<tr><td colspan="5" class="fx-empty">Nenhum caixa fechado encontrado.</td></tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
@endsection
