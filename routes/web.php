
<?php

require_once __DIR__ . '/../controllers/AlunoController.php';
require_once __DIR__ . '/../controllers/ProfessorController.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/ProjetoAcademia';

if (strpos($caminho, $base) === 0) {
    $caminho = substr($caminho, strlen($base));
}

$controller = new AlunoController();
$professorController = new ProfessorController();


// Cadastrar aluno
if ($metodo === 'POST' && $caminho === '/alunos') {
    $controller->cadastrar();

}

// Listar alunos
elseif ($metodo === 'GET' && $caminho === '/alunos') {
    $controller->listar();

}

// Consultar aluno específico
elseif ($metodo === 'GET' && preg_match('/^\/alunos\/(\d+)$/', $caminho, $matches)) {
    $controller->consultar($matches[1]);
}

// Atualizar aluno
elseif ($metodo === 'PUT' && preg_match('/^\/alunos\/(\d+)$/', $caminho, $matches)) {
    $controller->atualizar($matches[1]);
}

// Excluir aluno
elseif ($metodo === 'DELETE' && preg_match('/^\/alunos\/(\d+)$/', $caminho, $matches)) {
    $controller->excluir($matches[1]);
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