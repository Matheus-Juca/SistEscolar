<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php 
require_once 'aluno.php';
require_once 'funcionario.php';
session_start();

// Verifica se há um aluno na sessão
$alunos = $_SESSION['alunos'] ?? [];

// Verifica se há uma lista de funcionários
$funcionarios = $_SESSION['funcionarios'] ?? [];

// Recupera funcionário


//RECP aluno 
?>


<h2>Dados do Funcionário</h2>
<?php if(is_array($funcionarios) && count($funcionarios) > 0):?>   
<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Idade</th>
            <th>Função</th>
            <th>Salário</th>
            <th>CPF</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($funcionarios as $funcionario): ?>
            <tr>
                <td><?= htmlspecialchars($funcionario->getNome())?></td>
                <td><?= htmlspecialchars($funcionario->getIdade()) ?></td>
                <td><?= htmlspecialchars($funcionario->getFuncao()) ?></td>
                <td><?= number_format($funcionario->getSalario(), 2, ',', '.') ?></td>
                <td><?= htmlspecialchars($funcionario->getCpf()) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>Nenhum funcionário cadastrado.</p>
        <?php endif; ?>
        
<h2>Dados do Aluno</h2>

    <?php if (is_array($alunos) && count($alunos) > 0): ?>
<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Idade</th>
            <th>Média</th>
        </tr>
    </thead>
    <tbody>
         <?php foreach ($alunos as $aluno): ?>
        <tr>
            <td><?= htmlspecialchars($aluno->getNome()) ?></td>
            <td><?= htmlspecialchars($aluno->getIdade()) ?></td>
            <td><?= htmlspecialchars($aluno->getNota()) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
    <p>Nenhum aluno válido cadastrado na sessão.</p>
<?php endif; ?>



<div class="content">
    <div class="texto-final">
    <p>Acima estão listados os dados cadastrados no sistema por meio dos formulários disponíveis nas páginas de cadastro de alunos e funcionários.</p>
    <p>As informações são exibidas de forma organizada para facilitar a consulta, o acompanhamento e a gestão dos registros escolares.</p>
    </div>
</div>


<form action="logout.php" method="post">
    <button class= "encerrar" type="submit">Encerrar Sessão</button>
</form>
</body>
</html>