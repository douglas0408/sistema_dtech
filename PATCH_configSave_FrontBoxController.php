<?php
// Trecho para substituir o método configSave em app/Http/Controllers/FrontBoxController.php
// (e garantir que o create/update grava os novos campos)

    public function configSave(Request $request){
        $config = ConfigCaixa::
        where('usuario_id', get_id_user())
        ->first();

        $dataBase = [
            'finalizar' => $request->finalizar ?? '',
            'reiniciar' => $request->reiniciar ?? '',
            'editar_desconto' => $request->editar_desconto ?? '',
            'editar_acrescimo' => $request->editar_acrescimo ?? '',
            'editar_observacao' => $request->editar_observacao ?? '',
            'setar_valor_recebido' => $request->setar_valor_recebido ?? '',
            'forma_pagamento_dinheiro' => $request->forma_pagamento_dinheiro ?? '',
            'forma_pagamento_debito' => $request->forma_pagamento_debito ?? '',
            'forma_pagamento_credito' => $request->forma_pagamento_credito ?? '',
            'forma_pagamento_pix' => $request->forma_pagamento_pix ?? '',
            'setar_leitor' => $request->setar_leitor ?? '',
            'impressora_modelo' => $request->impressora_modelo ?? 80,
            'modelo_pdv' => $request->modelo_pdv ?? 0,
            'valor_recebido_automatico' => $request->valor_recebido_automatico ? true : false,
            'qz_ativo' => $request->qz_ativo ? 1 : 0,
            'impressora_nome' => $request->impressora_nome ?? '',
            'impressora_marca' => $request->impressora_marca ?? 'generica',
        ];

        if($config == null){
            $dataBase['usuario_id'] = get_id_user();
            ConfigCaixa::create($dataBase);
            session()->flash("mensagem_sucesso", "Configuração salva!");
        }else{
            foreach($dataBase as $k => $v){
                $config->$k = $v;
            }
            $config->save();
            session()->flash("mensagem_sucesso", "Configuração editada!");
        }

        return redirect()->back();
    }
