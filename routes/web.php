
<?php

require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../controllers/ProfessorController.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/ProjetoAcademia';

if (strpos($caminho, $base) === 0) {
    $caminho = substr($caminho, strlen($base));
}

$usuarioController = new UsuarioController();
$professorController = new ProfessorController();


// Cadastrar usuário
if ($metodo === 'POST' && $caminho === '/usuarios') {
    $usuarioController->cadastrar();
}

// Listar usuários
elseif ($metodo === 'GET' && $caminho === '/usuarios') {
    $usuarioController->listar();
}

// Consultar usuário específico pelo UUID
elseif ($metodo === 'GET' && preg_match('/^\/usuarios\/([0-9a-fA-F-]{36})$/', $caminho, $matches)) {
    $usuarioController->consultar($matches[1]);
}

// Atualizar usuário
elseif ($metodo === 'PUT' && preg_match('/^\/usuarios\/([0-9a-fA-F-]{36})$/', $caminho, $matches)) {
    $usuarioController->atualizar($matches[1]);
}

// Excluir usuário
elseif ($metodo === 'DELETE' && preg_match('/^\/usuarios\/([0-9a-fA-F-]{36})$/', $caminho, $matches)) {
    $usuarioController->excluir($matches[1]);
}


// Cadastrar professor
elseif ($metodo === 'POST' && $caminho === '/professores') {
    $professorController->cadastrar();
}

// Listar professores
elseif ($metodo === 'GET' && $caminho === '/professores') {
    $professorController->listar();
}

// Consultar professor específico
elseif ($metodo === 'GET' && preg_match('/^\/professores\/(\d+)$/', $caminho, $matches)) {
    $professorController->consultar($matches[1]);
}

// Atualizar professor
elseif ($metodo === 'PUT' && preg_match('/^\/professores\/(\d+)$/', $caminho, $matches)) {
    $professorController->atualizar($matches[1]);
}

// Excluir professor
elseif ($metodo === 'DELETE' && preg_match('/^\/professores\/(\d+)$/', $caminho, $matches)) {
    $professorController->excluir($matches[1]);
}

// Rota não encontrada
else {
    http_response_code(404);

    echo json_encode([
        'sucesso' => false,
        'erro' => 'Rota não encontrada.'
    ]);
}

?>
