

<?php
use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\Exception;

        //carregar as classes

            require 'Exception.php';
            require 'PHPMailer.php';
            require 'SMTP.php';

        ?>

<html>
    <head>
        <title>PHP Email Example</title>
    </head>

    <body>
        <?php


        

        if (isset($_POST["acc"]) && $_POST["acc"] == "envioMail") {
            
            //criar o objeto

            $mail = new PHPMailer(true);

        
            //passar os parâmetros
            $mail->isSMTP();
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = "ssl";
            $mail->Host = "smtp.gmail.com";
            $mail->Port = 465;
            $mail->Username = "xxxxxx@gmail.com"; 
            $mail->Password = "xxxxxx";
            $mail->setFrom("xxxxxx@gmail.com", "Nome Remetente");

            //preencher o email com o contéudo do formulário

            $conteudo = "Nome: " . $_POST["nome"] . "<br/>";
            $conteudo .= "Apelidos: " . $_POST["apelidos"] . "<br/>";
            $conteudo .= "Email: " . $_POST["email"] . "<br/>";
            $conteudo .= "Telemóvel: " . $_POST["telemovel"] . "<br/>";
            $conteudo .= "Mensagem: " . $_POST["mensagem"] . "<br/>";
           


            $mail->MsgHTML($conteudo);
            $mail->AltBody = "Contacto desde Formulário\nxxxx."; //indicar a conta a enviar
            $mail->addAddress("xxxxx@gmail.com", "Contacto"); //enviar verificando que funciona

            if(!$mail->Send()) {
            
            echo "Erro ao enviar o email: " . $mail->ErrorInfo;
            } else {
                echo "<br>Obrigado pelo contacto, terá uma resposta o mais brevemente possível.<br/>";
            } 
            
        } else {
                
        ?>

                <!-- formulario de envio -->

                <form name ="envio" method="post" action="">

                Nome* : <input type="text" name="nome" id="nome" required><br/><br/>
                Apelidos* : <input type="text" name="apelidos" id="apelidos" required><br/><br/>
                Email* : <input type="email" name="email" id="email" required><br/><br/>
                Telemóvel* : <input type="text" name="telemovel" id="telemovel" required><br/><br/>
                Mensagem* : <textarea name="mensagem" id="mensagem" cols="60" rows="8" required>
                </textarea><br/><br/>

                <input type="hidden" name="acc" value="envioMail">
                <input type="submit" name="enviar" value="Enviar">
            </form>

            <?php
            
        }

  ?>
    </body>
</html>