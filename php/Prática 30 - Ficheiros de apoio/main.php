<table border='0' cellpadding='4' cellspacing='2'>  
<tr>  
<td><b>ID</b></td>  
<td><b>Nome</b></td>  
<td><b>Apelido</b></td>  
<td><b>Idade</b></td>  
</tr>  

<?php
require 'abrirCnx.php'; // abre a ligação à BD

if (isset($_POST['consulta']) && $_POST['consulta'] !== '') {
    $sql = $_POST['consulta'];
    $resultado = mysqli_query($conexao, $sql);

    if ($resultado) {
        echo "<table border='1'>";
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<tr>";
            foreach ($linha as $valor) {
                echo "<td>" . htmlspecialchars($valor) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Erro na consulta: " . mysqli_error($conexao);
    }
} else {
    echo "Nenhuma consulta recebida.";
}

require 'fecharCnx.php'; // fecha a ligação à BD
?>