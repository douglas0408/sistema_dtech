<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fornecedor;
use App\Models\Cidade;
use App\Models\Cliente;

class ProviderController extends Controller
{
    public function __construct(){
        $this->middleware(function ($request, $next) {
            $value = session('user_logged');
            if(!$value){
                return redirect("/login");
            }else{
                if($value['acesso_fornecedor'] == 0){
                    return redirect("/sempermissao");
                }
            }
            return $next($request);
        });
    }

    public function index(){
        $fornecedores = Fornecedor::with('cidade')->orderBy('razao_social')->get();
        return view('fornecedores/list')
        ->with('fornecedores', $fornecedores)
        ->with('title', 'Fornecedores');
    }

    public function new(){
        $cidades = Cidade::orderBy('nome')->get();
        $estados = Cliente::estados();

        return view('fornecedores/register')
        ->with('pessoaFisicaOuJuridica', true)
        ->with('cidadeJs', true)
        ->with('cidades', $cidades)
        ->with('estados', $estados)
        ->with('title', 'Cadastrar Fornecedor');
    }

    public function save(Request $request){
        $provider = new Fornecedor();
        $this->_validate($request);

        $cidade = $request->input('cidade');
        $cidade = explode("-", $cidade);
        $cidade = $cidade[0];
        $request->merge([ 'cidade_id' => $cidade]);
        $request->merge([ 'email' => $request->email ?? '']);
        $request->merge([ 'telefone' => $request->input('telefone') ?? '']);
        $request->merge([ 'celular' => $request->input('celular') ?? '']);
        $request->merge([ 'ie_rg' => $request->input('ie_rg') ?? '']);

        $result = $provider->create($request->all());

        if($result){

            session()->flash("mensagem_sucesso", "Fornecedor cadastrado com sucesso!");
        }else{

            session()->flash('mensagem_erro', 'Erro ao cadastrar fornecedor!');
        }
        
        return redirect('/fornecedores');
    }

    public function edit($id){
        $provider = new Fornecedor(); //Model
        
        $resp = $provider
        ->with('cidade')
        ->where('id', $id)->first();  

        $cidades = Cidade::orderBy('nome')->get();
        $estados = Cliente::estados();

        return view('fornecedores/register')
        ->with('cidadeJs', true)
        ->with('pessoaFisicaOuJuridica', true)
        ->with('forn', $resp)
        ->with('cidades', $cidades)
        ->with('estados', $estados)
        ->with('title', 'Editar Fornecedor');

    }

    public function update(Request $request){
        $provider = new Fornecedor();

        $id = $request->input('id');
        $resp = $provider
        ->where('id', $id)->first(); 

        $this->_validate($request);

        $cidade = $request->input('cidade');
        $cidade = explode("-", $cidade);
        $cidade = $cidade[0];
        

        $resp->razao_social = $request->input('razao_social');
        $resp->nome_fantasia = $request->input('nome_fantasia');
        $resp->cpf_cnpj = $request->input('cpf_cnpj');
        $resp->ie_rg = $request->input('ie_rg') ?? '';

        $resp->rua = $request->input('rua');
        $resp->numero = $request->input('numero');
        $resp->bairro = $request->input('bairro');

        $resp->telefone = $request->input('telefone') ?? '';
        $resp->celular = $request->input('celular') ?? '';
        $resp->email = $request->input('email');
        $resp->cep = $request->input('cep');
        $resp->cidade_id = $cidade;

        $result = $resp->save();
        if($result){
            session()->flash('mensagem_sucesso', 'Fornecedor editado com sucesso!');
        }else{
            session()->flash('mensagem_erro', 'Erro ao editar fornecedor!');
        }
        
        return redirect('/fornecedores'); 
    }


    /**
     * Cadastro rápido (JSON) — usado no modal da compra manual
     */
    public function saveAjax(Request $request)
    {
        try {
            $this->_validate($request);

            $cidade = $request->input('cidade');
            if (is_string($cidade) && strpos($cidade, '-') !== false) {
                $cidade = explode('-', $cidade)[0];
            }
            $cidadeId = (int) $cidade;
            if ($cidadeId <= 0) {
                return response()->json(['ok' => false, 'erro' => 'Selecione a cidade'], 422);
            }

            $doc = preg_replace('/\D/', '', (string) $request->input('cpf_cnpj'));
            $docFmt = $request->input('cpf_cnpj');
            if (strlen($doc) === 11) {
                $docFmt = preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $doc);
            } elseif (strlen($doc) === 14) {
                $docFmt = preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $doc);
            }

