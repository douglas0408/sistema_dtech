@extends('default.layout')
@section('content')
<div class="card card-custom gutter-b">
    <div class="card-body">
        <div class="" id="kt_user_profile_aside" style="margin-left: 10px; margin-right: 10px;">

            <h4>Adicionar Endereço para: <strong>{{ $cliente->nome }} {{ $cliente->sobre_nome }}</strong></h4>
            <hr>

            <form method="post" action="/clientesDelivery/enderecosStore">
                @csrf

                <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">

                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-group">
                            <label>Rua <span class="text-danger">*</span></label>
                            <input type="text" name="rua" class="form-control" placeholder="Ex: Rua das Flores" required>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="form-group">
                            <label>Número <span class="text-danger">*</span></label>
                            <input type="text" name="numero" class="form-control" placeholder="Ex: 123" required>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-12">
                        <div class="form-group">
                            <label>Bairro <span class="text-danger">*</span></label>
                            <select name="bairro_id" class="form-control" required>
                                <option value="">Selecione o bairro</option>
                                @foreach($bairros as $b)
                                    <option value="{{ $b->id }}">{{ $b->nome }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" name="bairro" id="bairro_nome">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="form-group">
                            <label>Referência</label>
                            <input type="text" name="referencia" class="form-control" placeholder="Ex: Próximo ao mercado">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-group">
                            <label>Latitude</label>
                            <input type="text" name="latitude" class="form-control" placeholder="Ex: -27.123456">
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="form-group">
                            <label>Longitude</label>
                            <input type="text" name="longitude" class="form-control" placeholder="Ex: -48.654321">
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-lg-12">
                        <button type="submit" class="btn btn-success font-weight-bold">
                            <i class="la la-check"></i> SALVAR ENDEREÇO
                        </button>

                        <a href="/clientesDelivery/enderecos/{{ $cliente->id }}" class="btn btn-secondary font-weight-bold ml-2">
                            <i class="la la-arrow-left"></i> VOLTAR
                        </a>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('select[name="bairro_id"]').on('change', function() {
        var bairroNome = $(this).find('option:selected').text();
        $('#bairro_nome').val(bairroNome);
    });
</script>
@endpush