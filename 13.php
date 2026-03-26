<?php
$global = "Variável global";

function teste() {
    $local = "Variável local";
    echo $local . "<br>";
}

teste();
echo $global . "<br>";
// echo $local; // ERRO: variável local não acessível fora da função
?>