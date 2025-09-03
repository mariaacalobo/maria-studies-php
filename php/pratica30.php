<html>

<head>
    <meta charset="UTF-8">

    <title>Calculadora HTML e PHP</title>

    <link href="estilos.css" rel="stylesheet" type="text/css">


</head>

<body>
    <div class="caixa1">

        <h2>CALCULADORA EM HTML E PHP</h2>

        <br>

        <form method="post">
            <p><u>Primeiro número:</u> <input type="number" step="any" name="num1"></p>
            <p><u>Segundo número:</u> <input type="number" step="any" name="num2"></p>


            <input type="submit" class="botao" value="+" name="opcao">
            <input type="submit" class="botao" value="-" name="opcao">
            <input type="submit" class="botao" value="*" name="opcao">
            <input type="submit" class="botao" value="/" name="opcao">

        </form>

        <?php
        if (isset($_POST['opcao']) && isset($_POST['num1']) && isset($_POST['num2'])) {
            $op = $_POST['opcao'];
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];

            switch ($op) {
                case '+':
                    $resul = $num1 + $num2;
                    break;
                case '-':
                    $resul = $num1 - $num2;
                    break;
                case '*':
                    $resul = $num1 * $num2;
                    break;
                case '/':
                    if ($num2 == 0) {
                        $resul = "Erro: divisão por zero!";
                    } else {
                        $resul = $num1 / $num2;
                    }
                    break;
            }

            echo "O resultado da operação é: $resul";
        }
        ?>
    </div>
</body>

</html>