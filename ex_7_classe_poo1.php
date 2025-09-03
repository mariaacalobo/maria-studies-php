<html>
    <body>
        <p>

<?php

class equipa {

public $nome;
public $ganhos;
public $perdidos;

public function __construct($nome, $ganhos, $perdidos){
    $this->nome = $nome;
    $this->ganhos = $ganhos;
    $this->perdidos = $perdidos;

    //o constructor cria instâncias de uma classe, neste caso, a classe equipa;
    //o this refere-se ao objeto atual, ou seja, o valor de $nome à propriedade nome do objeto;
}

public function lerNome() {
    return $this->nome;
}

public function lerGanhos () {
    return $this->ganhos;
}

public function lerPerdidos () {
    return $this->perdidos;

}

public function qualidade() {
    return (($this->ganhos * 100) / ($this->ganhos + $this->perdidos));

    //este método calcula a qualidade média das equipas;
    //se a equipa tem 5 vitórias e 5 derrotas, a qualidade média é 50%;
}

public function somarVitoria() {
    $this->ganhos++;
}
public function somarDerrota() {
    $this->perdidos++;
}

}

$obj = new equipa ("Libsoa", 5, 5);
$obj2 = new equipa ("Porto", 2, 7);

//a primeira equipa é lisboa, tem cinco vitórias e cinco derrotas;
//a segunda equipa é o porto, tem duas vitórias e sete derrotas;

$obj ->somarVitoria();
$obj ->somarDerrota();

$obj2 ->somarVitoria();
$obj2 ->somarDerrota();


echo $obj->LerNome()." com ".$obj->lerGanhos()."jogos ganhos e "
.$obj->lerPerdidos(). "perdidos, tem uma qualidade média de"
.$obj->qualidade()."<br>";

echo $obj2->LerNome()." com ".$obj2->lerGanhos()."jogos ganhos e "
.$obj2->lerPerdidos(). "perdidos, tem uma qualidade média de"
.$obj2->qualidade()."<br>";



?>
        </p>
    </body>
</html>