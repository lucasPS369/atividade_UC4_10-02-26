<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversão de Data e Hora</title>
</head>
<body>

<h2>Converter Data e Hora</h2>

<form method="post">
    Data e Hora:
    <input type="datetime-local" name="datahora" required><br><br>

    País:
    <select name="timezone">
        <option value="America/Sao_Paulo">Brasil</option>
        <option value="America/New_York">Estados Unidos</option>
        <option value="Europe/Lisbon">Portugal</option>
        <option value="Asia/Tokyo">Japão</option>
    </select><br><br>

    <button type="submit">Converter</button>
</form>

<?php
if (!empty($_POST['datahora'])) {
    $datahora = $_POST['datahora'];
    $timezone = $_POST['timezone'];

    $data = new DateTime($datahora, new DateTimeZone("America/Sao_Paulo"));
    $data->setTimezone(new DateTimeZone($timezone));

    echo "<p>Data e hora convertida: " . $data->format("d/m/Y H:i") . "</p>";
}
?>

</body>
</html>
