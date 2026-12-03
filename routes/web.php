
<?php

// Importa os controllers
require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../controllers/ProfessorController.php';
require_once __DIR__ . '/../controllers/ModalidadeController.php';
require_once __DIR__ . '/../controllers/AulaController.php';
require_once __DIR__ . '/../controllers/AgendamentoController.php';
require_once __DIR__ . '/../controllers/ConfiguracaoController.php';

// Identifica a requisição
$metodo = $_SERVER['REQUEST_METHOD'];
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove o endereço-base do projeto
$base = '/ProjetoAcademia';

if (strpos($caminho, $base) === 0) {
    $caminho = substr($caminho, strlen($base));
}

$caminho = rtrim($caminho, '/');

if ($caminho === '') {
    $caminho = '/';
}

// Instancia os controllers
$usuario = new UsuarioController();
$professor = new ProfessorController();
$modalidade = new ModalidadeController();
$aula = new AulaController();
$agendamento = new AgendamentoController();
$configuracao = new ConfiguracaoController();

// Define as rotas
$rotas = [

    // USUÁRIOS
    ['POST', '#^/usuarios$#', $usuario, 'cadastrar'],
    ['GET', '#^/usuarios$#', $usuario, 'listar'],
    ['GET', '#^/usuarios/([^/]+)$#', $usuario, 'consultar'],
    ['PUT', '#^/usuarios/([^/]+)$#', $usuario, 'atualizar'],
    ['DELETE', '#^/usuarios/([^/]+)$#', $usuario, 'excluir'],

    // PROFESSORES
    ['POST', '#^/professores$#', $professor, 'cadastrar'],
    ['GET', '#^/professores$#', $professor, 'listar'],
    ['GET', '#^/professores/([^/]+)$#', $professor, 'consultar'],
    ['PUT', '#^/professores/([^/]+)$#', $professor, 'atualizar'],
    ['DELETE', '#^/professores/([^/]+)$#', $professor, 'excluir'],

    // MODALIDADES
    ['POST', '#^/modalidades$#', $modalidade, 'cadastrar'],
    ['GET', '#^/modalidades$#', $modalidade, 'listar'],
    ['GET', '#^/modalidades/([^/]+)$#', $modalidade, 'consultar'],
    ['PUT', '#^/modalidades/([^/]+)$#', $modalidade, 'atualizar'],
    ['DELETE', '#^/modalidades/([^/]+)$#', $modalidade, 'excluir'],

    // AULAS
    ['POST', '#^/aulas$#', $aula, 'cadastrar'],
    ['GET', '#^/aulas$#', $aula, 'listar'],
    ['GET', '#^/aulas/([^/]+)$#', $aula, 'consultar'],
    ['PUT', '#^/aulas/([^/]+)$#', $aula, 'atualizar'],
    ['DELETE', '#^/aulas/([^/]+)$#', $aula, 'excluir'],

    // AGENDAMENTOS
    ['POST', '#^/agendamentos$#', $agendamento, 'cadastrar'],
    ['GET', '#^/agendamentos$#', $agendamento, 'listar'],
    ['GET', '#^/agendamentos/([^/]+)$#', $agendamento, 'consultar'],
    ['PUT', '#^/agendamentos/([^/]+)$#', $agendamento, 'atualizar'],
    ['DELETE', '#^/agendamentos/([^/]+)$#', $agendamento, 'excluir'],

    // CONFIGURAÇÕES
    ['GET', '#^/configuracoes/([^/]+)$#', $configuracao, 'consultar'],
    ['PUT', '#^/configuracoes/([^/]+)$#', $configuracao, 'atualizar']
];

// Procura a rota correspondente
foreach ($rotas as $rota) {

    [$metodoRota, $padrao, $controller, $funcao] = $rota;

    if ($metodo === $metodoRota && preg_match($padrao, $caminho, $correspondencia)) {

        if (isset($correspondencia[1])) {
            $controller->$funcao($correspondencia[1]);
        } else {
            $controller->$funcao();
        }

        exit;
    }
}

// Caso nenhuma rota seja encontrada
http_response_code(404);

echo json_encode([
    'sucesso' => false,
    'mensagem' => 'Rota não encontrada.'
]);

?>
