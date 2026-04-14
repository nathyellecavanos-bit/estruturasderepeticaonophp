<?php

// Exercício 01
for ($i = 1; $i <= 500; $i++) {
    echo $i . "<br>";
}

echo "<hr>";

// Exercício 02
for ($i = 20; $i >= 1; $i--) {
    echo $i . "<br>";
}

echo "<hr>";

// Exercício 03
$num = 5;
for ($i = 1; $i <= 10; $i++) {
    echo $num . " x " . $i . " = " . ($num * $i) . "<br>";
}

echo "<hr>";

// Exercício 04
$soma = 0;
for ($i = 1; $i <= 100; $i++) {
    $soma += $i;
}
echo $soma . "<br>";

echo "<hr>";

// Exercício 05
$num = 5;
$fatorial = 1;
for ($i = 1; $i <= $num; $i++) {
    $fatorial *= $i;
}
echo $fatorial . "<br>";

echo "<hr>";

// Exercício 06
$opcao = "";
while ($opcao != "4") {
    echo "1 - Home<br>";
    echo "2 - Cadastro<br>";
    echo "3 - Login<br>";
    echo "4 - Sair<br>";
    $opcao = readline("");
}

echo "<hr>";

// Exercício 07
$soma = 0;
do {
    $num = readline("");
    $soma += $num;
} while ($num != 0);
echo $soma . "<br>";

echo "<hr>";

// Exercício 08
$secreto = 777;
do {
    $palpite = readline("");
    if ($palpite > $secreto) {
        echo "Menor<br>";
    } elseif ($palpite < $secreto) {
        echo "Maior<br>";
    } else {
        echo "Acertou<br>";
    }
} while ($palpite != $secreto);

?>

