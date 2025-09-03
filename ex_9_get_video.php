<html>
    <head>
        <title> PHP FORM </title>
    </head>

    <body>
        <?php

        print_r($_GET);

        if(isset($_GET['submit'])) {
            echo "<p>Name: ".$_GET["name"] ."</p>";
            echo "<p>Last name: ".$_GET["last-name"] ."</p>";
        }

        //diferença entre get e post é que por get os dados ficam visíveis na barra de endereços;
        //o get não é seguro para enviar dados sensíveis;	
        //o get é mais rápido que o post;

        ?>


        <form action="" method="GET">

        <p><input type="text" name="name" value="" placeholder="Enter your name" required></p>
        <p><input type="text" name="last-name" value="" placeholder="Enter your last name" required></p>
        <p><input type="submit" name="submit" value="Testar!"></p>

        </form>
    </body>
</html>

