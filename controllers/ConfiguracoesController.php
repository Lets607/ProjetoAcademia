
<?php

class ConfiguracaoController {

    // Consulta as configurações de um usuário
    public function consultar($usuarioId) {

        // Verifica se o UUID foi informado
        if (!$this->validarUUID($usuarioId)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'ID do usuário inválido.'
            ]);
            return;
        }

        // Resposta provisória: futuramente consultaremos o banco
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Solicitação de consulta recebida.',
            'usuario_id' => $usuarioId
        ]);
    }


    // Atualiza as configurações de um usuário
    //Na integração real, o usuarioId deverá ser associado ao usuário autenticado, e não simplesmente confiado ao identificador enviado pela requisição.
    public function atualizar($usuarioId) {

        // Verifica o UUID
        if (!$this->validarUUID($usuarioId)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'ID do usuário inválido.'
            ]);
            return;
        }

        // Recebe os dados enviados em JSON
        $dados = json_decode(file_get_contents('php://input'), true);

        if (!is_array($dados)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Dados inválidos.'
            ]);
            return;
        }

        // Campos que podem ser atualizados
        $camposPermitidos = [
            'notificacoes_email',
            'notificacoes_push',
            'notificacoes_agendamento'
        ];

        // Verifica se pelo menos um campo foi enviado
        if (count(array_intersect(
            array_keys($dados),
            $camposPermitidos
        )) === 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'mensagem' => 'Nenhuma configuração foi informada.'
            ]);
            return;
        }

        // Valida os valores recebidos
        foreach ($dados as $campo => $valor) {

            if (!in_array($campo, $camposPermitidos, true)) {
                http_response_code(400);
                echo json_encode([
                    'sucesso' => false,
                    'mensagem' => 'Campo de configuração inválido.'
                ]);
                return;
            }

            if (!is_bool($valor)) {
                http_response_code(400);
                echo json_encode([
                    'sucesso' => false,
                    'mensagem' => "O campo $campo deve ser verdadeiro ou falso."
                ]);
                return;
            }
        }

        // Resposta provisória: futuramente atualizaremos o banco
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Solicitação de atualização recebida.',
            'usuario_id' => $usuarioId,
            'configuracoes' => $dados
        ]);
    }


    // Valida o formato de um UUID
    private function validarUUID($uuid) {

        return is_string($uuid) &&
            preg_match(
                '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
                $uuid
            );
    }
}
