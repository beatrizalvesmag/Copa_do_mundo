<?php
require_once './Models/Selecao.php';
require_once './config/Database.php';
class SelecaoController {
    private $db;
    private $selecao;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();

        $this->selecao = new Selecao($this->db);
    }

    public function index() {
        $times = $this->selecao->buscarTodos();

        require_once './Views/lista.php';
    }
    
    public function salvar() {
        //verifica se o formulário foi enviado via POST
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $dados = [
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
                'criado_em' => date('Y-m-d H:i:s'),
            ];

            //VALIDANDO
            //IMPEDIR QUE CAMPOS VAZIOS CHEGUEM NO BANCO
            if (empty($dados['nome'])|| empty($dados['grupo'])){

                header("Location: index.php?status=erro&msg=Preecha todos os campos!");
                exit;
            }
            //PERSISTÊNCIA DE DADOS: SALVAR INFORMAÇÕES NO BD E GUARDÁ_LOS MESMO QUE HAJA UM ENCERRAMENTO
            //DO PROGAMA OU DESLIGAMENTO DO SISTEMA

            //Chamar o Model para salvar dados limpos
            if($this->selecao->salvar($dados)){
                header("Location: index.php?status=sucesso&msg=Salvo com sucesso!");
                exit;
            } else {
                header("Location: index.php?status=erro&msg=Erro ao salvar");
                exit;
            }
        }
    }

    public function criar(){
        require_once '/Views/create.php';
    }

    public function editar($id){
        $time = $this->selecao->buscarPorId($id);
        if ($time) {
            require_once './Views/edit.php';
        } else {
            header("Location: index.php?status=erro&msg=Seleção não encontrado");
        }
    }

    public function atualizarDados(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'id'   => (int)$_POST['id'],
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
                'criado_em' => $_POST['criado_em'] ?? date('Y-m-d H:i:s')
            ];

            if($this->selecao->atualizarDados($dados)){
                header("Location: index.php?status=sucesso&msg=Atualizado!");
            }
        }
    }
    
    public function deletar($id) {   
        if ($this->selecao-> deletar($id)){
            header("Location: index.php?status=sucesso&msg=Excluído!");
        }
    }
}
?>