<?php

//criar uma imagem
$resultado = "testeImg.jpg";
$imagem = imagecreatetruecolor(500, 500);

//adicionar cores

$branco = imagecolorallocate($imagem, 255, 255, 255);
$preto = imagecolorallocate($imagem, 0, 0, 0);

//preencher o quadrado

imagefilledrectangle($imagem, 0, 0, 500, 500, $preto);

//acrescentar texto

//texto
$texto = "MASTER D";
$fonte = "OpenSans.ttf"; // Certifique-se de que o arquivo de fonte está no mesmo diretório ou forneça o caminho correto

imagettftext($imagem, 40, 0, 100, 100, $branco, $fonte, $texto);


//converter a imagem

imagejpeg($imagem, $resultado);
echo "<img src='" . $resultado . "' alt='Imagem criada' />";
