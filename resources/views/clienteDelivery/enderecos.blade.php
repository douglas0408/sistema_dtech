@extends('default.layout')
@section('content')
<div class="card card-custom gutter-b">
    <div class="card-body">
        <div class="" id="kt_user_profile_aside" style="margin-left: 10px; margin-right: 10px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4>Lista de endereços do cliente: <strong>{{ $cliente->nome }}</strong></h4>
                    <label>Registros: <strong class="text-success">{{ count($cliente->enderecos) }}</strong></label>
                </div>
                {{-- BOTÃO ADICIONAR ENDEREÇO --}}
                <a href="/clientesDelivery/enderecosCreate/{{ $cliente->id }}" class="btn btn-success font-weight-bold">
                    <i class="la la-plus"></i> ADICIONAR ENDEREÇO
                </a>
            </div>

            <div class="col-sm-12 col-lg-12 col-md-12 col-xl-12">
                <div class="pb-5" data-wizard-type="step-content">
                    <div class="col-sm-12 col-lg-12 col-md-12 col-xl-12">
                        <div class="row">
                            <div class="col-xl-12">
                                <div id="kt_datatable" class="datatable datatable-bordered datatable-head-custom datatable-default datatable-primary datatable-loaded">
                                    <table class="datatable-table" style="max-width: 100%; overflow: scroll">
                                        
                                        {{-- CABEÇALHO --}}
                                        <thead class="datatable-head">
                                            <tr class="datatable-row" style="left: 0px;">
                                                <th class="datatable-cell"><span style="width: 60px;">ID</span></th>
                                                <th class="datatable-cell"><span style="width: 220px;">Rua</span></th>
                                                <th class="datatable-cell"><span style="width: 120px;">Bairro</span></th>
                                                <th class="datatable-cell"><span style="width: 120px;">Referência</span></th>
                                                <th class="datatable-cell"><span style="width: 100px;">Latitude</span></th>
                                                <th class="datatable-cell"><span style="width: 100px;">Longitude</span></th>
                                                <th class="datatable-cell"><span style="width: 180px;">Ações</span></th>
                                            </tr>
                                        </thead>

                                        {{-- CORPO DA TABELA --}}
                                        <tbody class="datatable-body">
                                            @foreach($cliente->enderecos as $e)
                                                <tr class="datatable-row">
                                                    
                                                    {{-- Coluna ID (Sequencial) --}}
                                                    <td class="datatable-cell">
                                                        <span style="width: 60px; text-align: center; display: block;">
                                                            <strong>#{{ $e->id_endere }}</strong>
                                                        </span>
                                                    </td>

                                                    {{-- Coluna Rua --}}
                                                    <td class="datatable-cell">
                                                        <span style="width: 220px;">{{ $e->rua }}, {{ $e->numero }}</span>
                                                    </td>

                                                    {{-- Coluna Bairro --}}
                                                    <td class="datatable-cell">
                                                        <span style="width: 120px;">{{ $e->bairro() }}</span>
                                                    </td>

                                                    {{-- Coluna Referência --}}
                                                    <td class="datatable-cell">
                                                        <span style="width: 120px;">{{ $e->referencia }}</span>
                                                    </td>

                                                    {{-- Coluna Latitude --}}
                                                    <td class="datatable-cell">
                                                        <span style="width: 100px;">{{ $e->latitude }}</span>
                                                    </td>

                                                    {{-- Coluna Longitude --}}
                                                    <td class="datatable-cell">
                                                        <span style="width: 100px;">{{ $e->longitude }}</span>
                                                    </td>

                                                    {{-- Coluna Ações --}}
                                                    <td class="datatable-cell">
                                                        <span style="width: 180px;">
                                                            <a class="btn btn-sm btn-primary" href="/clientesDelivery/editarEndereco/{{ $e->id }}">
                                                                <i class="la la-edit"></i> EDITAR
                                                            </a>
                                                            @if($e->longitude != '' && $e->latitude != '')
                                                                <a class="btn btn-sm btn-info" href="/clientesDelivery/enderecosMap/{{ $e->id }}">
                                                                    <i class="la la-map-marked"></i>
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection