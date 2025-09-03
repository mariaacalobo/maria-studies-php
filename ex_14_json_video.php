<?php

//json_encode()
//transfere os dados de um array para um objeto JSON
//json_decode()
//transfere os dados de um objeto JSON para PHP

//$json = ["Bruno", 22, ["Azul", "Laranja"]];
//$objeto = json_encode($json);
//print $objeto;

//$conv = json_decode($objeto);
//print_r($conv);


$json = '{"nome": "Bruno", "idade": 22, "cores": ["Azul", "Laranja"]}';

$objeto = json_decode($json);
printf("Olá".$objeto->nome);



?>