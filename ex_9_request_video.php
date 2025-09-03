<html>
    <head>
        <title> PHP FORM </title>
    </head>

    <body>
        <?php

        print_r($_REQUEST);

        //o método $_REQUEST é uma superglobal que contém os dados enviados pelo método GET e POST

        if(isset($_POST['submit'])) {
            echo "<p>Name: ".$_POST["name"] ."</p>";
            echo "<p>Last name: ".$_POST["last-name"] ."</p>";
        }

        ?>


        <form action="" method="POST">

        <p><input type="text" name="name" value="" placeholder="Enter your name" required></p>
        <p><input type="text" name="last-name" value="" placeholder="Enter your last name" required></p>
        <p><input type="submit" name="submit" value="Testar!"></p>

        </form>
    </body>
</html>