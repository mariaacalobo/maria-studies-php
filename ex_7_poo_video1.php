<?php

class pessoa {
    //public ou private;
    //public é acessível fora da classe;
    //private só é acessível dentro da classe;
    private $nome;
    //para dar a volta a isto
    function __set($nome, $valor){
        //tem dois parâmetros;
        $this->nome = $valor;
    }
//assim ainda não dá;

function __get($nome){
    return $this->nome;
    //o que vai fazer é devolver o valor do nome;
}
}

$pessoa = new pessoa();
$pessoa ->nome = "Pedro";
echo $pessoa->nome;

//var_dump($pessoa);
//var_dump é uma função que dá-me informações sobre uma variável;
//var_dump dá-me o tipo de variável, o valor e o tamanho;

?>