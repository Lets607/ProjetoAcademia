
<?php

class AgendamentoController {

    // Cadastrar agendamento
    public function cadastrar() {

        // Recebe os dados enviados pelo frontend
        $dados = json_decode(file_get_contents('php://input'), true);

        // Verifica se os dados são válidos
        if (!is_array($dados)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Os dados enviados são inválidos.'
            ]);
            return;
        }

        // Verifica se o ID da aula foi informado
        if (
            !isset($dados['aula_id']) ||
            !filter_var($dados['aula_id'], FILTER_VALIDATE_INT) ||
            $dados['aula_id'] <= 0
        ) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe um ID de aula válido.'
            ]);
            return;
        }

        // Confirma o recebimento dos dados
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Solicitação de agendamento recebida!',
            'agendamento' => [
                'aula_id' => (int) $dados['aula_id'],
                'observacoes' => $dados['observacoes'] ?? null,
                'status' => 'confirmado'
            ]
        ]);
    }


    // Listar agendamentos
    public function listar() {

        // Lista provisória, sem conexão com o banco
        $agendamentos = [];

        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Lista de agendamentos consultada!',
            'total' => count($agendamentos),
            'agendamentos' => $agendamentos
        ]);
    }


    // Consultar agendamento específico
    public function consultar($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID do agendamento inválido.'
            ]);
            return;
        }

        // Consulta provisória
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Consulta de agendamento realizada!',
            'id' => (int) $id
        ]);
    }


    // Atualizar agendamento
    public function atualizar($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID do agendamento inválido.'
            ]);
            return;
        }

        // Recebe os dados enviados pelo frontend
        $dados = json_decode(file_get_contents('php://input'), true);

        // Verifica se os dados são válidos
        if (!is_array($dados)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Os dados enviados são inválidos.'
            ]);
            return;
        }

        // Verifica se o status é permitido
        $statusPermitidos = [
            'confirmado',
            'cancelado'
        ];

        if (
            !isset($dados['status']) ||
            !in_array($dados['status'], $statusPermitidos, true)
        ) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Status do agendamento inválido.'
            ]);
            return;
        }

        // Confirma o recebimento dos dados
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados do agendamento recebidos para atualização!',
            'id' => (int) $id,
            'status' => $dados['status']
        ]);
    }


    // Excluir agendamento
    public function excluir($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID do agendamento inválido.'
            ]);
            return;
        }

        // Confirma o recebimento da solicitação
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Solicitação de cancelamento do agendamento recebida!',
            'id' => (int) $id,
            'status' => 'cancelado'
        ]);
    }

}

?>
