<html>
    <body>
        <?php

        echo "Olá bem vindo/a ".$_POST["nome"]." 
        com a morada em ".$_POST["morada"]." 
        e com a idade de ".$_POST["idade"]." anos<br>";
        
        if (isset($_POST["animais"]) == "on") {
            echo "e tem animais de estimação.";
        } else {
            echo "e não tem animais de estimação.";
        }
                ?>
    </body>
</html>