<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    //Classe mãe

    abstract class Pessoa{
        protected $nome;
        protected $telefone;
        protected $cpf;
        protected $idade;

        public function __construct($nome, $idade, $cpf) {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->cpf = $cpf;
    }
        

        public final function exibirInformacoes(){
            echo "Nome: " . $this->$nome . "<br>";
            echo "telefone: " . $this->$telefone . "<br>";
            echo "CPF: " . $this->$cpf . "<br>";
            echo "Idade: " . $this->$idade;
        }

        public function setNome($no){
            $this->nome = $no;
        }

        public function getNome(){
            return $this->nome;
        }

        public function setTelefoneO($tel){
            $this->telefone = $tel;
        }

        public function getTelefone(){
            return $this->telefone;
        }

        public function setCpf($cpf){
            $this->cpf = $cpf;
        }

        public function getCpf(){
            return $this->cpf;
        }

        public function setIDade($ida){
            $this->idade = $ida;
        }

        public function getIdade(){
            return $this->idade;
        }
    }
    ?>
</body>
</html>