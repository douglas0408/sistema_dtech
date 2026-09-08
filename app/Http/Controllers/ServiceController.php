<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servico;
use App\Models\Funcionario;
use App\Models\ServicoFuncionario;
use App\Models\CategoriaServico;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $value = session('user_logged');
            if (!$value) {
                return redirect('/login');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $servicos = Servico::with('categoria')->orderBy('nome')->get();
        return view('servicos/list')
            ->with('servicos', $servicos)
            ->with('title', 'Serviços');
    }

    public function pesquisa(Request $request)
    {
        $pesquisa = $request->input('pesquisa');
        $servicos = Servico::with('categoria')
            ->where('nome', 'LIKE', "%$pesquisa%")
            ->orderBy('nome')
            ->get();
        return view('servicos/list')
            ->with('servicos', $servicos)
            ->with('title', 'Serviços');
    }

    public function new()
    {
        $categorias = CategoriaServico::all();
        if (sizeof($categorias) == 0) {
            session()->flash('mensagem_sucesso', 'Cadastre uma categoria primeiramente!');
            return redirect('/categoriasServico');
        }
        $funcionarios = Funcionario::orderBy('nome')->get();
        return view('servicos/register')
            ->with('categorias', $categorias)
            ->with('funcionarios', $funcionarios)
            ->with('funcionariosSelecionados', [])
            ->with('exigibilidades', Servico::listaExigibilidadeIss())
            ->with('title', 'Cadastrar Serviço');
    }

    public function save(Request $request)
    {
        $this->_validate($request);
        $data = $this->normalize($request);
        $result = Servico::create($data);
        if ($result) {
            $this->syncFuncionarios($result->id, $request->input('funcionarios', []));
        }
        session()->flash($result ? 'mensagem_sucesso' : 'mensagem_erro',
            $result ? 'Serviço cadastrado com sucesso!' : 'Erro ao cadastrar serviço!');
        return redirect('/servicos');
    }

    public function edit($id)
    {
        $categorias = CategoriaServico::all();
        $servico = Servico::where('id', $id)->first();
        if (!$servico) {
            session()->flash('mensagem_erro', 'Serviço não encontrado');
            return redirect('/servicos');
        }
        $funcionarios = Funcionario::orderBy('nome')->get();
        $funcIds = [];
        try {
            $funcIds = \App\Models\ServicoFuncionario::where('servico_id', $id)->pluck('funcionario_id')->toArray();
        } catch (\Throwable $e) {}
        return view('servicos/register')
            ->with('servico', $servico)
            ->with('categorias', $categorias)
            ->with('funcionarios', $funcionarios)
            ->with('funcionariosSelecionados', $funcIds)
            ->with('exigibilidades', Servico::listaExigibilidadeIss())
            ->with('title', 'Editar Serviço');
    }

    public function update(Request $request)
    {
        $servico = Servico::where('id', $request->input('id'))->first();
        if (!$servico) {
            session()->flash('mensagem_erro', 'Serviço não encontrado');
            return redirect('/servicos');
        }
        $this->_validate($request);
        $data = $this->normalize($request);
        foreach ($data as $k => $v) {
            $servico->{$k} = $v;
        }
        $result = $servico->save();
        if ($result) {
            $this->syncFuncionarios($servico->id, $request->input('funcionarios', []));
        }
        session()->flash($result ? 'mensagem_sucesso' : 'mensagem_erro',
            $result ? 'Serviço atualizado com sucesso!' : 'Erro ao atualizar serviço!');
        return redirect('/servicos');
    }

    public function delete($id)
    {
        try {
            Servico::where('id', $id)->delete();
            session()->flash('mensagem_sucesso', 'Serviço removido!');
        } catch (\Exception $e) {
            session()->flash('mensagem_erro', 'Não foi possível remover (pode estar em uso em uma OS).');
        }
        return redirect('/servicos');
    }

    private function syncFuncionarios($servicoId, $ids)
    {
        try {
            ServicoFuncionario::where('servico_id', $servicoId)->delete();
            if (!is_array($ids)) $ids = [];
            foreach ($ids as $fid) {
                $fid = (int) $fid;
                if ($fid > 0) {
                    ServicoFuncionario::create(['servico_id' => $servicoId, 'funcionario_id' => $fid]);
                }
            }
        } catch (\Throwable $e) {}
    }

    private function normalize(Request $request)
    {
        $valorRaw = trim(str_replace('R$', '', (string) $request->input('valor', '0')));
        if (strpos($valorRaw, ',') !== false) {
            $valorRaw = str_replace('.', '', $valorRaw);
            $valorRaw = str_replace(',', '.', $valorRaw);
        }
        $aliq = str_replace(',', '.', (string) $request->input('aliquota_iss', '0'));
        $comissao = str_replace(',', '.', (string) ($request->input('comissao') ?? 0));

        return [
            'nome' => $request->input('nome'),
            'unidade_cobranca' => $request->input('unidade_cobranca'),
            'categoria_id' => $request->input('categoria_id'),
            'valor' => (float) $valorRaw,
            'tempo_servico' => (int) $request->input('tempo_servico', 0),
            'comissao' => (float) $comissao,
            'codigo_lc116' => preg_replace('/\s+/', '', (string) $request->input('codigo_lc116')),
            'codigo_tributacao_municipio' => $request->input('codigo_tributacao_municipio'),
            'cnae' => preg_replace('/\D/', '', (string) $request->input('cnae')),
            'codigo_nbs' => $request->input('codigo_nbs'),
            'aliquota_iss' => (float) $aliq,
            'iss_retido' => $request->input('iss_retido') ? 1 : 0,
            'exigibilidade_iss' => (int) $request->input('exigibilidade_iss', 1),
            'discriminacao' => $request->input('discriminacao'),
        ];
    }

    private function _validate(Request $request)
    {
        $this->validate($request, [
            'nome' => 'required|max:60',
            'valor' => 'required',
            'unidade_cobranca' => 'required|max:5',
            'tempo_servico' => 'required|numeric',
            'categoria_id' => 'required',
            'codigo_lc116' => 'nullable|max:10',
            'discriminacao' => 'nullable|max:2000',
        ], [
            'nome.required' => 'Nome obrigatório.',
            'valor.required' => 'Valor obrigatório.',
            'unidade_cobranca.required' => 'Unidade obrigatória.',
            'tempo_servico.required' => 'Tempo obrigatório.',
            'categoria_id.required' => 'Categoria obrigatória.',
        ]);
    }
}
