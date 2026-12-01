
<?php

require_once __DIR__ . '/../controllers/AlunoController.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/sistema-franquia';

$caminho = str_replace($base, '', $caminho);

$controller = new AlunoController();

// Cadastrar aluno
if ($metodo === 'POST' && $caminho === '/alunos') {

    $controller->cadastrar();

}

// Listar alunos
elseif ($metodo === 'GET' && $caminho === '/alunos') {

    $controller->listar();

}

// Rota não encontrada
else {

    http_response_code(404);

    echo json_encode([
        'erro' => 'Rota não encontrada'
    ]);

}

?>
