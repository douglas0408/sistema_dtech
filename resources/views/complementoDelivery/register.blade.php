@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

	<div class="container">
		<div class="card card-custom gutter-b example example-compact">
			<div class="col-lg-12">
				<!--begin::Portlet-->

				<form method="post" action="{{{ isset($complemento) ? '/deliveryComplemento/update': '/deliveryComplemento/save' }}}">
					<input type="hidden" name="id" value="{{{ isset($complemento->id) ? $complemento->id : 0 }}}">

					<div class="card card-custom gutter-b example example-compact">
						<div class="card-header">

							<h3 class="card-title">{{{ isset($complemento) ? "Editar": "Cadastrar" }}} Adicional</h3>
						</div>

					</div>
					@csrf

					<div class="row">
						<div class="col-xl-2"></div>
						<div class="col-xl-8">
							<div class="kt-section kt-section--first">
								<div class="kt-section__body">

									<div class="row">
										<div class="form-group validated col-sm-5 col-lg-5">
											<label class="col-form-label">Nome</label>
											<div class="">
												<input type="text" class="form-control @if($errors->has('nome')) is-invalid @endif" name="nome" value="{{{ isset($complemento) ? $complemento->nome : old('nome') }}}">
												@if($errors->has('nome'))
												<div class="invalid-feedback">
													{{ $errors->first('nome') }}
												</div>
												@endif
											</div>
										</div>

										<div class="form-group validated col-sm-3 col-lg-3">
											<label class="col-form-label">Valor</label>
											<div class="">
												<input type="text" class="form-control @if($errors->has('valor')) is-invalid @endif money" name="valor" value="{{{ isset($complemento) ? $complemento->valor : old('valor') }}}">
												@if($errors->has('valor'))
												<div class="invalid-feedback">
													{{ $errors->first('valor') }}
												</div>
												@endif
											</div>
										</div>

										<div class="form-group validated col-sm-3 col-lg-2">
											<label class="col-form-label">Qtd. mínima</label>
											<div class="">
												<input type="number" min="0" max="99" class="form-control @if($errors->has('quantidade_minima')) is-invalid @endif" name="quantidade_minima" value="@isset($complemento){{ $complemento->quantidade_minima ?? 0 }}@else{{ old('quantidade_minima', 0) }}@endisset">
												@if($errors->has('quantidade_minima'))
												<div class="invalid-feedback">{{ $errors->first('quantidade_minima') }}</div>
												@endif
												<small class="form-text text-muted">0 = opcional</small>
											</div>
										</div>
										<div class="form-group validated col-sm-3 col-lg-2">
											<label class="col-form-label">Qtd. máxima</label>
											<div class="">
												<input type="number" min="1" max="99" class="form-control @if($errors->has('quantidade_maxima')) is-invalid @endif" name="quantidade_maxima" value="@isset($complemento){{ $complemento->quantidade_maxima ?? 10 }}@else{{ old('quantidade_maxima', 10) }}@endisset">
												@if($errors->has('quantidade_maxima'))
												<div class="invalid-feedback">{{ $errors->first('quantidade_maxima') }}</div>
												@endif
												<small class="form-text text-muted">Limite no pedido</small>
											</div>
										</div>
<div class="form-group validated col-sm-4 col-lg-4">
											<label class="col-form-label">Categoria</label>
											<div class="">
												
												<select id="categoria-select" class="custom-select form-control @if($errors->has('categoria_id')) is-invalid @endif" name="categoria_id">
													@foreach($categorias as $c)
													<option


													@if($c->id == old('categoria_id'))
													selected=""
													@endif


													@isset($complemento)
													@if($c->id == $complemento->categoria_id)
													selected=""
													@endif
													@endisset
													value="{{$c->id}}">{{$c->nome}}</option>
													@endforeach
												</select>
												@if($errors->has('categoria_id'))
												<div class="invalid-feedback">
													{{ $errors->first('categoria_id') }}
												</div>
												@endif
											</div>
										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
					<div class="card-footer">

						<div class="row">
							<div class="col-xl-2">

							</div>
							<div class="col-lg-3 col-sm-6 col-md-4">
								<a style="width: 100%" class="btn btn-danger" href="">
									<i class="la la-close"></i>
									<span class="">Cancelar</span>
								</a>
							</div>
							<div class="col-lg-3 col-sm-6 col-md-4">
								<button style="width: 100%" type="submit" class="btn btn-success">
									<i class="la la-check"></i>
									<span class="">Salvar</span>
								</button>
							</div>

						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection