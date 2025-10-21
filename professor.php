<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    require_once 'funcionario.php';
//classe professor herda funcionario que herda de pessoa
    class Professor extends Funcionario{
        private $aula;
        private $aplicarProva;

        public function darAula(){

        }
        
        public function setAula($au){
            $this->aula = $au;
        }

        public function getAula(){
            return $this->aula;
        }

        public function setAplicarProva($ap){
            $this->setAplicarProva = $ap;
        }

        public function getAplicarProva(){
            return $this->getAplicarProva;
        }
    }
    ?>
</body>
</html>