<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calcular Idade</title>
</head>
<body>

<h2>Calcular Idade</h2>

<form method="post">
    Data de nascimento:
    <input type="date" name="nascimento" required><br><br>
    <button type="submit">Calcular</button>
</form>

<?php
if (!empty($_POST['nascimento'])) {
    $nascimento = new DateTime($_POST['nascimento']);
    $hoje = new DateTime();

    $idade = $hoje->diff($nascimento);

    echo "<p>A pessoa tem:</p>";
    echo "<p>{$idade->y} anos, {$idade->m} meses e {$idade->d} dias</p>";
}
?>

</body>
</html>
