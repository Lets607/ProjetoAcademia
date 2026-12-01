
<?php

class ProfessorController {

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

        // Verifica se os campos obrigatórios foram enviados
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

        // Verifica se o email possui formato válido
        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {

            http_response_code(400);

            echo json_encode([
                'sucesso' => false,
                'erro' => 'Informe um email válido.'
            ]);

            return;
        }

        // Dados recebidos e validados
        http_response_code(200);

        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Dados do professor recebidos e validados!',
            'professor' => $dados
        ]);

    }

}
?>
