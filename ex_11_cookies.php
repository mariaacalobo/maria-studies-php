<?php

if (isset ($_POST["enviar"])) {

    error_reporting(0);

    //guardar os cookies durante uma semana
    //hora atual + (7 dias * 24 horas * 60 minutos * 60 segundos)

    $prazo = time() + (7 * 24 * 60 * 60);

    setcookie("corFavorita", $_POST["corFavorita"], $prazo);
    setcookie("animalFavorito", $_POST["animalFavorito"], $prazo);
    setcookie("passatempo", $_POST["passatempo"], $prazo);

    //mostrar os valores enviados

    echo "Enviou o formulário!";
    echo "<br>";
    echo "Os dados enviados foram:";
    echo "<ul><li>A minha cor favorita é: " . $_POST["corFavorita"] . "</li>";
    echo "<li>O meu animal favorito é: " . $_POST["animalFavorito"] . "</li>";
    echo "<li>O meu passatempo favorito é: " . $_POST["passatempo"] . "</li></ul>";

} else {
    //se não for nada enviado, será mostrado o formulário

    $corFavorita = isset($_COOKIE["corFavorita"]) ? $_COOKIE["corFavorita"] : "";
    $animalFavorito = isset($_COOKIE["animalFavorito"]) ? $_COOKIE["animalFavorito"] : "";
    $passatempo = isset($_COOKIE["passatempo"]) ? $_COOKIE["passatempo"] : "";

    echo '
    <strong>Formulário</strong>
    <br/>
    <form action="" method="post">
    <table>
    <tr>
    <td>A minha cor favorita:</td>
    <td>
    <select name="corFavorita">
        <option value="laranja" '.($corFavorita == "laranja" ? "selected" : "").'>laranja</option>
        <option value="verde" '.($corFavorita == "verde" ? "selected" : "").'>verde</option>
        <option value="azul" '.($corFavorita == "azul" ? "selected" : "").'>azul</option>
        <option value="amarelo" '.($corFavorita == "amarelo" ? "selected" : "").'>amarelo</option>
        <option value="vermelho" '.($corFavorita == "vermelho" ? "selected" : "").'>vermelho</option>
    </select>
    </td>
    </tr>
    <tr>
    <td>O meu animal favorito é:</td>
    <td><input type="text" name="animalFavorito" id="animalFavorito" value="'.htmlentities($animalFavorito).'" size="20" maxlength="50"></td>
    </tr>
    <tr>
    <td>O meu passatempo favorito é:</td>
    <td><textarea name="passatempo" id="passatempo" cols="35" rows="3">'.htmlentities($passatempo).'</textarea></td>
    </tr>
    <tr>
    <td colspan="2"><input type="submit" id="enviar" name="enviar" value="Enviar dados"></td>
    </tr>
    </table>
    </form>
    ';
}

?>