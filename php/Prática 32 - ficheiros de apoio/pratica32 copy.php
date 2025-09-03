<html>
<head>
<meta charset="UTF-8">
<title>Prática 12</title>
<link href="estilos.css" rel="stylesheet">
</head>
<body> 
<div class="caixa0"> 
    <span id="logo"><img src="logo.png"></span>
</div>
<div class="caixa1" >

<img src="darthvader_stamp_2.png" style="width: 100%;">

<?php
$image = imagecreatefromjpeg('darthvader.jpg');
$stamp = imagecreatefrompng('logo.png');

$right = 350;
$bottom = 50;
$sx = imagesx($stamp);
$sy = imagesy($stamp);

imagecopy($image, $stamp, imagesx($image) - $sx - $right, imagesy($image) - $sy - $bottom, 0, 0, $sx, $sy);

imagepng($image, 'darthvader_stamp_2.png');
imagedestroy($image);
?>
</div>
</body>
</html>