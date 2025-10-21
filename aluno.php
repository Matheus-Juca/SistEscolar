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
//classe aluno herda pessoa
    class Aluno extends Pessoa{
        private $nota;
        private $turma;
        private $materias;

        public function __construct($nome, $idade, $nota) {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->nota = $nota;
    }

        public function assistirAula(){
            
        }

        public function setNota($no){
            $this->nota = $no;
        }

        public function getNota(){
            return $this->nota;
        }

        public function setTurma($tur){
            $this->turma = $tur;
        }

        public function getTurma(){
            return $this->turma;
        }

        public function setMaterias($mat){
            $this->materias = $mat;
        }

        public function getMaterias(){
            return $this->materiais;
        }
    }
    ?>
</body>
</html>