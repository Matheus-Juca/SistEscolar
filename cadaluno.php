<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastros</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastro de alunos</h1>

    <?php
    require_once 'aluno.php';
    session_start();

 if ($_SERVER["REQUEST_METHOD"] == "POST") {
       $aluno = new Aluno($_POST['aname'], $_POST['idadeA'], $_POST['media']);

       if (!isset($_SESSION['alunos'])) {
        $_SESSION['alunos'] = [];}

        $_SESSION['alunos'][] = $aluno;
        header("Location: listar.php");
    exit();
    }
?>

    <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
        <label for="">Nome do aluno</label>
        <input type="text" name="aname" id="aname">
        <label for="">Qual idade do aluno</label>
        <input type="number" name="idadeA" id="idadeA">
        <label for="">Qual a média do aluno</label>
        <input type="number" name="media" id="media">
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>