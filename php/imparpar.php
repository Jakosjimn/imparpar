<?php
$n1 = filter_input(INPUT_GET, "n1", FILTER_VALIDATE_FLOAT);
$n2 = filter_input(INPUT_GET, "n2", FILTER_VALIDATE_FLOAT);
$n3 = filter_input(INPUT_GET, "n3", FILTER_VALIDATE_FLOAT);

$ic = "";
$par = 0;
$impar = 0;

$var = [$n1, $n2, $n3];

if ($n1 === false || $n2 === false || $n3 === false || $n1 === null || $n2 === null || $n3 === null) {
    $ic = "Intervalo inválido";
} else {
    foreach ($var as $index => $val) {
        if ($val === false || $val === null) {
            $ic .= "Variável $index inválida.<br>";
            continue;
        }

        if ($val % 2 == 0) {
            $ic .= "Número $val é par.<br>";
            $par++;
        } else {
            $ic .= "Número $val é ímpar.<br>";
            $impar++;
        }
    }

    $ic .= "<br>Quantidade de números pares: $par<br>";
    $ic .= "Quantidade de números ímpares: $impar<br>";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paper Dolls</title>
</head>
<body>
        <h1>Números</h1>
  <ul>
    <?php echo $ic;  ?>
  </ul>
  <a href="../index.html">Voltar</a>

</body>
</html>