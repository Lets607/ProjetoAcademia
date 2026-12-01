
<?php

class AlunoController {

    //Função para cadastrar um novo aluno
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

    //Função para listar todos os alunos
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

    //Função para consultar um aluno específico
    public function consultar($id) {

    // Por enquanto, não temos acesso ao banco de dados.
    http_response_code(200);

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Consulta de aluno realizada!',
        'id' => $id
    ]);
}


//Função para atualizar os dados do aluno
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
        'mensagem' => 'Dados do aluno recebidos para atualização!',
        'id' => $id,
        'aluno' => $dados
    ]);
}

public function excluir($id) {

    // Confirma o recebimento do ID
    http_response_code(200);

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Solicitação de exclusão do aluno recebida!',
        'id' => $id
    ]);
}

}

?>
