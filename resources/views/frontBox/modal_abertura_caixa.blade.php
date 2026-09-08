{{-- Substitua o bloco #modal1 em frontBox/main.blade.php por este --}}
<div class="modal fade" id="modal1" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-sm" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Abrir caixa</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
			</div>
			<div class="modal-body">
				<label class="abv-lab">Valor de abertura</label>
				<input type="text" id="valor" name="valor" class="form-control" inputmode="decimal" placeholder="100" autocomplete="off">
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button type="button" onclick="abrirCaixa()" class="btn btn-success font-weight-bold">Abrir caixa</button>
			</div>
		</div>
	</div>
</div>
<link rel="stylesheet" href="/css/abertura_caixa.css">
<script src="/js/abertura_caixa_valor.js"></script>
