<html>
<head>

<meta charset="UTF-8">
<title>Prática 27</title>
<link href="estilos.css" rel="stylesheet">
</head>
<body>
<div class="caixa0">
 <span id="logo"><img src="logo.png"></span>
</div>
<div class="caixa1">
 <h2>CALCULADORA DE NÚMEROS PRIMOS</h2>
 <br>
 <form method="post">
 <p><u>É um número primo?</u></p> <input type="number" name="num" min="0">
 <button class="botao" type="submit">Confirmar</button> <br><br>
 </form>
 <p>
 <?php
 if (isset($_POST["num"]) && $_POST["num"] !== "") {
    $n = intval($_POST["num"]);

    function primo($n) {
        if ($n < 2) return false;
        for ($x = 2; $x <= sqrt($n); $x++) {
            if ($n % $x == 0) {
                return false;
            }
        }
        return true;
    }

    if (primo($n)) {
        echo $n . ' é número primo!!!';
    } else {
        echo $n . ' não é número primo';
    }
 }
 ?>
 </p>
</div>
</body>
</html>