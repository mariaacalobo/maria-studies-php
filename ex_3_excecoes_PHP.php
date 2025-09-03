<?php
class Newsletter {
    function registarEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)):
            throw new Exception ("Este e-mail não é válido!", 1111);
        else:
            echo "Este e-mail é valido!";
        endif;
    }
}

$newsletter = new Newsletter();
try {
$newsletter->registarEmail("email@");
} catch (Exception $e) {
    echo "Mensagem:" .$e->getMessage()."<br>";
    echo "Código:" .$e->getCode()."<br>";
    echo "Linha:" .$e->getLine()."<br>";
    echo "Ficheiro:" .$e->getFile()."<br>";
}