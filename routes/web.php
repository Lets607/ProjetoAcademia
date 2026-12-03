
<?php

require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../controllers/ProfessorController.php';
require_once __DIR__ . '/../controllers/ModalidadeController.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/ProjetoAcademia';

if (strpos($caminho, $base) === 0) {
    $caminho = substr($caminho, strlen($base));
}

$caminho = rtrim($caminho, '/');

if ($caminho === '') {
    $caminho = '/';
}

$usuarioController = new UsuarioController();
$professorController = new ProfessorController();
$modalidadeController = new ModalidadeController();


// ROTAS DE USUÁRIOS

if ($metodo === 'POST' && $caminho === '/usuarios') {
    $usuarioController->cadastrar();
}

elseif ($metodo === 'GET' && $caminho === '/usuarios') {
    $usuarioController->listar();
}

elseif ($metodo === 'GET' && preg_match('/^\/usuarios\/([0-9a-fA-F-]{36})$/', $caminho, $matches)) {
    $usuarioController->consultar($matches[1]);
}

elseif ($metodo === 'PUT' && preg_match('/^\/usuarios\/([0-9a-fA-F-]{36})$/', $caminho, $matches)) {
    $usuarioController->atualizar($matches[1]);
}

elseif ($metodo === 'DELETE' && preg_match('/^\/usuarios\/([0-9a-fA-F-]{36})$/', $caminho, $matches)) {
    $usuarioController->excluir($matches[1]);
}


// ROTAS DE PROFESSORES

elseif ($metodo === 'POST' && $caminho === '/professores') {
    $professorController->cadastrar();
}

elseif ($metodo === 'GET' && $caminho === '/professores') {
    $professorController->listar();
}

elseif ($metodo === 'GET' && preg_match('/^\/professores\/(\d+)$/', $caminho, $matches)) {
    $professorController->consultar($matches[1]);
}

elseif ($metodo === 'PUT' && preg_match('/^\/professores\/(\d+)$/', $caminho, $matches)) {
    $professorController->atualizar($matches[1]);
}

elseif ($metodo === 'DELETE' && preg_match('/^\/professores\/(\d+)$/', $caminho, $matches)) {
    $professorController->excluir($matches[1]);
}


// ROTAS DE MODALIDADES

elseif ($metodo === 'POST' && $caminho === '/modalidades') {
    $modalidadeController->cadastrar();
}

elseif ($metodo === 'GET' && $caminho === '/modalidades') {
    $modalidadeController->listar();
}

elseif ($metodo === 'GET' && preg_match('/^\/modalidades\/(\d+)$/', $caminho, $matches)) {
    $modalidadeController->consultar($matches[1]);
}

elseif ($metodo === 'PUT' && preg_match('/^\/modalidades\/(\d+)$/', $caminho, $matches)) {
    $modalidadeController->atualizar($matches[1]);
}

elseif ($metodo === 'DELETE' && preg_match('/^\/modalidades\/(\d+)$/', $caminho, $matches)) {
    $modalidadeController->excluir($matches[1]);
}


// ROTA NÃO ENCONTRADA

else {
    http_response_code(404);

    echo json_encode([
        'sucesso' => false,
        'erro' => 'Rota não encontrada.'
    ]);
}

?>
