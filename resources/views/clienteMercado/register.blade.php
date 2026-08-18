@extends('default.layout')
@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

	<div class="container">
		<div class="card card-custom gutter-b example example-compact">
			<div class="col-lg-12">
				<form method="post" action="{{ !empty($cliente) && !empty($cliente->id) ? '/clientesMercado/update' : '/clientesMercado/save' }}" enctype="multipart/form-data">
					@if(!empty($cliente) && !empty($cliente->id))
					<input type="hidden" name="id" value="{{ $cliente->id }}">
					@endif
					<div class="card card-custom gutter-b example example-compact">
						<div class="card-header">
							<h3 class="card-title">{{ !empty($cliente) && !empty($cliente->id) ? 'Editar cliente mercado' : 'Novo cliente mercado' }}</h3>
						</div>
					</div>
					@csrf

					<div class="row">
						<div class="col-xl-2"></div>
						<div class="col-xl-8">
							<div class="kt-section kt-section--first">
								<div class="kt-section__body">

									<div class="row">
										<div class="form-group validated col-sm-4 col-lg-4">
											<label class="col-form-label">Nome</label>
											<div class="">
												<input type="text" class="form-control @if($errors->has('nome')) is-invalid @endif" name="nome" value="{{ old('nome', $cliente->nome ?? '') }}">
												@if($errors->has('nome'))
												<div class="invalid-feedback">
													{{ $errors->first('nome') }}
												</div>
												@endif
											</div>
										</div>
										<div class="form-group validated col-sm-4 col-lg-4">
											<label class="col-form-label">Sobre nome</label>
											<div class="">
												<input type="text" class="form-control @if($errors->has('sobre_nome')) is-invalid @endif" name="sobre_nome" value="{{ old('sobre_nome', $cliente->sobre_nome ?? '') }}">
												@if($errors->has('sobre_nome'))
												<div class="invalid-feedback">
													{{ $errors->first('sobre_nome') }}
												</div>
												@endif
											</div>
										</div>
									</div>

									<div class="row">
										<div class="form-group validated col-sm-4 col-lg-4">
											<label class="col-form-label">Email</label>
											<div class="">
												<input type="email" class="form-control @if($errors->has('email')) is-invalid @endif" name="email" value="{{ old('email', $cliente->email ?? '') }}" placeholder="nome@gmail.com" autocomplete="email">
												@if($errors->has('email'))
												<div class="invalid-feedback">
													{{ $errors->first('email') }}
												</div>
												@endif
											</div>
										</div>

										<div class="form-group validated col-sm-4 col-lg-4">
											<label class="col-form-label">Celular</label>
											<div class="">
												<input type="text" class="form-control @if($errors->has('celular')) is-invalid @endif @if($errors->has('telefone')) is-invalid @endif" name="celular" id="celular" value="{{ old('celular', $cliente->celular ?? $cliente->telefone ?? '') }}" placeholder="(00) 99999-9999" maxlength="15" inputmode="numeric">
												<small class="form-text text-muted">Formato: (DDD) número — ex: (43) 99999-9999</small>
												@if($errors->has('celular'))
												<div class="invalid-feedback">
													{{ $errors->first('celular') }}
												</div>
												@endif
												@if($errors->has('telefone'))
												<div class="invalid-feedback d-block">
													{{ $errors->first('telefone') }}
												</div>
												@endif
											</div>
										</div>
									</div>

									@if(empty($cliente) || empty($cliente->id))
									<div class="row">
										<div class="form-group validated col-sm-4 col-lg-4">
											<label class="col-form-label">Senha inicial (webapp)</label>
											<div class="">
												<input type="text" class="form-control" name="senha" placeholder="Padrão 1234">
											</div>
										</div>
									</div>
									@endif

								</div>
							</div>
						</div>
					</div>
					<div class="card-footer">
						<div class="row">
							<div class="col-xl-2"></div>
							<div class="col-lg-3 col-sm-6 col-md-4">
								<a style="width: 100%" class="btn btn-danger" href="/clientesMercado">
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

<script src="/js/delivery_auth.js"></script>
@endsection
