<?php
Route::get('/agendar/ping', 'AgendarController@ping');
Route::get('/agendar', 'AgendarController@index');
Route::get('/agendar/categoria/{id}', 'AgendarController@categoria');
Route::get('/agendar/servico/{id}', 'AgendarController@servico');
Route::get('/agendar/carrinho', 'AgendarController@carrinho');
Route::post('/agendar/carrinho/add', 'AgendarController@addCart');
Route::post('/agendar/carrinho/atualizar', 'AgendarController@cartUpdate');
Route::get('/agendar/checkout', 'AgendarController@checkout');
Route::post('/agendar/confirmar', 'AgendarController@confirmar');
Route::get('/agendar/sucesso/{id}', 'AgendarController@sucesso');
Route::get('/agendar/sobre', 'AgendarController@sobre');
Route::get('/agendar/contato', 'AgendarController@contato');
Route::post('/agendar/contato', 'AgendarController@contatoSalvar');

Route::get('/agendar/login', 'AgendarController@loginForm');
Route::post('/agendar/login', 'AgendarController@login');
Route::get('/agendar/registro', 'AgendarController@registroForm');
Route::post('/agendar/registro', 'AgendarController@registro');
Route::get('/agendar/logout', 'AgendarController@logout');
Route::get('/agendar/minha-conta', 'AgendarController@minhaConta');
Route::get('/agendar/minha-conta/editar', 'AgendarController@editarConta');
Route::post('/agendar/minha-conta/salvar', 'AgendarController@salvarConta');
Route::get('/agendar/meus-servicos', 'AgendarController@meusServicos');
Route::get('/agendar/aguardando-email', 'AgendarController@aguardandoEmail');
Route::post('/agendar/reenviar-email', 'AgendarController@reenviarEmail');
Route::get('/agendar/confirmar-email/{token}', 'AgendarController@confirmarEmail');

Route::group(['prefix' => 'agendamentos'], function () {
    Route::get('/config', 'AgendamentoConfigController@index');
    Route::post('/config/salvar', 'AgendamentoConfigController@save');
    Route::get('/contatos', 'AgendamentoContatoController@index');
    Route::get('/contatos/{id}', 'AgendamentoContatoController@ver')->where('id', '[0-9]+');
    Route::post('/contatos/responder', 'AgendamentoContatoController@responder');
    Route::get('/contatos/delete/{id}', 'AgendamentoContatoController@delete');

    Route::get('/painel', 'AgendamentoGestaoController@painel');
    Route::get('/disponibilidade/{funcionarioId?}', 'AgendamentoGestaoController@disponibilidades');
    Route::post('/disponibilidade/salvar', 'AgendamentoGestaoController@disponibilidadeSalvar');
    Route::get('/disponibilidade/delete/{id}', 'AgendamentoGestaoController@disponibilidadeDelete');
    Route::get('/minha-agenda', 'AgendamentoGestaoController@minhaAgenda');
    Route::get('/confirmar-atendimento/{id}', 'AgendamentoGestaoController@confirmarAtendimento');

    // Clientes do webapp (tabela clientes_agendamento)

    // Categorias e serviços do webapp (próprios + vínculo NFS)
    Route::get('/categorias', 'CategoriaServicoAgendamentoController@index');
    Route::get('/categorias/new', 'CategoriaServicoAgendamentoController@new');
    Route::get('/categorias/edit/{id}', 'CategoriaServicoAgendamentoController@edit');
    Route::post('/categorias/save', 'CategoriaServicoAgendamentoController@save');
    Route::get('/categorias/delete/{id}', 'CategoriaServicoAgendamentoController@delete');

    Route::get('/servicos', 'ServicoAgendamentoController@index');
    Route::get('/servicos/new', 'ServicoAgendamentoController@new');
    Route::get('/servicos/edit/{id}', 'ServicoAgendamentoController@edit');
    Route::post('/servicos/save', 'ServicoAgendamentoController@save');
    Route::get('/servicos/delete/{id}', 'ServicoAgendamentoController@delete');

    Route::get('/clientes', 'ClienteAgendamentoController@index');
    Route::get('/clientes/new', 'ClienteAgendamentoController@new');
    Route::get('/clientes/edit/{id}', 'ClienteAgendamentoController@edit');
    Route::post('/clientes/save', 'ClienteAgendamentoController@save');
    Route::get('/clientes/delete/{id}', 'ClienteAgendamentoController@delete');
    Route::get('/clientes/status/{id}', 'ClienteAgendamentoController@alterarStatus');
    Route::get('/clientes/{id}/agendamentos', 'ClienteAgendamentoController@pedidos');
});
