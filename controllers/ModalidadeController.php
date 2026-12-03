
<?php

class ModalidadeController {

    // Cadastrar modalidade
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

        // Verifica se o nome foi informado
        if (empty(trim($dados['nome'] ?? ''))) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe o nome da modalidade.'
            ]);
            return;
        }

        // Confirma o recebimento dos dados
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados da modalidade recebidos e validados!',
            'modalidade' => [
                'nome' => trim($dados['nome']),
                'descricao' => $dados['descricao'] ?? null,
                'beneficios' => $dados['beneficios'] ?? null,
                'requisitos' => $dados['requisitos'] ?? null
            ]
        ]);
    }


    // Listar modalidades
    public function listar() {

        // Lista provisória, sem conexão com o banco
        $modalidades = [];

        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Lista de modalidades consultada!',
            'total' => count($modalidades),
            'modalidades' => $modalidades
        ]);
    }


    // Consultar modalidade específica
    public function consultar($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID da modalidade inválido.'
            ]);
            return;
        }

        // Consulta provisória
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Consulta de modalidade realizada!',
            'id' => (int) $id
        ]);
    }


    // Atualizar modalidade
    public function atualizar($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID da modalidade inválido.'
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

        // Verifica se o nome foi informado
        if (empty(trim($dados['nome'] ?? ''))) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe o nome da modalidade.'
            ]);
            return;
        }

        // Confirma o recebimento dos dados
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados da modalidade recebidos para atualização!',
            'id' => (int) $id,
            'modalidade' => [
                'nome' => trim($dados['nome']),
                'descricao' => $dados['descricao'] ?? null,
                'beneficios' => $dados['beneficios'] ?? null,
                'requisitos' => $dados['requisitos'] ?? null
            ]
        ]);
    }


    // Excluir modalidade
    //Quando conectarmos o banco, precisaremos verificar se existem aulas vinculadas antes de permitir a exclusão. O PostgreSQL também impedirá a exclusão por causa do ON DELETE RESTRICT.
    public function excluir($id) {

        // Verifica se o ID é válido
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID da modalidade inválido.'
            ]);
            return;
        }

        // Confirma o recebimento da solicitação
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Solicitação de exclusão da modalidade recebida!',
            'id' => (int) $id
        ]);
    }

}

?>
