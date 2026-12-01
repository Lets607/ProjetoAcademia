
<?php

class AlunoController {

    public function cadastrar() {

        // Recebe os dados enviados pelo frontend (decode transforma os dados json em um array PHP)
       $dados = json_decode(file_get_contents('php://input'), true);

        

        //$conteudo = file_get_contents('php://input');

        //var_dump($conteudo);

        // Verifica se os campos obrigatórios foram enviados (esses campos são de exemplo, devem ser trocados dps pelos exigidos nas tabelas do BD)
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

        // Dados recebidos e validados
        echo json_encode([
            'mensagem' => 'Dados do aluno recebidos e validados!',
            'aluno' => $dados
        ]);

    }

public function listar() {

    // Por enquanto, não temos acesso ao banco de dados.
    $alunos = [];

    echo json_encode([
        'mensagem' => 'Lista de alunos consultada!',
        'total' => count($alunos),
        'alunos' => $alunos
    ]);

}

}

?>
