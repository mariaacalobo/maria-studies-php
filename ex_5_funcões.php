<html>
<body>
<p>

<?php
// Função recursiva para calcular o fatorial de um número

function fatorial($numero){
    
    if($numero == 0) return 1;
    
    return ($numero*fatorial($numero-1));
}

echo fatorial(15);

?>
</p>
</body>
</html>