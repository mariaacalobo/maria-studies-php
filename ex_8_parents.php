<html>
    <body>
        <p>
<?php

class Animal {
    private $tamanho = " ";
    private $tipo = " ";
    
    function __construct($tamanho, $tipo) {
        $this->tamanho = $tamanho;
        $this->tipo = $tipo;
    }

    function cumprimentar() {
        echo "Olá eu sou de tamanho ". $this->tamanho. " e de tipo " .$this->tipo. "."; 
    }
}

class Peixe extends Animal {
    // pode usar e modificar os métodos da classe principal que é Animal;

    function cumprimentar(){

        parent::cumprimentar();
        //a classe peixe acaba com o método cumprimentar, mas podemos chamá-lo de voltar com o parent;
        echo " Mas eu também faço glup glup";
        //além do que estava em Animal, o parent, adicionamos esta característica específica;


    }

    //método que só tem esta classe
    
    function nadar(){
        echo "Eu estou a nadar!";
    }
    
}
class Passaro extends Animal {
    //posso usar e modificar os métodos da classe principal que é Animal;

    function cumprimentar(){
        parent::cumprimentar();
        echo " Mas eu também faço piu piu";
}

//método que só tem esta classe

function voar(){
    echo "Eu estou a voar!";
}
}

$peixe = new Peixe("grande", "herbivoro");
$passaro = new Passaro("mediano", "carnivoro");

//Peixe
$peixe->cumprimentar();
echo "<br>";
$peixe->nadar();
echo "<br><br>";

//Passaro

$passaro->cumprimentar();
echo "<br>";
$passaro->voar();
echo "<br><br>";


?>
        </p>
    </body>
</html>