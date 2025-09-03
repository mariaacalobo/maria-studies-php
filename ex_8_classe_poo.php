<html>
    <body>
        <p>
<?php

class equipa {
    public $nome;
    public $pontos;
    public $vitoria = 3;
    public $empatar = 2;
    public $derrota = 1;

    public function __construct($nome){
        $this->nome = $nome;
        $this->pontos = 0;
    }

    public function lerNome() {
        return $this->nome;
    }

    public function inserirNome($nome) {
        $this->nome = $nome;
    }

    //faz update ao nome da equipa

    public function lerPontos() {
        return $this->pontos;
    }

    public function inserirPontos($res) {
        switch ($res) {
            case "ganho":
                $this->pontos += $this->vitoria;
                break; 

                case "empatado":
                $this->pontos += $this->empatar;
                break;

                case "perdido":
                $this->pontos += $this->derrota;
                break;
        }

        //faz update dos pontos da equipa que já foram definidos antes;
    }

    public function __clone() {
        $this->vitoria = 4;
        $this->empatar = 1;
        $this->derrota = 0;
        $this->pontos = 0;
    }
    
    //quando um objeto é clonado, os pontos são reiniciados para 0 e as vitorias, empates e derrotas são alteradas para os valores definidos no clone;
    //este método é útil quando um objeto com propriedades modificadas tem objetos parecidos, mas distintos;
}

$obj = new equipa ("Lisboa");
$obj2 = clone $obj;
$obj2->inserirNome("Lisboa B");

$obj->inserirPontos("ganho");
$obj2->inserirPontos("ganho");

echo $obj->lerNome(). " tem ". $obj->lerPontos(). " pontos.<br>";
echo $obj2->lerNome(). " tem ". $obj2->lerPontos(). " pontos.<br>";
?>
        </p>
    </body>
</html>