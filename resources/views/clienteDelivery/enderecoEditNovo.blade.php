@extends('default.layout')
@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
<div class="container">
<div class="card card-custom gutter-b example example-compact">
<div class="col-lg-12">

<form method="post" action="/clientesDelivery/updateEndereco" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $endereco->id }}">

    <div class="card card-custom gutter-b example example-compact">
        <div class="card-header">
            <h4 class="card-title">Editar Endereço <strong>#{{ $endereco->id }}</strong></h4>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-2"></div>
        <div class="col-xl-8">
            <div class="kt-section kt-section--first">
                <div class="kt-section__body">

                    {{-- Rua e Número --}}
                    <div class="row">
                        <div class="form-group validated col-sm-8 col-lg-8 col-10">
                            <label class="col-form-label">Rua <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('rua') is-invalid @enderror" 
                                   name="rua" value="{{ $endereco->rua }}">
                            @error('rua')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group validated col-sm-2 col-lg-2 col-2">
                            <label class="col-form-label">Nº <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('numero') is-invalid @enderror" 
                                   name="numero" value="{{ $endereco->numero }}">
                            @error('numero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Bairro e Referência --}}
                    <div class="row">
                        <div class="form-group validated col-sm-5 col-lg-5 col-6">
                            <label class="col-form-label">Bairro <span class="text-danger">*</span></label>

                            @if(isset($config) && $config->usar_bairros)
                                <select class="custom-select form-control" name="bairro_id">
                                    @foreach($bairros as $b)
                                        <option value="{{ $b->id }}" {{ $b->id == $endereco->bairro_id ? 'selected' : '' }}>
                                            {{ $b->nome }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" class="form-control @error('bairro') is-invalid @enderror" 
                                       name="bairro" value="{{ $endereco->bairro }}">
                                @error('bairro')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>

                        <div class="form-group validated col-sm-5 col-lg-5 col-6">
                            <label class="col-form-label">Referência</label>
                            <input type="text" class="form-control @error('referencia') is-invalid @enderror" 
                                   name="referencia" value="{{ $endereco->referencia }}">
                            @error('referencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Latitude e Longitude --}}
                    <div class="row">
                        <div class="form-group validated col-sm-5 col-lg-5 col-6">
                            <label class="col-form-label">Latitude</label>
                            <input type="text" class="form-control @error('latitude') is-invalid @enderror" 
                                   name="latitude" value="{{ $endereco->latitude }}">
                            @error('latitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group validated col-sm-5 col-lg-5 col-6">
                            <label class="col-form-label">Longitude</label>
                            <input type="text" class="form-control @error('longitude') is-invalid @enderror" 
                                   name="longitude" value="{{ $endereco->longitude }}">
                            @error('longitude')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="card-footer">
        <div class="row">
            <div class="col-lg-3 col-sm-6 col-md-4">
                <a href="/clientesDelivery/enderecos/{{ $endereco->cliente_id }}" 
                   class="btn btn-danger" style="width: 100%">
                    <i class="la la-close"></i> Cancelar
                </a>
            </div>
            <div class="col-lg-3 col-sm-6 col-md-4">
                <button type="submit" class="btn btn-success" style="width: 100%">
                    <i class="la la-check"></i> Salvar Alterações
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