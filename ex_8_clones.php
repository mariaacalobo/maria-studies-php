<html>
    <body>
        <p>
<?php

class disciplina {
    
    private $nome;
    private $Professor = null;

    function __construct($nome) {
        $this->nome = $nome;
    }

    function getNome() {
        return $this->nome;
    }

    function setProfessor(Professor $professor) {
        $this->Professor = $professor;

    }

    function getProfessor() {
        return $this->Professor;
    }
    
}

class Pessoa {

    private $nome;
    private $apelidos;

    //construtor é executado ao criar uma instância desta classe;

    function __construct($nome = " ", $apelidos = "") {
        $this->nome = $nome;
        $this->apelidos = $apelidos;
    }

    function setNome($nome) {
        return $this->nome = $nome;
    }

    function setApelidos($apelidos) {
         $this->apelidos = $apelidos;
    }

    function getNomeCompleto() {
        return $this->nome . " " . $this->apelidos;
    }

}

class Professor extends Pessoa {
    private $skype;
    
    function __construct($nome = " ", $apelidos = " ", $skype= "") {
        //chama o construtor da classe pai: Pessoa;
        parent::__construct($nome, $apelidos);
        $this->skype = $skype;
    }

    function getSkype() {
        return $this->skype;
    }

}

class Aluno extends Pessoa{
    private $skype;
    private $numeroMatricula;

    function __construct($nome= " ", $apelidos =" ", $skype= " "){
        //chama o construtor da classe pai: Pessoa;
        parent::__construct($nome, $apelidos);
        $this->skype = $skype;
    }

    function setNumeroMatricula($numeroMatricula) {
        $this->numeroMatricula = $numeroMatricula;
        
    }

    function getNumeroMatricula() {
        return $this->numeroMatricula;
    }
}

//Definir um professor

$professor1 = new Professor ("Carlos", "Teste Classes", "skype_do_carlos");

//Definir disciplinas

$disciplina1 = new disciplina("HTML");
$disciplina2 = new disciplina("PHP");
$disciplina3 = new disciplina("MYSQL");

//Atribuir professor às disciplinas

$disciplina1->setProfessor($professor1);
$disciplina2->setProfessor($professor1);

//Não é atribuído um professor à disciplina3, é um objeto do tipo professor;

$professorDisciplina = $disciplina1->getProfessor();

//Se o objeto não for nulo, existe um professor

if(!is_null($professorDisciplina)){
    echo "O professor da disciplina " . $disciplina1->getNome() . " é " . $professorDisciplina->getNomeCompleto() . "<br>";
    //Chamar o método da mesma classe professor;
    echo "O skype do professor é: " . $professorDisciplina->getSkype() . "<br>";
} else {
    echo "Ainda existe professor atribuído à disciplina " . $disciplina1->getNome() . "<br>";
}

echo "<br>";

//Fazer o mesmo para a disciplina3

$professorDisciplina = $disciplina3->getProfessor();
if(!is_null($professorDisciplina)){
    echo "O professor da disciplina " . $disciplina3->getNome() . " é " . $professorDisciplina->getNomeCompleto() . "<br>";
    //Chamar o método da mesma classe professor;
    echo "O skype do professor é: " . $professorDisciplina->getSkype() . "<br>";
} else {
    echo "Ainda não existe professor atribuído à disciplina " . $disciplina3->getNome() . "<br>";
}







?>
        </p>
    </body>
</html>