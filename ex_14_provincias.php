<?php
$hostname = "localhost";
$username = "root";
$password = "senha";
$database = "ex_14";

$conn = mysqli_connect($hostname, $username, $password, $database);

if ($conn) {
    echo "Província: <select name='provincia' id='provincia'>";
    $sql = "SELECT * FROM provincias WHERE pais = '" . $_GET['pais'] . "'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row['id'] . "'>" . $row['provincia'] . "</option>";
            }
        } else {
            echo "<option value=''>Não foram encontrados registos</option>";
        }
    } else {
        echo "Erro ao selecionar a base de dados";
    }

    echo "</select>";
    mysqli_close($conn);
} else {
    echo "Falha na conexão";
}
?>