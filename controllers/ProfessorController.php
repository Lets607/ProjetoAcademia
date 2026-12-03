<?php

class ProfessorController {

    // Cadastrar professor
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
    if (empty($dados['nome'])) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => 'Informe o nome do professor.'
        ]);
        return;
    }

    // Confirma o recebimento dos dados
    http_response_code(200);
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Dados do professor recebidos e validados!',
        'professor' => [
            'nome' => $dados['nome'],
            'status' => true
        ]
    ]);
}

    // Listar professores
    public function listar() {

    // Lista provisória, pois ainda não temos conexão com o banco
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

    // Verifica se o ID é válido
    if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => 'ID do professor inválido.'
        ]);
        return;
    }

    // Consulta provisória
    http_response_code(200);
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Consulta de professor realizada!',
        'id' => (int) $id
    ]);
}

    // Atualizar professor
public function atualizar($id) {

    // Verifica se o ID é válido
    if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => 'ID do professor inválido.'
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
    if (empty($dados['nome'])) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => 'Informe o nome do professor.'
        ]);
        return;
    }

    // Verifica se o status foi informado corretamente
    if (
        !isset($dados['status']) ||
        !is_bool($dados['status'])
    ) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => 'Informe um status válido.'
        ]);
        return;
    }

    // Confirma o recebimento dos dados
    http_response_code(200);
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Dados do professor recebidos para atualização!',
        'id' => (int) $id,
        'professor' => [
            'nome' => $dados['nome'],
            'status' => $dados['status']
        ]
    ]);
}
   

    // Excluir professor
    // Excluir professor
public function excluir($id) {

    // Verifica se o ID é válido
    if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => 'ID do professor inválido.'
        ]);
        return;
    }

    // Exclusão lógica provisória
    http_response_code(200);
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Solicitação de desativação do professor recebida!',
        'id' => (int) $id,
        'status' => false
    ]);
}
}
?>