@extends('default.layout')
@section('content')

<div class="card card-custom gutter-b">
    <div class="card-body">
        <div class="" id="kt_user_profile_aside" style="margin-left: 10px; margin-right: 10px;">

            {{-- Título à esquerda + Pesquisa à direita (compacto) --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="font-weight-bold text-dark mb-0" style="font-size: 20px;">
                        Clientes Delivery
                    </h4>
                    <span class="text-muted" style="font-size: 13px;">
                        Total de registros: <strong class="text-success">{{ count($clientes) }}</strong>
                    </span>
                </div>

                {{-- Caixa de pesquisa --}}
                <form action="/clientesDelivery/pesquisa" method="get" class="d-flex">
                    <div class="input-group" style="max-width: 400px;">
                        <input type="text" 
                               name="pesquisa" 
                               class="form-control" 
                               placeholder="Buscar cliente..." 
                               value="{{ request('pesquisa') }}"
                               style="border: 2px solid #3699FF; border-right: 0;">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit" style="border: 2px solid #3699FF;">
                                <i class="la la-search"></i> Pesquisar
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Tabela --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Nome</th>
                            <th>Celular</th>
                            <th>Email</th>
                            <th style="width: 100px; text-align: center;">Favoritos</th>
                            <th style="width: 480px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clientes as $c)
                            <tr>
                                <td>{{ $c->id }}</td>
                                <td><strong>{{ $c->nome }} {{ $c->sobre_nome }}</strong></td>
                                <td>{{ $c->celular }}</td>
                                <td>{{ $c->email }}</td>
                                <td class="text-center">
                                    <span class="badge badge-warning">{{ count($c->favoritos) }}</span>
                                </td>

                                {{-- Coluna de Ações --}}
                                <td>
                                    <div class="btn-group" role="group">

                                        {{-- Editar --}}
                                        <a href="/clientesDelivery/edit/{{ $c->id }}" 
                                           class="btn btn-sm btn-primary" 
                                           title="Editar Cliente">
                                            <i class="la la-edit"></i> Editar
                                        </a>

                                        {{-- Senha --}}
                                        <a href="/clientesDelivery/alterarSenha/{{ $c->id }}" 
                                           class="btn btn-sm btn-info" 
                                           title="Alterar Senha do Cliente">
                                            <i class="la la-key"></i> Senha
                                        </a>

                                        {{-- Endereços --}}
                                        <a href="/clientesDelivery/enderecos/{{ $c->id }}" 
                                           class="btn btn-sm btn-secondary" 
                                           title="Gerenciar Endereços">
                                            <i class="la la-map-marker"></i> Endereços
                                        </a>

                                        {{-- Pedidos --}}
                                        <a href="/clientesDelivery/pedidos/{{ $c->id }}" 
                                           class="btn btn-sm btn-success" 
                                           title="Ver Pedidos do Cliente">
                                            <i class="la la-shopping-cart"></i> Pedidos
                                        </a>

                                        {{-- Favoritos --}}
                                        <a href="/clientesDelivery/favoritos/{{ $c->id }}" 
                                           class="btn btn-sm btn-warning" 
                                           title="Produtos Favoritos">
                                            <i class="las la-star"></i>
                                        </a>

                                        {{-- Desativar / Ativar --}}
                                        @if($c->ativo)
                                            <a href="/clientesDelivery/alterarStatus/{{ $c->id }}" 
                                               class="btn btn-sm btn-danger" 
                                               title="Desativar Cliente"
                                               style="font-size: 11px; line-height: 1.15; padding: 4px 8px;"
                                               onclick="return confirm('Desativar este cliente?')">
                                                <i class="las la-times"></i><br>Desativar
                                            </a>
                                        @else
                                            <a href="/clientesDelivery/alterarStatus/{{ $c->id }}" 
                                               class="btn btn-sm btn-success" 
                                               title="Ativar Cliente"
                                               style="font-size: 11px; line-height: 1.15; padding: 4px 8px;"
                                               onclick="return confirm('Ativar este cliente?')">
                                                <i class="las la-check"></i><br>Ativar
                                            </a>
                                        @endif

                                        {{-- Excluir --}}
                                        <a href="/clientesDelivery/delete/{{ $c->id }}" 
                                           class="btn btn-sm btn-danger" 
                                           title="Excluir Cliente"
                                           style="font-size: 11px; line-height: 1.15; padding: 4px 8px;"
                                           onclick="return confirm('Tem certeza que deseja excluir este cliente?')">
                                            <i class="la la-trash"></i><br>Excluir
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Paginação --}}
            @if(isset($links) && $links)
                <div class="d-flex justify-content-center mt-4">
                    {{ $clientes->links() }}
                </div>
            @endif

        </div>
    </div>
</div>

@endsection