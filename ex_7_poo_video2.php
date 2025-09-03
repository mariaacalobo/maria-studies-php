<?php

class pessoa {
    //public ou private;
    //public é acessível fora da classe;
    //private só é acessível dentro da classe;
    private $dados = array();
    //array é uma estrutura de dados que pode conter vários valores;
    //para dar a volta a isto
    function __set($nome, $valor){
        //tem dois parâmetros;
        $this->dados[$nome] = $valor;
    //o que vai fazer é guardar o valor do nome;
    }
//assim ainda não dá;

function __get($nome){
    return $this->dados[$nome];
    //o que vai fazer é devolver o valor do nome;
}

function __toString(){
    
    return "tentou imprimir um objeto";
    //quando me engano e tento imprimir um objeto, se for só echo $pessoa;
    //se for como função, aka $pessoa(); o erro é igual;
}

/*function __invoke(){
    return "tentou invocar uma função";
    
}*/
}

$pessoa = new pessoa();
$pessoa ->nome = "Pedro";
//podemos acrescentar mais informação à classe sem alterar a função;
$pessoa ->idade= 30;
echo $pessoa->idade;

//var_dump($pessoa);
//var_dump é uma função que dá-me informações sobre uma variável;
//var_dump dá-me o tipo de variável, o valor e o tamanho;

?>