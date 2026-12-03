
<?php

class UsuarioController {

    // Cadastrar um novo usuário
    public function cadastrar() {

        $dados = json_decode(file_get_contents('php://input'), true);

        if (!is_array($dados)) {
            http_response_code(400);

            echo json_encode([
                'sucesso' => false,
                'erro' => 'Os dados enviados são inválidos.'
            ]);

            return;
        }

        if (
            empty($dados['email']) ||
            empty($dados['senha'])
        ) {
            http_response_code(400);

            echo json_encode([
                'sucesso' => false,
                'erro' => 'E-mail e senha são obrigatórios.'
            ]);

            return;
        }

        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);

            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe um e-mail válido.'
            ]);

            return;
        }

        // A criação será implementada utilizando o Supabase Auth.
        http_response_code(501);

        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Cadastro ainda não implementado.'
        ]);
    }


    // Listar todos os usuários
    
// Listar usuários
public function listar() {

    // Identifica o tipo de usuário solicitado
    $tipo = $_GET['tipo_usuario'] ?? null;

    // Aceita apenas os tipos existentes no sistema
    if (
        $tipo !== null &&
        !in_array($tipo, ['aluno', 'administrador'], true)
    ) {
        http_response_code(400);

        echo json_encode([
            'sucesso' => false,
            'erro' => 'Tipo de usuário inválido.'
        ]);

        return;
    }

    // Implementaremos a consulta ao Supabase posteriormente.
    http_response_code(501);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Listagem ainda não implementada.',
        'tipo_usuario' => $tipo
    ]);
}



    // Consultar um usuário específico
    public function consultar($id) {

        // Implementaremos a consulta pelo UUID posteriormente.
        http_response_code(501);

        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Consulta ainda não implementada.',
            'id' => $id
        ]);
    }


    // Atualizar os dados de um usuário
    public function atualizar($id) {

        $dados = json_decode(file_get_contents('php://input'), true);

        if (!is_array($dados)) {
            http_response_code(400);

            echo json_encode([
                'sucesso' => false,
                'erro' => 'Os dados enviados são inválidos.'
            ]);

            return;
        }

        // Implementaremos a atualização posteriormente.
        http_response_code(501);

        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Atualização ainda não implementada.',
            'id' => $id
        ]);
    }


    // Excluir um usuário
    public function excluir($id) {

        // A exclusão dependerá das regras do Supabase Auth.
        http_response_code(501);

        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Exclusão ainda não implementada.',
            'id' => $id
        ]);
    }

}

?>
