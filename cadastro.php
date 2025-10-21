<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastros</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastro de funcionário</h1>

<?php
require_once 'funcionario.php';
    session_start();
    

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
       $funcionario = new Funcionario($_POST['name'], $_POST['idadeF'], $_POST['funcao'], $_POST['salario'], $_POST['cpf']);
        if (!isset($_SESSION['funcionarios'])) {
        $_SESSION['funcionarios'] = [];
    }

        $_SESSION['funcionarios'][] = $funcionario;
        header("Location: listar.php");
    exit();
    }?> 

    <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
        <label for="">Nome do funcionário</label>
        <input type="text" name="name" id="name">

        <label for="">Qual idade do funcionário</label>
        <input type="number" name="idadeF" id="idadeF">

        <label for="">Função do funcionário</label>
        <input type="text" name="funcao" id="funcao">

        <label for="">CPF do funcionário</label>
        <input type="text" name="cpf" id="cpf">

        <label for="">Salário</label>
        <input type="text" name="salario" id="salario">

        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>