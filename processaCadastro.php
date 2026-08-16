<?php

$nome = $_POST["nome1"];
$idade = $_POST["idade2"];
$profissao = $_POST["profissao3"];
$salario = $_POST["salario4"];
$experiencia = $_POST["experiencia5"];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro realizado</title>
</head>
<body>

    <h1>Cadastro realizado com sucesso!</h1>

    <p><strong>Nome:</strong> <?php echo $nome; ?></p>
    <p><strong>Idade:</strong> <?php echo $idade; ?></p>
    <p><strong>Profissão:</strong> <?php echo $profissao; ?></p>
    <p><strong>Salário pretendido:</strong> R$ <?php echo $salario; ?></p>
    <p><strong>Experiência anterior:</strong> <?php echo $experiencia; ?></p>

    <h2>Mensagem</h2>

    <p>
        Olá, <?php echo $nome; ?>!
        Sua experiência como <?php echo $profissao; ?> foi registrada.
        Agradecemos por compartilhar sua experiência:
        <?php echo $experiencia; ?>
    </p>

    <a href="cadastro.html">Voltar para o formulário</a>

</body>
</html>