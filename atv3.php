<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tempo de Trabalho</title>
</head>
<body>

<h2>Tempo Trabalhado</h2>

<form method="post">
    Data de admissão:
    <input type="date" name="admissao" required><br><br>

    Data de demissão:
    <input type="date" name="demissao" required><br><br>

    <button type="submit">Calcular</button>
</form>

<?php
if (!empty($_POST['admissao']) && !empty($_POST['demissao'])) {
    $admissao = new DateTime($_POST['admissao']);
    $demissao = new DateTime($_POST['demissao']);

    $tempo = $demissao->diff($admissao);

    echo "<p>Tempo trabalhado:</p>";
    echo "<p>{$tempo->y} anos, {$tempo->m} meses e {$tempo->d} dias</p>";
}
?>

</body>
</html>
