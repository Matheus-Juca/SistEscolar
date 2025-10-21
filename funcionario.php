<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
require_once 'pessoa.php';
//classe herda de pessoa
    class Funcionario extends Pessoa {
        private $salario;
        private $funcao;


        
    public function __construct($nome, $idade, $funcao, $salario, $cpf) {
        // Chama o construtor da classe mãe (Pessoa)
        parent::__construct($nome, $idade, $cpf);
        $this->funcao = $funcao;
        $this->salario = $salario;
    }

        public function trabalhar(){
            echo "Estou trabalhando";
        }

        public function pedirDemissao(){
            echo "Estou me demitindo";
        }

        public function setSalario($salario){
            $this->salario = $salario;
        }

        public function getSalario(){
            return $this->salario;
        }

        public function setFuncao($fun){
            $this->funcao = $fun;
        }

        public function getFuncao(){
            return $this->funcao;
        }

    }
    ?>
</body>
</html>