            $forn = Fornecedor::create([
                'razao_social' => $request->input('razao_social'),
                'nome_fantasia' => $request->input('nome_fantasia') ?: $request->input('razao_social'),
                'cpf_cnpj' => $docFmt,
                'ie_rg' => $request->input('ie_rg') ?? '',
                'rua' => $request->input('rua') ?? '',
                'numero' => $request->input('numero') ?? 'S/N',
                'bairro' => $request->input('bairro') ?? '',
                'telefone' => $request->input('telefone') ?? '',
                'celular' => $request->input('celular') ?? '',
                'email' => $request->input('email') ?? '',
                'cep' => $request->input('cep') ?? '',
                'cidade_id' => $cidadeId,
            ]);

            return response()->json([
                'ok' => true,
                'fornecedor' => [
                    'id' => $forn->id,
                    'razao_social' => $forn->razao_social,
                    'cpf_cnpj' => $forn->cpf_cnpj,
                    'nome_fantasia' => $forn->nome_fantasia,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['ok' => false, 'erro' => 'Dados inválidos', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'erro' => $e->getMessage()], 500);
        }
    }

    public function find($id){
        $fornecedor = Fornecedor::
        where('id', $id)
        ->first();
        
        echo json_encode($this->insertCidade($fornecedor));
    }

    private function insertCidade($fornecedor){
        $cidade = Cidade::getId($fornecedor->cidade_id);
        $fornecedor['nome_cidade'] = $cidade->nome;
        return $fornecedor;
    }

    public function delete($id){
        try{
            $delete = Fornecedor
            ::where('id', $id)
            ->delete();
            if($delete){
                session()->flash('mensagem_sucesso', 'Registro removido!');
            }else{
                session()->flash('mensagem_erro', 'Erro!');
            }
            return redirect('/fornecedores');
        }catch(\Exception $e){
            return view('errors.sql')
            ->with('title', 'Erro ao deletar fornecedor')
            ->with('motivo', 'Não é possivel remover fornecedor, presentes em compras!');
        }
    }


    private function _validate(Request $request){
        $rules = [
            'razao_social' => 'required|max:100',
            'nome_fantasia' => 'required|max:80',
            'cpf_cnpj' => 'required',
            'rua' => 'required|max:80',
            'numero' => 'required|max:10',
            'bairro' => 'required|max:50',
            'telefone' => 'max:20',
            'celular' => 'max:20',
            'email' => $request->email != "" ? 'email|max:40' : "max:40",
            'cep' => 'required',
            'cidade' => 'required',
            'ie_rg' => 'max:20',
        ];

        $messages = [
            'razao_social.required' => 'O campo Razão social é obrigatório.',
            'razao_social.max' => '100 caracteres maximos permitidos.',
            'nome_fantasia.required' => 'O campo Nome Fantasia é obrigatório.',
            'nome_fantasia.max' => '80 caracteres maximos permitidos.',
            'cpf_cnpj.required' => 'O campo CPF/CNPJ é obrigatório.',
            'rua.required' => 'O campo Rua é obrigatório.',
            'ie_rg.max' => '20 caracteres maximos permitidos.',
            'rua.max' => '80 caracteres maximos permitidos.',
            'numero.required' => 'O campo Numero é obrigatório.',
            'cep.required' => 'O campo CEP é obrigatório.',
            'cidade.required' => 'O campo Cidade é obrigatório.',
            'numero.max' => '10 caracteres maximos permitidos.',
            'bairro.required' => 'O campo Bairro é obrigatório.',
            'bairro.max' => '50 caracteres maximos permitidos.',
            'telefone.required' => 'O campo Celular é obrigatório.',
            'telefone.max' => '20 caracteres maximos permitidos.',
            'celular.required' => 'O campo Celular 2 é obrigatório.',
            'celular.max' => '20 caracteres maximos permitidos.',

            'email.required' => 'O campo Email é obrigatório.',
            'email.max' => '40 caracteres maximos permitidos.',
            'email.email' => 'Email inválido.',


        ];
        $this->validate($request, $rules, $messages);
    }

    public function all(){
        $providers = Fornecedor::all();
        $arr = array();
        foreach($providers as $c){
            $arr[$c->id. ' - ' .$c->razao_social] = null;
                //array_push($arr, $temp);
        }
        echo json_encode($arr);
    }
}
