<html>
<body>
<p>

<?php

function somarDias ($dias) {
    $seguinte = time() + ($dias *24 *60 *60);
    // o dia seguinte é igual ao tempo atual mais o número de segundos num determninado dia;
    // ou seja, um dia tem 24 horas, cada hora tem 60 minutos e cada minuto tem 60 segundos;
    //o que vai acontecer é que time + aquele conta vai adicionar os segundos que faltam para o dia ou dias seguintes;

    echo "Próxima data: ".date("Y.m.d", $seguinte);
    //isto formata a data no formato ano, mês e dia;
    //o que vai aparecer é "Próxima data" mais a data formatada;
}

//time() dá-me o  atual timestamp em segundos;
//$dias o número de dias vezes as horas, os minutos e os segundos que dá 345600 segundos;
//depois time() é adicionado a esses segundos que dá um número muito grande;
//date converte esse número para uma data legível;

somarDias(4);
//a função somarDias vai receber um número de dias e vai calcular a data correspondente;

?>
</p>
</body>
</html>