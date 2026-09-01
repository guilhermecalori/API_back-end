<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../src/Services/BrapiService.php';
require_once __DIR__ . '/../src/Controllers/AlertController.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$alertaController = new AlertaControler($pdo);
$brapiService = new BrapiService();

if ($method === 'GET' && $path === '/api/cotacao') {
    $ticker = $_GET['ticker'] ?? 'PETR4';
    $dados = $brapiService->buscarCotacao($ticker);
    echo json_encode($dados);
    exit;

}

if ($method ==='GET' && $path === '/api/alertas') {
    $alertaController->listar();
    exit;
}

if ($method ==='POST' && $path === '/api/alertas') {
    $alertaController->criar();
    exit;
}

// Altere apenas a parte do DELETE existente para esta lógica:
// Trata o DELETE capturando o ID do final da URL (ex: /api/alertas/7)
if ($method === 'DELETE' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $partes = explode('/', trim($path, '/'));
    $id = (int) end($partes);

    if ($id > 0) {
        $controller = new AlertaControler($pdo);
        $controller->deletar($id);
        exit;
    }
}

http_response_code(404);
echo json_encode(['sucesso' => false, 'mensagem' => 'Requisição inválida']);
?>