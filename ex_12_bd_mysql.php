<?php

class BaseDados {
    private $utilizador;
    private $host;
    private $password;
    private $bd;

    public function __construct() {
        $this->utilizador ="root";
        $this->host = "localhost";
        $this->password = "";
        $this->bd = "teste1";
    }

    public function connect() {
        
        $link = mysqli_connect($this->host, $this->utilizador, $this->password, $this->bd);
        return $link;
    }
    
}

$db = new BaseDados();
    $conn = $db->connect();

    if ($conn) {
        echo "Conexão estabelecida com sucesso!";
    } else {
        echo "Erro ao conectar à base de dados: " . mysqli_connect_error();
    }

?>

