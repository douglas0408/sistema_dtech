<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Helpers\Menu;

/**
 * Permissões de menu por usuário.
 * Não bloqueia rotas por middleware — apenas oculta itens do menu lateral.
 */
class UsuarioPermissaoController extends Controller
{
    public function form($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            session()->flash('mensagem_erro', 'Usuário não encontrado.');
            return redirect('/usuarios');
        }

        $selecionadas = [];
        $acessoTotal = true;
        if (isset($usuario->permissoes) && $usuario->permissoes !== null && $usuario->permissoes !== '') {
            $decoded = json_decode($usuario->permissoes, true);
            if (is_array($decoded)) {
                $selecionadas = $decoded;
                $acessoTotal = false;
            }
        }

        $menuHelper = new Menu();
        $menus = $menuHelper->menusDisponiveis();

        return view('usuarios.permissoes')
            ->with('usuario', $usuario)
            ->with('menus', $menus)
            ->with('selecionadas', $selecionadas)
            ->with('acessoTotal', $acessoTotal)
            ->with('title', 'Permissões do usuário');
    }

    public function salvar(Request $request)
    {
        $usuario = Usuario::find($request->input('usuario_id'));
        if (!$usuario) {
            session()->flash('mensagem_erro', 'Usuário não encontrado.');
            return redirect('/usuarios');
        }

        // Acesso total = coluna null (mesmo comportamento dos usuários antigos)
        if ($request->input('acesso_total') == '1' || $request->input('acesso_total') === 1) {
            $usuario->permissoes = null;
            $usuario->save();
            session()->flash('mensagem_sucesso', 'Usuário com acesso total aos menus.');
            return redirect('/usuarios');
        }

        $keys = $request->input('permissoes', []);
        if (!is_array($keys)) {
            $keys = [];
        }
        // normaliza rotas
        $keys = array_values(array_unique(array_filter(array_map(function ($r) {
            $r = trim((string)$r);
            return $r;
        }, $keys))));

        $usuario->permissoes = json_encode($keys);
        $usuario->save();

        session()->flash('mensagem_sucesso', 'Permissões salvas com sucesso.');
        return redirect('/usuarios');
    }
}
