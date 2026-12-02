<?php

class ProfessorController {

    // Cadastrar professor
    public function cadastrar() {

        // Recebe os dados enviados pelo frontend
        $dados = json_decode(file_get_contents('php://input'), true);

        // Verifica se os dados recebidos são válidos
        if (!is_array($dados)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Os dados enviados são inválidos.'
            ]);
            return;
        }

        // Verifica os campos obrigatórios
        if (
            empty($dados['nome']) ||
            empty($dados['email']) ||
            empty($dados['telefone'])
        ) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Preencha todos os campos obrigatórios.'
            ]);
            return;
        }

        // Verifica se o email tem um formato válido
        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe um email válido.'
            ]);
            return;
        }

        // Confirma o recebimento dos dados
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados do professor recebidos e validados!',
            'professor' => $dados
        ]);
    }

    // Listar professores
    public function listar() {

        // Por enquanto, não temos acesso ao banco de dados
        $professores = [];

        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Lista de professores consultada!',
            'total' => count($professores),
            'professores' => $professores
        ]);
    }

    // Consultar professor específico
    public function consultar($id) {

        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Consulta de professor realizada!',
            'id' => $id
        ]);
    }

    // Atualizar professor
    public function atualizar($id) {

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
        if (
            empty($dados['nome']) ||
            empty($dados['email']) ||
            empty($dados['telefone'])
        ) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Preencha todos os campos obrigatórios.'
            ]);
            return;
        }

        // Verifica se o email é válido
        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe um email válido.'
            ]);
            return;
        }

        // Confirma o recebimento dos novos dados
        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados do professor recebidos para atualização!',
            'id' => $id,
            'professor' => $dados
        ]);
    }

    // Excluir professor
    public function excluir($id) {

        http_response_code(200);
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Solicitação de exclusão do professor recebida!',
            'id' => $id
        ]);
    }
}
?>