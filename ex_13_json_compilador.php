<?php

$decoded = json_decode($_GET['JSON'], true);

//tratar os dados json inserindo-os na base de dados ou comparando-os
// com algum valor, criando uma resposta num array

$json = array();
$json["errorsNum"] = 2;
$json["erros"] = Array();
$json["erros"][] = "Email inválido";
$json["erros"][] = "Bom passatempo!";

//codificar o array em JSON

$encoded = json_encode($json);

//escrever para o devolver

echo $encoded;


?>