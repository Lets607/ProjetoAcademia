
<?php

class AlunoController {

    public function cadastrar() {

        // Recebe os dados enviados pelo frontend
        $dados = json_decode(file_get_contents('php://input'), true);

        // Verifica se o JSON foi recebido corretamente
        if (!is_array($dados)) {

            http_response_code(400);

            echo json_encode([
                'erro' => 'Os dados enviados são inválidos.'
            ]);

            return;
        }

        // Verifica se os campos obrigatórios foram enviados
        if (
            empty($dados['nome']) ||
            empty($dados['email']) ||
            empty($dados['telefone'])
        ) {

            http_response_code(400);

            echo json_encode([
                'erro' => 'Preencha todos os campos obrigatórios.'
            ]);

            return;
        }

        // Verifica se o e-mail possui formato válido
        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {

            http_response_code(400);

            echo json_encode([
                'erro' => 'Informe um e-mail válido.'
            ]);

            return;
        }

        // Dados recebidos e validados
            // Dados recebidos e validados
        http_response_code(200); //Informa que a requisição foi bem sucedida (trocar para 201 quando tivermos o bd)

        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados do aluno recebidos e validados!',
            'aluno' => $dados
        ]);
    }

    public function listar() {

        // Por enquanto, não temos acesso ao banco de dados.
        $alunos = [];

        http_response_code(200);
        echo json_encode([
            'mensagem' => 'Lista de alunos consultada!',
            'total' => count($alunos),
            'alunos' => $alunos
        ]);

    }

}

?>
