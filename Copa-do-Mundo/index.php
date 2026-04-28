<?php
require_once __DIR__ . '/src/Controllers/SelecaoController.php';

use App\Controllers\SelecaoController;


$app = new SelecaoController();

$action = $_GET['action'] ?? '';
$id = $_GET["id"] ?? null;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if($action === 'atualizar'){
        $app->atualizarDados();
    } else {
        $app-> salvar();
    }
    
} else {
    
    switch ($action) {
        case 'novo';
        require_once __DIR__ . '/Views/create.php'; 
        break;

        case 'editar':
            $app->editar($id);
            break;

        case 'deletar':
            $app->deletar($id);
            break;
        default:
            $app->index();
            break;
        
    }
}
?>