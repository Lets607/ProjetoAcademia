
<?php

class AulaController {

    // Cadastrar aula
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

        // Verifica os campos obrigatórios
        $campos = [
            'modalidade_id',
            'professor_id',
            'inicio',
            'fim',
            'quantidade_vagas'
        ];

        foreach ($campos as $campo) {
            if (!isset($dados[$campo]) || $dados[$campo] === '') {
                http_response_code(400);
                echo json_encode([
                    'sucesso' => false,
                    'erro' => "O campo {$campo} é obrigatório."
                ]);
                return;
            }
        }

        // Verifica se os IDs são válidos
        if (
            !filter_var($dados['modalidade_id'], FILTER_VALIDATE_INT) ||
            $dados['modalidade_id'] <= 0 ||
            !filter_var($dados['professor_id'], FILTER_VALIDATE_INT) ||
            $dados['professor_id'] <= 0
        ) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Modalidade ou professor inválido.'
            ]);
            return;
        }

        // Verifica a quantidade de vagas
        if (
            !filter_var($dados['quantidade_vagas'], FILTER_VALIDATE_INT) ||
            $dados['quantidade_vagas'] <= 0
        ) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'A quantidade de vagas deve ser maior que zero.'
            ]);
            return;
        }

        // Verifica se as datas são válidas
        try {
            $inicio = new DateTime($dados['inicio']);
            $fim = new DateTime($dados['fim']);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe datas e horários válidos.'
            ]);
            return;
        }

        // Verifica se o horário final é posterior ao inicial
        if ($fim <= $inicio) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'O horário final deve ser posterior ao inicial.'
            ]);
            return;
        }

        // Confirma o recebimento dos dados
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados da aula recebidos e validados!',
            'aula' => [
                'modalidade_id' => (int) $dados['modalidade_id'],
                'professor_id' => (int) $dados['professor_id'],
                'inicio' => $dados['inicio'],
                'fim' => $dados['fim'],
                'quantidade_vagas' => (int) $dados['quantidade_vagas'],
                'status' => 'disponivel'
            ]
        ]);
    }


    // Listar aulas
    public function listar() {

        // Lista provisória, sem conexão com o banco
        $aulas = [];

        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Lista de aulas consultada!',
            'total' => count($aulas),
            'aulas' => $aulas
        ]);
    }


    // Consultar aula específica
    public function consultar($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID da aula inválido.'
            ]);
            return;
        }

        // Consulta provisória
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Consulta de aula realizada!',
            'id' => (int) $id
        ]);
    }


    // Atualizar aula
    public function atualizar($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID da aula inválido.'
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

        // Verifica os campos obrigatórios
        $campos = [
            'modalidade_id',
            'professor_id',
            'inicio',
            'fim',
            'quantidade_vagas',
            'status'
        ];

        foreach ($campos as $campo) {
            if (!isset($dados[$campo]) || $dados[$campo] === '') {
                http_response_code(400);
                echo json_encode([
                    'sucesso' => false,
                    'erro' => "O campo {$campo} é obrigatório."
                ]);
                return;
            }
        }

        // Verifica os IDs
        if (
            !filter_var($dados['modalidade_id'], FILTER_VALIDATE_INT) ||
            $dados['modalidade_id'] <= 0 ||
            !filter_var($dados['professor_id'], FILTER_VALIDATE_INT) ||
            $dados['professor_id'] <= 0
        ) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Modalidade ou professor inválido.'
            ]);
            return;
        }

        // Verifica a quantidade de vagas
        if (
            !filter_var($dados['quantidade_vagas'], FILTER_VALIDATE_INT) ||
            $dados['quantidade_vagas'] <= 0
        ) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'A quantidade de vagas deve ser maior que zero.'
            ]);
            return;
        }

        // Verifica o status
        $statusPermitidos = [
            'disponivel',
            'cancelada',
            'encerrada'
        ];

        if (!in_array($dados['status'], $statusPermitidos, true)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Status da aula inválido.'
            ]);
            return;
        }

        // Verifica as datas
        try {
            $inicio = new DateTime($dados['inicio']);
            $fim = new DateTime($dados['fim']);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe datas e horários válidos.'
            ]);
            return;
        }

        if ($fim <= $inicio) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'O horário final deve ser posterior ao inicial.'
            ]);
            return;
        }

        // Confirma o recebimento dos dados
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados da aula recebidos para atualização!',
            'id' => (int) $id,
            'aula' => $dados
        ]);
    }


    // Excluir aula
    public function excluir($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID da aula inválido.'
            ]);
            return;
        }

        // Solicitação provisória de exclusão (uma aula está asociada à uma modalidade e a um professor, então não podemos excluir de fato)
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Solicitação de exclusão da aula recebida!',
            'id' => (int) $id
        ]);
    }

}

?>