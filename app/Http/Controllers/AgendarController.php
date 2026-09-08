<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AgendarController extends Controller
{
    public function ping()
    {
        return response('<h1>Agendar OK</h1><p><a href="/agendar">Abrir site</a></p>');
    }

    public function index()
    {
        $config = $this->cfg();
        $categorias = [];
        try { $categorias = \App\Models\CategoriaServicoAgendamento::where('status', 1)->orderBy('nome')->get(); } catch (\Throwable $e) {}
        $html = $this->shellStart($config, 'home');
        $html .= $this->topNav($config, 'home');
        $html .= $this->banner($config);
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Categorias</h2><p>Escolha o tipo de serviço</p></div>';
        if (count($categorias)) {
            $html .= '<div class="cat-grid">';
            $i = 0;
            foreach ($categorias as $c) {
                $delay = min($i * 0.05, 0.35);
                $html .= '<a class="cat-card anim-up" style="animation-delay:'.$delay.'s" href="/agendar/categoria/'.(int)$c->id.'">';
                if (!empty($c->path)) {
                    $html .= '<span class="cat-ph" style="background-image:url(\''.htmlspecialchars(url($c->path)).'\')"></span>';
                } else {
                    $html .= '<span class="cat-ico">'.mb_substr($c->nome ?? 'S', 0, 1).'</span>';
                }
                $html .= '<span class="cat-name">'.htmlspecialchars($c->nome).'</span>';
                $html .= '<span class="cat-go">Ver serviços</span></a>';
                $i++;
            }
            $html .= '</div>';
        } else {
            $html .= '<div class="empty">Nenhuma categoria no webapp. Cadastre em Agendamentos → Categorias (webapp).</div>';
        }
        $html .= '</section></main>';
        $html .= $this->footer($config);
        $html .= $this->shellEnd();
        return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function categoria($id)
    {
        $config = $this->cfg();
        $categoria = null; $servicos = [];
        try {
            $categoria = \App\Models\CategoriaServicoAgendamento::find($id);
            $servicos = \App\Models\ServicoAgendamento::where('categoria_id', $id)->where('status', 1)->orderBy('nome')->get();
        } catch (\Throwable $e) {}
        $html = $this->shellStart($config, 'home');
        $html .= $this->topNav($config, 'home');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<a class="crumb" href="/agendar">← Categorias</a>';
        $html .= '<div class="sec-head"><h2>'.htmlspecialchars($categoria->nome ?? 'Serviços').'</h2><p>Escolha o serviço para agendar o horário</p></div>';
        if (count($servicos)) {
            $html .= '<div class="srv-list">';
            foreach ($servicos as $s) $html .= $this->servicoRow($s);
            $html .= '</div>';
        } else {
            $html .= '<div class="empty">Nenhum serviço nesta categoria.</div>';
        }
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    /** Compat: antigas URLs de carrinho redirecionam */
    public function addCart(Request $request)
    {
        $id = (int) $request->input('servico_id');
        return $id > 0 ? redirect('/agendar/servico/'.$id) : redirect('/agendar');
    }

    public function carrinho()
    {
        return redirect('/agendar');
    }

    public function cartUpdate(Request $request)
    {
        return redirect('/agendar');
    }

    public function checkout()
    {
        $sid = (int) session('agendar_servico_id', 0);
        return $sid > 0 ? redirect('/agendar/servico/'.$sid) : redirect('/agendar');
    }

    /**
     * Agenda 1 serviço por vez (sem carrinho).
     * Só cliente logado + e-mail confirmado chega aqui com o formulário.
     */
    public function servico($id)
    {
        $config = $this->cfg();
        $id = (int) $id;
        $servico = null;
        try {
            $servico = \App\Models\ServicoAgendamento::with('servicoPrincipal')->find($id);
        } catch (\Throwable $e) { $servico = null; }
        if (!$servico || !(int)$servico->status) {
            return redirect('/agendar')->with('erro', 'Serviço não encontrado.');
        }

        session(['agendar_servico_id' => $id]);
        session(['agendar_return' => '/agendar/servico/'.$id]);

        $user = $this->authUser();
        if (!$user) {
            return redirect('/agendar/login')->with('erro', 'Entre ou cadastre-se e confirme o e-mail para agendar.');
        }
        if (!$this->emailConfirmado($user['id'])) {
            return redirect('/agendar/aguardando-email');
        }

        $item = [
            'servico_agendamento_id' => (int) $servico->id,
            'servico_id' => (int) $servico->servico_id, // principal (NFS)
            'nome' => $servico->nomeExibicao(),
            'valor' => $servico->valorExibicao(),
            'tempo' => $servico->tempoExibicao(),
            'quantidade' => 1,
        ];
        $cartFake = [$item['servico_id'] => $item];

        $funcs = $this->funcionariosDoCarrinho($cartFake);
        $funcionarioId = (int) request('funcionario_id', session('agendar_funcionario_id', 0));
        if ($funcionarioId > 0) {
            session(['agendar_funcionario_id' => $funcionarioId]);
        } else {
            $funcionarioId = (int) session('agendar_funcionario_id', 0);
        }

        $html = $this->shellStart($config, 'home');
        $html .= $this->topNav($config, 'home');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<a class="crumb" href="/agendar">← Voltar</a>';
        $html .= '<div class="sec-head"><h2>Agendar horário</h2><p>Escolha profissional, data e horário</p></div>';
        if (session('erro')) $html .= '<div class="err">'.htmlspecialchars(session('erro')).'</div>';
        if (session('ok')) $html .= '<div class="ok-box sm">'.htmlspecialchars(session('ok')).'</div>';

        $html .= '<div class="card-soft mb">';
        $html .= '<strong>'.htmlspecialchars($item['nome']).'</strong>';
        $html .= '<div class="muted">'.(int)$item['tempo'].' min</div>';
        $html .= '<div class="sum-total">R$ '.number_format($item['valor'], 2, ',', '.').'</div>';
        $html .= '</div>';

        $html .= '<div class="card-soft mb"><strong>Profissional</strong>';
        if (!count($funcs)) {
            try { $funcs = \App\Models\Funcionario::orderBy('nome')->get(); } catch (\Throwable $e) { $funcs = collect(); }
        }
        $html .= '<div class="func-grid">';
        foreach ($funcs as $f) {
            $on = ((int)$f->id === $funcionarioId) ? ' on' : '';
            $html .= '<a class="func-chip'.$on.'" href="/agendar/servico/'.$id.'?funcionario_id='.(int)$f->id.'">'.htmlspecialchars($f->nome).'</a>';
        }
        $html .= '</div></div>';

        if ($funcionarioId <= 0) {
            $html .= '<div class="empty">Selecione o profissional para ver os horários.</div>';
            $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
            return response($html);
        }

        $dias = $this->dias($config);
        $dataSel = request('data', $dias[0] ?? date('Y-m-d'));
        $horarios = $this->horariosFuncionario($funcionarioId, $config, $dataSel);

        $html .= '<form method="post" action="/agendar/confirmar" class="form">';
        $html .= '<input type="hidden" name="_token" value="'.htmlspecialchars(csrf_token()).'">';
        $html .= '<input type="hidden" name="servico_id" value="'.$id.'">';
        $html .= '<input type="hidden" name="funcionario_id" value="'.$funcionarioId.'">';
        $html .= '<label>Data</label><select name="data" required onchange="location.href=\'/agendar/servico/'.$id.'?funcionario_id='.$funcionarioId.'&data=\'+encodeURIComponent(this.value)">';
        foreach ($dias as $d) {
            try { $lab = \Carbon\Carbon::parse($d)->format('d/m/Y'); } catch (\Throwable $e) { $lab = $d; }
            $sel = ($d === $dataSel) ? ' selected' : '';
            $html .= '<option value="'.htmlspecialchars($d).'"'.$sel.'>'.htmlspecialchars($lab).'</option>';
        }
        $html .= '</select><label>Horário disponível</label><div class="slots">';
        if (!count($horarios)) {
            $html .= '<div class="muted">Sem horários livres nesta data para este profissional.</div>';
        } else {
            foreach ($horarios as $h) {
                $html .= '<label class="slot"><input type="radio" name="hora" value="'.htmlspecialchars($h).'" required> '.htmlspecialchars($h).'</label>';
            }
        }
        $html .= '</div>';
        $html .= '<label>Observação (opcional)</label><textarea name="observacao" rows="2" placeholder="Alguma informação para o atendimento?"></textarea>';
        $html .= '<button type="submit" class="btn-main"'.(!count($horarios)?' disabled':'').'>Confirmar agendamento</button></form>';
        $html .= '<p class="center-note muted">Agendando como <strong>'.htmlspecialchars($user['nome']).'</strong>. Para outro serviço, volte e escolha novamente.</p>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function confirmar(Request $request)
    {
        $user = $this->authUser();
        if (!$user || !$this->emailConfirmado($user['id'])) {
            return redirect('/agendar/login')->with('erro', 'Confirme seu e-mail antes de agendar.');
        }

        $agServId = (int) $request->input('servico_id', session('agendar_servico_id', 0));
        $servico = null;
        try {
            $servico = \App\Models\ServicoAgendamento::with('servicoPrincipal')->find($agServId);
        } catch (\Throwable $e) {}
        if (!$servico) {
            return redirect('/agendar')->with('erro', 'Selecione um serviço para agendar.');
        }
        $cart = [
            $servico->id => [
                'servico_agendamento_id' => (int) $servico->id,
                'servico_id' => (int) $servico->servico_id,
                'nome' => $servico->nomeExibicao(),
                'valor' => $servico->valorExibicao(),
                'tempo' => $servico->tempoExibicao(),
                'quantidade' => 1,
            ],
        ];

        $data = $request->input('data');
        $hora = $request->input('hora');
        $funcionarioId = (int) $request->input('funcionario_id', session('agendar_funcionario_id', 0));
        $nome = $user['nome'] ?? 'Cliente';
        $telefone = preg_replace('/\D/', '', $user['telefone'] ?? '');
        $email = $user['email'] ?? '';
        $obs = trim($request->input('observacao', ''));
        if (!$data || !$hora) {
            return redirect()->back()->with('erro', 'Escolha data e horário.');
        }

        $tempoTotal = 0; $valorTotal = 0;
        foreach ($cart as $i) {
            $tempoTotal += ((int)$i['tempo']) * ((int)$i['quantidade']);
            $valorTotal += ((float)$i['valor']) * ((int)$i['quantidade']);
        }
        if ($tempoTotal <= 0) $tempoTotal = 30;

        try {
            $inicioSql = \Carbon\Carbon::createFromFormat('H:i', substr($hora, 0, 5))->format('H:i:s');
            $termino = \Carbon\Carbon::createFromFormat('H:i', substr($hora, 0, 5))->addMinutes($tempoTotal)->format('H:i:s');
        } catch (\Throwable $e) {
            $inicioSql = $hora; $termino = $hora;
        }

        $auth = $this->authUser();
        try {
            $cliente = $auth ? \App\Models\ClienteAgendamento::find($auth['id']) : null;
            if (!$cliente) {
                $cliente = \App\Models\ClienteAgendamento::where('celular', $telefone)
                    ->orWhere('email', $email)->first();
            }
            if (!$cliente) {
                $cliente = \App\Models\ClienteAgendamento::create([
                    'nome' => $nome,
                    'sobrenome' => '',
                    'celular' => $telefone,
                    'email' => $email ?: ($telefone.'@agendar.local'),
                    'senha' => password_hash(substr($telefone, -6), PASSWORD_BCRYPT),
                    'email_confirmado' => 1,
                    'ativo' => 1,
                ]);
            } else {
                $cliente->nome = $nome;
                if ($email) $cliente->email = $email;
                $cliente->celular = $telefone;
                try { $cliente->save(); } catch (\Throwable $e) {}
            }
            $this->loginSession($cliente);
        } catch (\Throwable $e) {
            return redirect()->back()->with('erro', 'Cliente: '.$e->getMessage());
        }

        $funcId = $funcionarioId > 0 ? $funcionarioId : null;
        if (!$funcId) {
            return redirect()->back()->with('erro', 'Selecione o profissional.');
        }

        try {
            $ag = \App\Models\Agendamento::create([
                'funcionario_id' => $funcId,
                'cliente_id' => null,
                'cliente_agendamento_id' => $cliente->id,
                'data' => $data,
                'inicio' => $inicioSql,
                'termino' => $termino,
                'observacao' => $obs ?: 'Agendado pelo site /agendar',
                'total' => $valorTotal,
                'desconto' => 0, 'acrescimo' => 0, 'valor_comissao' => 0,
                'status' => false,
            ]);
            foreach ($cart as $i) {
                $itemData = [
                    'agendamento_id' => $ag->id,
                    'servico_id' => (int) $i['servico_id'],
                    'quantidade' => (int) $i['quantidade'],
                ];
                if (!empty($i['servico_agendamento_id'])) {
                    $itemData['servico_agendamento_id'] = (int) $i['servico_agendamento_id'];
                }
                try {
                    \App\Models\ItemAgendamento::create($itemData);
                } catch (\Throwable $eItem) {
                    // coluna servico_agendamento_id pode não existir ainda
                    unset($itemData['servico_agendamento_id']);
                    \App\Models\ItemAgendamento::create($itemData);
                }
            }
        } catch (\Throwable $e) {
            return redirect()->back()->with('erro', 'Agendamento: '.$e->getMessage());
        }

        session()->forget('agendar_cart');
        session()->forget('agendar_servico_id');
        session()->forget('agendar_funcionario_id');
        return redirect('/agendar/sucesso/'.$ag->id);
    }

    public function sucesso($id)
    {
        $config = $this->cfg();
        $ag = null;
        try { $ag = \App\Models\Agendamento::find($id); } catch (\Throwable $e) {}
        $html = $this->shellStart($config, 'home');
        $html .= $this->topNav($config, 'home');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="ok-box"><div class="ok-ico">✓</div><h2>Agendamento recebido!</h2>';
        if ($ag) {
            try {
                $html .= '<p>'.htmlspecialchars(\Carbon\Carbon::parse($ag->data)->format('d/m/Y')).' às '.htmlspecialchars(substr($ag->inicio, 0, 5)).'</p>';
            } catch (\Throwable $e) {}
            if ($ag->funcionario) {
                try { $html .= '<p class="muted">Profissional: '.htmlspecialchars($ag->funcionario->nome).'</p>'; } catch (\Throwable $e) {}
            }
        }
        $html .= '<p class="muted">Em breve entraremos em contato para confirmar seu horário.</p>';
        $html .= '<a class="btn-main" href="/agendar">Voltar ao início</a>';
        $html .= '<a class="btn-sec" href="/agendar/meus-servicos">Meus serviços</a></div>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function sobre()
    {
        $config = $this->cfg();
        $texto = $config->sobre_nos ?? 'Em breve mais informações sobre nossa empresa.';
        $html = $this->shellStart($config, 'sobre');
        $html .= $this->topNav($config, 'sobre');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Sobre nós</h2><p>Conheça nossa história</p></div>';
        $html .= '<div class="card-soft sobre-txt">'.nl2br(htmlspecialchars($texto)).'</div>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function contato()
    {
        $config = $this->cfg();
        $html = $this->shellStart($config, 'contato');
        $html .= $this->topNav($config, 'contato');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Contato</h2><p>Envie sua mensagem</p></div>';
        if (session('ok')) $html .= '<div class="ok-box sm">'.htmlspecialchars(session('ok')).'</div>';
        if (session('erro')) $html .= '<div class="err">'.htmlspecialchars(session('erro')).'</div>';
        $html .= '<form method="post" action="/agendar/contato" class="form">';
        $html .= '<input type="hidden" name="_token" value="'.htmlspecialchars(csrf_token()).'">';
        $html .= '<label>Nome</label><input type="text" name="nome" required>';
        $html .= '<label>E-mail</label><input type="email" name="email" required>';
        $html .= '<label>Telefone</label><input type="tel" name="telefone">';
        $html .= '<label>Mensagem</label><textarea name="mensagem" rows="4" required></textarea>';
        $html .= '<button type="submit" class="btn-main">Enviar mensagem</button></form>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function contatoSalvar(Request $request)
    {
        $nome = trim($request->input('nome', ''));
        $email = trim($request->input('email', ''));
        $telefone = trim($request->input('telefone', ''));
        $mensagem = trim($request->input('mensagem', ''));
        if (strlen($nome) < 2 || strlen($email) < 5 || strlen($mensagem) < 3) {
            return redirect()->back()->with('erro', 'Preencha nome, e-mail e mensagem.');
        }
        try {
            \App\Models\ContatoAgendamento::create([
                'nome' => $nome, 'email' => $email, 'telefone' => $telefone,
                'mensagem' => $mensagem, 'status' => 'novo',
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->with('erro', 'Não foi possível salvar. Execute o SQL. '.$e->getMessage());
        }
        try {
            $to = env('MAIL_FROM_ADDRESS') ?: env('MAIL_USERNAME');
            if ($to && function_exists('mail')) {
                @mail($to, 'Contato site agendamento - '.$nome, "De: $nome <$email>\nTel: $telefone\n\n$mensagem");
            }
        } catch (\Throwable $e) {}
        return redirect('/agendar/contato')->with('ok', 'Mensagem enviada! Em breve retornaremos.');
    }

    /* ========== Auth / conta ========== */

    public function loginForm()
    {
        if ($this->authUser()) return redirect('/agendar/minha-conta');
        $config = $this->cfg();
        $html = $this->shellStart($config, 'conta');
        $html .= $this->topNav($config, 'conta');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Entrar</h2><p>Acesse sua conta</p></div>';
        if (session('erro')) $html .= '<div class="err">'.htmlspecialchars(session('erro')).'</div>';
        if (session('ok')) $html .= '<div class="ok-box sm">'.htmlspecialchars(session('ok')).'</div>';
        $html .= '<form method="post" action="/agendar/login" class="form">';
        $html .= '<input type="hidden" name="_token" value="'.htmlspecialchars(csrf_token()).'">';
        $html .= '<label>Telefone ou e-mail</label><input type="text" name="login" required placeholder="Telefone ou e-mail">';
        $html .= '<label>Senha</label><input type="password" name="senha" required>';
        $html .= '<button type="submit" class="btn-main">Entrar</button></form>';
        $html .= '<p class="center-note">Não tem conta? <a class="link" href="/agendar/registro">Cadastre-se</a></p>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function login(Request $request)
    {
        $login = trim($request->input('login', ''));
        $senha = $request->input('senha', '');
        if ($login === '' || $senha === '') {
            return redirect('/agendar/login')->with('erro', 'Informe login e senha.');
        }
        $tel = preg_replace('/\D/', '', $login);
        try {
            if ($tel !== '' && strlen($tel) >= 8) {
                $cliente = \App\Models\ClienteAgendamento::where('celular', $tel)->orWhere('email', $login)->first();
            } else {
                $cliente = \App\Models\ClienteAgendamento::where('email', $login)->first();
            }
            if (!$cliente) {
                return redirect('/agendar/login')->with('erro', 'Cadastro não encontrado.');
            }
            if (isset($cliente->ativo) && !(int)$cliente->ativo) {
                return redirect('/agendar/login')->with('erro', 'Cadastro desativado. Contate a empresa.');
            }
            $ok = false;
            if (!empty($cliente->senha)) {
                $hash = $cliente->senha;
                if (strpos($hash, '$2y$') === 0 || strpos($hash, '$2a$') === 0) {
                    $ok = password_verify($senha, $hash);
                } else {
                    $ok = ($senha === $hash);
                }
            } else {
                // fallback: últimos 6 dígitos do telefone
                $ok = ($senha === substr(preg_replace('/\D/', '', $cliente->celular ?? ''), -6));
            }
            if (!$ok) return redirect('/agendar/login')->with('erro', 'Senha incorreta.');
            $this->loginSession($cliente);
            $ret = session('agendar_return', '/agendar/minha-conta');
            return redirect($ret)->with('ok', 'Login realizado.');
        } catch (\Throwable $e) {
            return redirect('/agendar/login')->with('erro', $e->getMessage());
        }
    }

    public function registroForm()
    {
        if ($this->authUser()) return redirect('/agendar/minha-conta');
        $config = $this->cfg();
        $html = $this->shellStart($config, 'conta');
        $html .= $this->topNav($config, 'conta');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Criar conta</h2><p>Cadastre-se para agendar e acompanhar</p></div>';
        if (session('erro')) $html .= '<div class="err">'.htmlspecialchars(session('erro')).'</div>';
        $html .= '<form method="post" action="/agendar/registro" class="form">';
        $html .= '<input type="hidden" name="_token" value="'.htmlspecialchars(csrf_token()).'">';
        $html .= '<label>Nome completo</label><input type="text" name="nome" required>';
        $html .= '<label>Telefone / WhatsApp</label><input type="tel" name="telefone" required>';
        $html .= '<label>E-mail</label><input type="email" name="email" required>';
        $html .= '<label>Senha</label><input type="password" name="senha" required minlength="4">';
        $html .= '<label>Confirmar senha</label><input type="password" name="senha2" required minlength="4">';
        $html .= '<button type="submit" class="btn-main">Cadastrar</button></form>';
        $html .= '<p class="center-note">Já tem conta? <a class="link" href="/agendar/login">Entrar</a></p>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function registro(Request $request)
    {
        $nome = trim($request->input('nome', ''));
        $telefone = preg_replace('/\D/', '', $request->input('telefone', ''));
        $email = trim($request->input('email', ''));
        $senha = $request->input('senha', '');
        $senha2 = $request->input('senha2', '');
        if (strlen($nome) < 2 || strlen($telefone) < 8 || strlen($email) < 5 || strlen($senha) < 4) {
            return redirect()->back()->with('erro', 'Preencha todos os campos corretamente.');
        }
        if ($senha !== $senha2) return redirect()->back()->with('erro', 'As senhas não coincidem.');
        try {
            $existe = \App\Models\ClienteAgendamento::where('email', $email)
                ->orWhere('celular', $telefone)->first();
            if ($existe) return redirect('/agendar/login')->with('erro', 'Já existe cadastro. Faça login.');
            $token = bin2hex(random_bytes(16));
            $cliente = \App\Models\ClienteAgendamento::create([
                'nome' => $nome,
                'sobrenome' => '',
                'celular' => $telefone,
                'email' => $email,
                'senha' => password_hash($senha, PASSWORD_BCRYPT),
                'email_token' => $token,
                'email_confirmado' => 0,
                'ativo' => 1,
            ]);
            try {
                $this->enviarEmailConfirmacao($cliente, $token);
            } catch (\Throwable $eMail) {
                session(['agendar_mail_erro' => $eMail->getMessage()]);
            }
            $this->loginSession($cliente);
            return redirect('/agendar/aguardando-email');
        } catch (\Throwable $e) {
            return redirect()->back()->with('erro', $e->getMessage());
        }
    }

    public function logout()
    {
        session()->forget('agendar_auth');
        return redirect('/agendar')->with('ok', 'Você saiu da conta.');
    }

    public function minhaConta()
    {
        $user = $this->authUser();
        if (!$user) return redirect('/agendar/login');
        $config = $this->cfg();
        $html = $this->shellStart($config, 'conta');
        $html .= $this->topNav($config, 'conta');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Minhas informações</h2><p>Gerencie sua conta</p></div>';
        if (session('ok')) $html .= '<div class="ok-box sm">'.htmlspecialchars(session('ok')).'</div>';
        if (session('erro')) $html .= '<div class="err">'.htmlspecialchars(session('erro')).'</div>';
        $html .= '<div class="account-card">';
        $html .= '<div class="avatar">'.mb_strtoupper(mb_substr($user['nome'], 0, 1)).'</div>';
        $html .= '<div><strong>'.htmlspecialchars($user['nome']).'</strong>';
        $html .= '<div class="muted">'.htmlspecialchars($user['telefone'] ?? '').'</div>';
        $html .= '<div class="muted">'.htmlspecialchars($user['email'] ?? '').'</div></div></div>';
        $html .= '<div class="menu-list">';
        $html .= '<a class="menu-item" href="/agendar/minha-conta/editar"><span>Editar dados</span><span>›</span></a>';
        $html .= '<a class="menu-item" href="/agendar/meus-servicos"><span>Meus serviços</span><span>›</span></a>';
        $html .= '';
        $html .= '<a class="menu-item danger" href="/agendar/logout"><span>Sair</span><span>›</span></a>';
        $html .= '</div></section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function editarConta()
    {
        $user = $this->authUser();
        if (!$user) return redirect('/agendar/login');
        $config = $this->cfg();
        $html = $this->shellStart($config, 'conta');
        $html .= $this->topNav($config, 'conta');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Editar dados</h2><p>Atualize suas informações</p></div>';
        if (session('erro')) $html .= '<div class="err">'.htmlspecialchars(session('erro')).'</div>';
        $html .= '<form method="post" action="/agendar/minha-conta/salvar" class="form">';
        $html .= '<input type="hidden" name="_token" value="'.htmlspecialchars(csrf_token()).'">';
        $html .= '<label>Nome</label><input type="text" name="nome" required value="'.htmlspecialchars($user['nome']).'">';
        $html .= '<label>Telefone</label><input type="tel" name="telefone" required value="'.htmlspecialchars($user['telefone'] ?? '').'">';
        $html .= '<label>E-mail</label><input type="email" name="email" value="'.htmlspecialchars($user['email'] ?? '').'">';
        $html .= '<label>Nova senha (opcional)</label><input type="password" name="senha" placeholder="Deixe em branco para manter">';
        $html .= '<button type="submit" class="btn-main">Salvar</button></form>';
        $html .= '<a class="btn-sec" href="/agendar/minha-conta">Voltar</a>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function salvarConta(Request $request)
    {
        $user = $this->authUser();
        if (!$user) return redirect('/agendar/login');
        try {
            $cliente = \App\Models\ClienteAgendamento::find($user['id']);
            if (!$cliente) return redirect('/agendar/login');
            $nome = trim($request->input('nome', ''));
            $telefone = preg_replace('/\D/', '', $request->input('telefone', ''));
            $email = trim($request->input('email', ''));
            $senha = $request->input('senha', '');
            if (strlen($nome) < 2 || strlen($telefone) < 8) {
                return redirect()->back()->with('erro', 'Nome e telefone são obrigatórios.');
            }
            $cliente->nome = $nome;
            $cliente->celular = $telefone;
            $cliente->email = $email;
            if (strlen($senha) >= 4) {
                try { $cliente->senha = password_hash($senha, PASSWORD_BCRYPT); } catch (\Throwable $e) {}
            }
            $cliente->save();
            $this->loginSession($cliente);
            return redirect('/agendar/minha-conta')->with('ok', 'Dados atualizados.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('erro', $e->getMessage());
        }
    }

    public function meusServicos()
    {
        $user = $this->authUser();
        if (!$user) return redirect('/agendar/login');
        $config = $this->cfg();
        $lista = [];
        try {
            $lista = \App\Models\Agendamento::where('cliente_agendamento_id', $user['id'])
                ->orderBy('data', 'desc')->orderBy('id', 'desc')->limit(50)->get();
        } catch (\Throwable $e) {}
        $html = $this->shellStart($config, 'conta');
        $html .= $this->topNav($config, 'conta');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Meus serviços</h2><p>Histórico de agendamentos</p></div>';
        if (!count($lista)) {
            $html .= '<div class="empty">Nenhum serviço registrado ainda.<br><a class="link" href="/agendar">Agendar agora</a></div>';
        } else {
            $html .= '<div class="hist-list">';
            foreach ($lista as $ag) {
                $status = !empty($ag->status) ? 'Concluído' : 'Agendado';
                $badge = !empty($ag->status) ? 'ok' : 'wait';
                try { $data = \Carbon\Carbon::parse($ag->data)->format('d/m/Y'); } catch (\Throwable $e) { $data = $ag->data; }
                $hora = substr($ag->inicio ?? '', 0, 5);
                $html .= '<div class="hist-card">';
                $html .= '<div class="hist-top"><strong>#'.$ag->id.'</strong><span class="badge '.$badge.'">'.$status.'</span></div>';
                $html .= '<div class="hist-meta">'.$data.' · '.$hora.'</div>';
                $html .= '<div class="hist-val">R$ '.number_format((float)($ag->total ?? 0), 2, ',', '.').'</div>';
                if (!empty($ag->observacao)) {
                    $html .= '<div class="muted">'.htmlspecialchars($ag->observacao).'</div>';
                }
                $html .= '</div>';
            }
            $html .= '</div>';
        }
        $html .= '<a class="btn-sec" href="/agendar/minha-conta">Voltar à conta</a>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    /* ========== UI ========== */

    private function shellStart($config, $nav = 'home')
    {
        $cor = htmlspecialchars($config->cor_primaria ?? '#2563EB');
        $nome = htmlspecialchars($config->nome_exibicao ?? 'Agendar');
        return '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="utf-8">'
            .'<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover,maximum-scale=1">'
            .'<meta name="theme-color" content="'.$cor.'">'
            .'<title>'.$nome.'</title><style>'.$this->css($cor).'</style></head><body><div class="app" id="app">';
    }

    private function shellEnd()
    {
        return '</div><script>'.$this->js().'</script></body></html>';
    }

    private function topNav($config, $active)
    {
        $nome = htmlspecialchars($config->nome_exibicao ?? 'Meu Negócio');
        $user = $this->authUser();
        $contaHref = $user ? '/agendar/minha-conta' : '/agendar/login';
        $contaLabel = $user ? 'Minha conta' : 'Entrar';

        $html = '<header class="top">';
        $html .= '<div class="top-row">';
        $html .= '<span class="top-spacer" aria-hidden="true"></span>';
        $html .= '<a class="logo" href="/agendar">'.$nome.'</a>';
        $html .= '<button type="button" class="menu-btn" id="menuBtn" aria-label="Menu">☰</button>';
        $html .= '</div>';
        $html .= '<nav class="nav" id="mainNav">';
        $links = [
            'home' => ['/', 'Início'],
            'sobre' => ['/sobre', 'Sobre nós'],
            'contato' => ['/contato', 'Contato'],
            'conta' => [$user ? '/minha-conta' : '/login', $contaLabel],
        ];
        // paths relative to /agendar
        $map = [
            'home' => '/agendar',
            'sobre' => '/agendar/sobre',
            'contato' => '/agendar/contato',
            'conta' => $contaHref,
        ];
        $labels = [
            'home' => 'Início',
            'sobre' => 'Sobre nós',
            'contato' => 'Contato',
            'conta' => $contaLabel,
        ];
        foreach ($map as $k => $href) {
            $cls = $active === $k ? 'on' : '';
            $html .= '<a class="'.$cls.'" href="'.$href.'">'.$labels[$k].'</a>';
        }
        $html .= '</nav></header>';
        return $html;
    }

    private function footer($config)
    {
        $nome = htmlspecialchars($config->nome_exibicao ?? 'Meu Negócio');
        $tel = htmlspecialchars($config->telefone ?? '');
        $email = htmlspecialchars($config->email ?? '');
        $html = '<footer class="footer">';
        $html .= '<div class="ft-line"><strong>'.$nome.'</strong>';
        if ($tel) $html .= '<span class="ft-dot">·</span><span>'.$tel.'</span>';
        if ($email) $html .= '<span class="ft-dot">·</span><span>'.$email.'</span>';
        $html .= '</div>';
        $html .= '<div class="ft-copy">© '.date('Y').' '.$nome.'</div>';
        $html .= '</footer>';
        return $html;
    }

    private function banner($config)
    {
        $titulo = htmlspecialchars($config->texto_banner ?? 'Agende seu horário');
        $sub = htmlspecialchars($config->subtitulo_banner ?? 'Reserve em poucos cliques.');
        $img = 'https://images.unsplash.com/photo-1585747860715-2ba37e788b70?w=1200&q=80';
        if (!empty($config->banner_1)) $img = url($config->banner_1);
        return '<div class="banner"><img src="'.htmlspecialchars($img).'" alt="">'
            .'<div class="ov"></div><div class="btxt"><h1>'.$titulo.'</h1><p>'.$sub.'</p></div></div>';
    }

    private function servicoRow($s)
    {
        $img = 'https://images.unsplash.com/photo-1519415943484-9fa1878290c0?w=400&q=80';
        if (!empty($s->imagem)) $img = url($s->imagem);
        $nome = method_exists($s, 'nomeExibicao') ? $s->nomeExibicao() : ($s->nome ?? 'Serviço');
        $tempo = method_exists($s, 'tempoExibicao') ? $s->tempoExibicao() : (int)($s->tempo_servico ?? 30);
        $valor = method_exists($s, 'valorExibicao') ? $s->valorExibicao() : (float)($s->valor ?? 0);
        return '<div class="srv-card anim-up">'
            .'<div class="srv-ph" style="background-image:url(\''.htmlspecialchars($img).'\')"></div>'
            .'<div class="srv-bd">'
            .'<div class="srv-n">'.htmlspecialchars($nome).'</div>'
            .'<div class="muted">'.$tempo.' min</div>'
            .'<div class="srv-pr">R$ '.number_format((float)$valor, 2, ',', '.').'</div>'
            .'<a class="btn-add" href="/agendar/servico/'.(int)$s->id.'" style="display:block;text-align:center;text-decoration:none;">Agendar</a>'
            .'</div></div>';
    }

    private function cartFab($cart)
    {
        $qtd = 0; $total = 0;
        foreach ($cart as $i) {
            $qtd += (int) $i['quantidade'];
            $total += $i['valor'] * $i['quantidade'];
        }
        if ($qtd <= 0) return '';
        return '<a class="cart-fab anim-pop" href="/agendar/carrinho">'
            .'<div class="cf-left"><span class="cf-badge">'.$qtd.'</span><span>Ver carrinho</span></div>'
            .'<div class="cf-total">R$ '.number_format($total, 2, ',', '.').'</div></a>';
    }

    private function cartItems()
    {
        $c = session('agendar_cart', []);
        return is_array($c) ? $c : [];
    }

    private function authUser()
    {
        $a = session('agendar_auth');
        return is_array($a) && !empty($a['id']) ? $a : null;
    }

    private function loginSession($cliente)
    {
        $nome = method_exists($cliente, 'nomeCompleto')
            ? $cliente->nomeCompleto()
            : trim(($cliente->nome ?? '').' '.($cliente->sobrenome ?? ''));
        session(['agendar_auth' => [
            'id' => $cliente->id,
            'nome' => $nome ?: ($cliente->nome ?? 'Cliente'),
            'telefone' => $cliente->celular ?? '',
            'email' => $cliente->email ?? '',
        ]]);
    }

    private function cfg()
    {
        try {
            if (class_exists(\App\Models\ConfigAgendamento::class)) {
                $c = \App\Models\ConfigAgendamento::atual();
                if ($c) return $c;
            }
        } catch (\Throwable $e) {}
        return (object) [
            'nome_exibicao' => 'Meu Negócio', 'telefone' => '', 'email' => '',
            'cor_primaria' => '#2563EB', 'texto_banner' => 'Agende seu horário',
            'subtitulo_banner' => 'Reserve em poucos cliques.',
            'sobre_nos' => 'Conte aqui a história da sua empresa.',
            'banner_1' => null, 'horario_inicio' => '08:00:00', 'horario_fim' => '18:00:00',
            'intervalo_minutos' => 30, 'dias_antecedencia' => 30,
        ];
    }

    private function horarios($config)
    {
        try {
            $hi = $config->horario_inicio ?? '08:00:00';
            $hf = $config->horario_fim ?? '18:00:00';
            if (strlen($hi) == 5) $hi .= ':00';
            if (strlen($hf) == 5) $hf .= ':00';
            $ini = \Carbon\Carbon::createFromFormat('H:i:s', $hi);
            $fim = \Carbon\Carbon::createFromFormat('H:i:s', $hf);
            $step = max(15, (int)($config->intervalo_minutos ?? 30));
            $out = [];
            while ($ini < $fim) {
                $out[] = $ini->format('H:i');
                $ini->addMinutes($step);
            }
            return $out ?: ['09:00', '10:00', '14:00', '15:00'];
        } catch (\Throwable $e) {
            return ['08:00', '09:00', '10:00', '11:00', '14:00', '15:00', '16:00', '17:00'];
        }
    }

    private function dias($config)
    {
        $out = [];
        try {
            $ini = \Carbon\Carbon::today();
            $max = min((int)($config->dias_antecedencia ?? 30), 21);
            for ($i = 0; $i < $max; $i++) {
                $d = $ini->copy()->addDays($i);
                if ($d->isSunday()) continue;
                $out[] = $d->format('Y-m-d');
            }
        } catch (\Throwable $e) {
            $out[] = date('Y-m-d');
        }
        return $out;
    }

    private function js()
    {
        return "var b=document.getElementById('menuBtn'),n=document.getElementById('mainNav');"
            ."if(b&&n){b.addEventListener('click',function(){n.classList.toggle('open');b.classList.toggle('open');});}"
            ."document.querySelectorAll('.slot').forEach(function(s){"
            ."s.addEventListener('click',function(){document.querySelectorAll('.slot').forEach(function(x){x.classList.remove('sel')});s.classList.add('sel');});});";
    }


    public function aguardandoEmail()
    {
        $user = $this->authUser();
        if (!$user) return redirect('/agendar/login');
        if ($this->emailConfirmado($user['id'])) {
            $sid = (int) session('agendar_servico_id', 0);
            return redirect($sid > 0 ? '/agendar/servico/'.$sid : '/agendar');
        }
        $config = $this->cfg();
        $html = $this->shellStart($config, 'conta').$this->topNav($config, 'conta');
        $html .= '<main class="page anim-in"><section class="sec">';
        $html .= '<div class="sec-head"><h2>Confirme seu e-mail</h2><p>Enviamos um link de confirmação para validar seu cadastro (mesmo processo do delivery).</p></div>';
        if (session('ok')) $html .= '<div class="ok-box sm">'.htmlspecialchars(session('ok')).'</div>';
        if (session('erro')) $html .= '<div class="err">'.htmlspecialchars(session('erro')).'</div>';
        if (session('agendar_mail_erro')) {
            $html .= '<div class="err">Detalhe técnico: '.htmlspecialchars(session('agendar_mail_erro')).'</div>';
        }
        $html .= '<div class="card-soft"><p>Verifique sua caixa de entrada e a pasta de spam. Depois de confirmar o link, você poderá concluir o agendamento.</p>';
        $html .= '<form method="post" action="/agendar/reenviar-email">';
        $html .= '<input type="hidden" name="_token" value="'.htmlspecialchars(csrf_token()).'">';
        $html .= '<button type="submit" class="btn-main">Reenviar e-mail</button></form></div>';
        $html .= '<a class="btn-sec" href="/agendar">Voltar ao início</a>';
        $html .= '</section></main>'.$this->footer($config).$this->shellEnd();
        return response($html);
    }

    public function reenviarEmail()
    {
        $user = $this->authUser();
        if (!$user) return redirect('/agendar/login');
        try {
            $cliente = \App\Models\ClienteAgendamento::find($user['id']);
            if (!$cliente) return redirect('/agendar/login');
            $token = bin2hex(random_bytes(16));
            $cliente->email_token = $token;
            $cliente->email_confirmado = 0;
            $cliente->save();
            $this->enviarEmailConfirmacao($cliente, $token);
            return redirect('/agendar/aguardando-email')->with('ok', 'E-mail reenviado. Verifique a caixa de entrada e o spam.');
        } catch (\Throwable $e) {
            return redirect('/agendar/aguardando-email')->with('erro', 'Não foi possível enviar: '.$e->getMessage());
        }
    }

    public function confirmarEmail($token)
    {
        try {
            $cliente = \App\Models\ClienteAgendamento::where('email_token', $token)->first();
            if (!$cliente) {
                return redirect('/agendar/login')->with('erro', 'Link inválido ou expirado.');
            }
            $cliente->email_confirmado = 1;
            $cliente->email_token = null;
            $cliente->save();
            $this->loginSession($cliente);
            $sid = (int) session('agendar_servico_id', 0);
            $go = $sid > 0 ? '/agendar/servico/'.$sid : '/agendar';
            return redirect($go)->with('ok', 'E-mail confirmado! Pode concluir o agendamento.');
        } catch (\Throwable $e) {
            return redirect('/agendar/login')->with('erro', $e->getMessage());
        }
    }

    private function emailConfirmado($clienteId)
    {
        try {
            $c = \App\Models\ClienteAgendamento::find($clienteId);
            if (!$c) return false;
            // se coluna não existe, libera (compatibilidade)
            if (!isset($c->email_confirmado) && !array_key_exists('email_confirmado', $c->getAttributes())) {
                return true;
            }
            return (int) $c->email_confirmado === 1;
        } catch (\Throwable $e) {
            return true;
        }
    }

    private function enviarEmailConfirmacao($cliente, $token)
    {
        $link = url('/agendar/confirmar-email/'.$token);
        $to = trim($cliente->email ?? '');
        if ($to === '') {
            throw new \RuntimeException('Cliente sem e-mail cadastrado.');
        }

        $config = $this->cfg();
        $empresa = $config->nome_exibicao ?? 'Agendamento';
        $nomeCli = method_exists($cliente, 'nomeCompleto') ? $cliente->nomeCompleto() : ($cliente->nome ?? 'Cliente');

        $assunto = $config->email_confirmacao_assunto ?? 'Confirme seu cadastro';
        if (trim((string)$assunto) === '') {
            $assunto = 'Confirme seu cadastro - '.$empresa;
        }

        $corpo = $config->email_confirmacao_corpo ?? '';
        if (trim((string)$corpo) === '') {
            $corpo = "Olá {nome},\n\nObrigado por se cadastrar em {empresa}.\nPara ativar sua conta e poder agendar serviços, clique no link abaixo.";
        }

        $corpo = str_replace(
            ['{nome}', '{email}', '{empresa}', '{link}'],
            [$nomeCli, $to, $empresa, $link],
            $corpo
        );

        if (strpos($corpo, $link) === false) {
            $corpo .= "\n\n————————————————————\nClique no link abaixo para autenticar e ativar seu cadastro:\n".$link."\n————————————————————\n\nSe você não solicitou este cadastro, ignore este e-mail.";
        }

        $fromAddr = env('MAIL_FROM_ADDRESS') ?: env('MAIL_USERNAME') ?: ('noreply@'.(parse_url(url('/'), PHP_URL_HOST) ?: 'localhost'));
        $fromName = env('MAIL_FROM_NAME') ?: $empresa;

        $html = '<div style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.55;color:#0f172a;max-width:560px;margin:0 auto;">'
            .'<p style="font-size:18px;font-weight:700;margin:0 0 12px;">'.htmlspecialchars($empresa).'</p>'
            .'<div style="white-space:pre-wrap;">'.nl2br(htmlspecialchars($corpo)).'</div>'
            .'<p style="margin:24px 0;"><a href="'.htmlspecialchars($link).'" style="display:inline-block;background:#2563EB;color:#fff;text-decoration:none;font-weight:700;padding:12px 20px;border-radius:10px;">Confirmar e ativar cadastro</a></p>'
            .'<p style="font-size:12px;color:#64748B;">Se o botão não funcionar, copie e cole no navegador:<br>'.htmlspecialchars($link).'</p>'
            .'</div>';

        $erros = [];

        try {
            if (class_exists(\Illuminate\Support\Facades\Mail::class)) {
                \Illuminate\Support\Facades\Mail::send([], [], function ($message) use ($to, $assunto, $html, $corpo, $fromAddr, $fromName) {
                    $message->to($to)
                        ->subject($assunto)
                        ->from($fromAddr, $fromName)
                        ->setBody($html, 'text/html');
                    try { $message->addPart($corpo, 'text/plain'); } catch (\Throwable $e) {}
                });
                return true;
            }
        } catch (\Throwable $e) {
            $erros[] = 'Mail: '.$e->getMessage();
        }

        try {
            $boundary = md5(uniqid((string)mt_rand(), true));
            $headers = [];
            $headers[] = 'From: '.$fromName.' <'.$fromAddr.'>';
            $headers[] = 'Reply-To: '.$fromAddr;
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-Type: multipart/alternative; boundary="'.$boundary.'"';
            $headers[] = 'X-Mailer: PHP/'.phpversion();

            $body = "--{$boundary}\r\n";
            $body .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
            $body .= $corpo."\r\n";
            $body .= "--{$boundary}\r\n";
            $body .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
            $body .= $html."\r\n";
            $body .= "--{$boundary}--";

            $ok = @mail($to, '=?UTF-8?B?'.base64_encode($assunto).'?=', $body, implode("\r\n", $headers));
            if ($ok) return true;
            $erros[] = 'mail() retornou false. Configure SMTP no .env (MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_ADDRESS).';
        } catch (\Throwable $e) {
            $erros[] = 'mail(): '.$e->getMessage();
        }

        $msgErro = implode(' | ', $erros) ?: 'Falha desconhecida ao enviar e-mail.';
        session(['agendar_mail_erro' => $msgErro]);
        throw new \RuntimeException($msgErro);
    }


    private function funcionariosDoCarrinho($cart)
    {
        $idsServ = [];
        foreach ($cart as $i) $idsServ[] = (int) $i['servico_id'];
        $idsServ = array_filter(array_unique($idsServ));
        if (!count($idsServ)) return collect();
        try {
            $funcIds = \App\Models\ServicoFuncionario::whereIn('servico_id', $idsServ)
                ->pluck('funcionario_id')->unique()->values()->all();
            if (!count($funcIds)) {
                return \App\Models\Funcionario::orderBy('nome')->get();
            }
            // interseção: funcionários que fazem TODOS os serviços do carrinho
            $sets = [];
            foreach ($idsServ as $sid) {
                $sets[] = \App\Models\ServicoFuncionario::where('servico_id', $sid)->pluck('funcionario_id')->all();
            }
            $inter = $sets[0];
            for ($i = 1; $i < count($sets); $i++) {
                $inter = array_values(array_intersect($inter, $sets[$i]));
            }
            if (!count($inter)) $inter = $funcIds;
            return \App\Models\Funcionario::whereIn('id', $inter)->orderBy('nome')->get();
        } catch (\Throwable $e) {
            try { return \App\Models\Funcionario::orderBy('nome')->get(); } catch (\Throwable $e2) { return collect(); }
        }
    }

    private function horariosFuncionario($funcionarioId, $config, $data = null)
    {
        $dias = $this->dias($config);
        $data = $data ?: ($dias[0] ?? date('Y-m-d'));
        try {
            $dow = (int) \Carbon\Carbon::parse($data)->dayOfWeek; // 0 sunday
            $disp = \App\Models\FuncionarioDisponibilidade::where('funcionario_id', $funcionarioId)
                ->where('dia_semana', $dow)->where('ativo', 1)->get();
            $step = max(15, (int)($config->intervalo_minutos ?? 30));
            $slots = [];
            if (count($disp)) {
                foreach ($disp as $d) {
                    $ini = \Carbon\Carbon::parse($data.' '.substr($d->hora_inicio, 0, 8));
                    $fim = \Carbon\Carbon::parse($data.' '.substr($d->hora_fim, 0, 8));
                    while ($ini < $fim) {
                        $slots[] = $ini->format('H:i');
                        $ini->addMinutes($step);
                    }
                }
            } else {
                // fallback grade geral da config
                $slots = $this->horarios($config);
            }
            // remove ocupados
            $ocupados = \App\Models\Agendamento::where('funcionario_id', $funcionarioId)
                ->where('data', $data)->get();
            $livres = [];
            foreach ($slots as $h) {
                $ok = true;
                foreach ($ocupados as $o) {
                    $hi = substr($o->inicio, 0, 5);
                    if ($hi === $h) { $ok = false; break; }
                }
                if ($ok) $livres[] = $h;
            }
            return array_values(array_unique($livres));
        } catch (\Throwable $e) {
            return $this->horarios($config);
        }
    }

    private function css($cor)
    {
        return <<<CSS
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
:root{
  --p:{$cor};
  --p2: color-mix(in srgb, {$cor} 72%, #0f172a);
  --soft: color-mix(in srgb, {$cor} 12%, white);
  --bg:#F3F5F9;
  --text:#0B1220;
  --muted:#667085;
  --card:#fff;
  --line:#E4E8F0;
  --shadow:0 10px 32px rgba(15,23,42,.08);
  --r:20px;
}
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
html,body{margin:0;padding:0;width:100%;max-width:100%;min-height:100%;min-height:100dvh;background:var(--bg);color:var(--text);overflow-x:hidden;
font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;-webkit-font-smoothing:antialiased}
.app{width:100%;max-width:100%;margin:0;min-height:100vh;min-height:100dvh;background:var(--bg);position:relative;overflow-x:hidden}
.top{position:sticky;top:0;z-index:80;background:rgba(255,255,255,.92);backdrop-filter:blur(14px);border-bottom:1px solid var(--line)}
.top-row{display:grid;grid-template-columns:44px 1fr 44px;align-items:center;gap:8px;padding:12px 14px;padding-top:calc(12px + env(safe-area-inset-top))}
.top-spacer{width:44px;height:44px;display:block}
.logo{font-size:clamp(16px,4.5vw,20px);font-weight:800;color:var(--text);text-decoration:none;letter-spacing:-.02em;text-align:center;justify-self:center;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.menu-btn{border:0;background:var(--soft);color:var(--p);width:44px;height:44px;border-radius:14px;font-size:20px;cursor:pointer}
.nav{display:none;flex-direction:column;padding:0 12px 14px;gap:4px}
.nav.open{display:flex;animation:slideDown .25s ease}
.nav a{text-decoration:none;color:var(--text);font-weight:700;font-size:16px;padding:14px 14px;border-radius:14px}
.nav a.on,.nav a:hover{background:var(--soft);color:var(--p)}
@media(min-width:720px){
  .menu-btn{display:none}
  .nav{display:flex;flex-direction:row;align-items:center;padding:0 18px 12px;gap:6px}
  .nav a{font-size:14px;padding:10px 12px}
}
.banner{position:relative;width:100%;height:min(48vw,260px);min-height:180px;overflow:hidden}
.banner img{width:100%;height:100%;object-fit:cover;display:block}
.banner .ov{position:absolute;inset:0;background:linear-gradient(120deg,rgba(11,18,32,.75),rgba(11,18,32,.35))}
.banner .btxt{position:absolute;left:16px;right:16px;bottom:20px;color:#fff;z-index:2;text-align:center}
.banner h1{margin:0 0 6px;font-size:clamp(22px,5.5vw,32px);font-weight:800;letter-spacing:-.03em;line-height:1.15}
.banner p{margin:0;font-size:14px;opacity:.95;font-weight:500}
.page{padding-bottom:24px}
.sec{padding:18px 14px}
.sec-head{margin-bottom:16px}
.sec-head h2{margin:0 0 4px;font-size:22px;font-weight:800;letter-spacing:-.02em}
.sec-head p{margin:0;color:var(--muted);font-size:14px;font-weight:500}
.crumb{display:inline-block;margin-bottom:12px;color:var(--p);font-weight:700;text-decoration:none;font-size:14px}
.cat-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(min-width:560px){.cat-grid{grid-template-columns:1fr 1fr 1fr}}
.cat-card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:20px 16px;text-decoration:none;color:var(--text);
display:flex;flex-direction:column;gap:10px;min-height:140px;box-shadow:var(--shadow);transition:transform .18s ease,box-shadow .18s ease}
.cat-card:hover{transform:translateY(-3px);box-shadow:0 16px 36px rgba(15,23,42,.12)}
.cat-ph{width:100%;height:72px;border-radius:14px;background-size:cover;background-position:center;background-color:#EEF2FF;display:block}.cat-ico{width:48px;height:48px;border-radius:16px;background:var(--soft);color:var(--p);display:flex;align-items:center;justify-content:center;font-size:20px;font-weight:800}
.cat-name{font-weight:800;font-size:16px;line-height:1.25}
.cat-go{font-size:13px;color:var(--p);font-weight:700;margin-top:auto}
.srv-list{display:flex;flex-direction:column;gap:14px}
.srv-card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);overflow:hidden;display:grid;grid-template-columns:130px 1fr;box-shadow:var(--shadow)}
.srv-ph{background:#E8EEF7 center/cover no-repeat;min-height:130px}
.srv-bd{padding:16px;display:flex;flex-direction:column}
.srv-n{font-weight:800;font-size:16px}
.srv-pr{font-weight:800;font-size:18px;margin:8px 0}
.btn-add{background:var(--p);color:#fff;border:0;border-radius:14px;padding:13px;font-weight:800;font-size:14px;width:100%;cursor:pointer;margin-top:auto}
.muted{color:var(--muted);font-size:13px;font-weight:500}
.empty{text-align:center;color:var(--muted);padding:40px 16px;font-size:15px;line-height:1.55}
.link{color:var(--p);font-weight:800;text-decoration:none}
.cart-fab{position:fixed;left:16px;right:16px;bottom:calc(18px + env(safe-area-inset-bottom));max-width:688px;margin:0 auto;
background:linear-gradient(135deg,var(--p),var(--p2));color:#fff;text-decoration:none;border-radius:18px;padding:18px 20px;
display:flex;align-items:center;justify-content:space-between;font-weight:800;box-shadow:0 16px 40px color-mix(in srgb, var(--p) 40%, transparent);z-index:70;font-size:16px}
.cf-left{display:flex;align-items:center;gap:12px}
.cf-badge{background:#fff;color:var(--p);border-radius:999px;min-width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;font-weight:900}
.cart-list{display:flex;flex-direction:column;gap:12px}
.cart-item{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px;display:grid;grid-template-columns:1fr auto;gap:10px;box-shadow:var(--shadow)}
.ci-info{grid-column:1/-1}.qty-form{display:flex;align-items:center;gap:6px}
.qty-btn{width:42px;height:42px;border-radius:12px;border:1px solid var(--line);background:#fff;font-size:18px;font-weight:800;cursor:pointer}
.qty-btn.danger{color:#B91C1C;border-color:#FECACA;background:#FEF2F2}
.qty-num{min-width:28px;text-align:center;font-weight:800;font-size:16px}
.ci-sub{font-weight:800;font-size:16px;align-self:center}
.cart-total{display:flex;justify-content:space-between;padding:18px 2px;font-size:18px}
.cart-total strong{font-size:22px}
.btn-main{display:block;text-align:center;background:var(--p);color:#fff!important;text-decoration:none;border:0;border-radius:16px;padding:17px;font-weight:800;font-size:16px;width:100%;cursor:pointer;margin-top:12px;box-shadow:0 12px 28px color-mix(in srgb, var(--p) 30%, transparent)}
.btn-sec{display:block;text-align:center;background:#fff;color:var(--p);text-decoration:none;border:1.5px solid color-mix(in srgb, var(--p) 40%, white);border-radius:16px;padding:15px;font-weight:800;font-size:15px;width:100%;margin-top:10px}
.form label{display:block;font-weight:700;font-size:12px;margin-top:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.04em}
.form input,.form select,.form textarea{width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin:6px 0 8px;font-size:16px;background:#fff;font-family:inherit}
.form input:focus,.form select:focus,.form textarea:focus{outline:none;border-color:var(--p);box-shadow:0 0 0 4px var(--soft)}
.slots{display:flex;flex-wrap:wrap;gap:10px;margin:10px 0 12px}
.slot{border:1.5px solid var(--line);border-radius:12px;padding:12px 14px;background:#fff;font-weight:700;font-size:14px;cursor:pointer}
.slot input{display:none}.slot.sel,.slot:has(input:checked){border-color:var(--p);background:var(--soft);color:var(--p)}
.card-soft{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:18px;box-shadow:var(--shadow)}
.mb{margin-bottom:16px}.sum{margin:8px 0 0;padding-left:18px}.sum-total{margin-top:10px;font-weight:800;font-size:16px}
.sobre-txt{font-size:16px;line-height:1.7;color:#334155}
.ok-box{background:#ECFDF5;color:#047857;border-radius:20px;padding:32px 20px;text-align:center;box-shadow:var(--shadow)}
.ok-box.sm{padding:16px;margin-bottom:14px;font-weight:700}
.ok-ico{width:56px;height:56px;border-radius:50%;background:#fff;color:#059669;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:900;margin:0 auto 10px}
.err{background:#FEF2F2;color:#B91C1C;padding:14px;border-radius:14px;margin-bottom:12px;font-weight:600;font-size:14px}
.center-note{text-align:center;margin-top:18px;color:var(--muted);font-size:14px}
.account-card{display:flex;gap:14px;align-items:center;background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:18px;margin-bottom:14px;box-shadow:var(--shadow)}
.avatar{width:56px;height:56px;border-radius:18px;background:var(--p);color:#fff;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800}
.menu-list{display:flex;flex-direction:column;gap:10px}
.menu-item{display:flex;justify-content:space-between;align-items:center;background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px 18px;text-decoration:none;color:var(--text);font-weight:700;font-size:15px;box-shadow:var(--shadow)}
.menu-item.danger{color:#B91C1C}
.hist-list{display:flex;flex-direction:column;gap:12px;margin-bottom:16px}
.hist-card{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px;box-shadow:var(--shadow)}
.hist-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
.hist-meta{color:var(--muted);font-size:13px;font-weight:600}
.hist-val{font-weight:800;font-size:16px;margin:6px 0}
.func-grid{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
.func-chip{display:inline-block;padding:12px 16px;border-radius:14px;border:1.5px solid var(--line);background:#fff;text-decoration:none;color:var(--text);font-weight:700;font-size:14px}
.func-chip.on{border-color:var(--p);background:var(--soft);color:var(--p)}

.badge{font-size:11px;font-weight:800;padding:4px 10px;border-radius:999px}
.badge.ok{background:#ECFDF5;color:#047857}.badge.wait{background:#EFF6FF;color:#1D4ED8}
.footer{margin-top:16px;background:#0B1220;color:#E5E7EB;padding:12px 16px;padding-bottom:calc(12px + env(safe-area-inset-bottom));text-align:center}
.ft-line{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:6px 8px;font-size:13px;font-weight:600;color:#CBD5E1;line-height:1.3}
.ft-line strong{color:#fff;font-weight:800}
.ft-dot{opacity:.45}
.ft-copy{font-size:11px;color:#64748B;margin-top:6px}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
@keyframes pop{from{opacity:0;transform:translateY(16px) scale(.96)}to{opacity:1;transform:none}}
.anim-in{animation:fadeUp .45s ease both}
.anim-up{animation:fadeUp .5s ease both}
.anim-pop{animation:pop .4s ease both}
CSS;
    }
}
