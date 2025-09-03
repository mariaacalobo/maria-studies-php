<html>
    <head>
        <body>

    <script> 

    /*função para criar o objeto AJAX que permite a conecçãp*/$

    function getHTTPObject() {
        if(window.ActiveXObject) {
            return new ActiveXObejct("Microsoft.XMLHTTP");

        } else if(window.XMLHttpRequest) {
                return new XMLHttpRequest();
            }
            else {
                alert("O seu navegador não suporta AJAX");
                return null;
            }
        }

        function passarPHP() {
            let valor1 = 5;
            let valor = 6;

            httpObject = getHTTPObject();

            if (httpObject != null) {
                /*abrir a conexão AJAX com o PHP enviando variáveis*/

                httpObject.open("GET", "ex_13_js_soma.php?v1=" + valor1 + "&v2=" + valor2, true);

                httpObject.onreadystatechange = function() {
                    if (httpObject.readyState == 4) {

                        /*quando terminar de carregar ex_13_js_soma.php, mostra o conteúdo criado*/

                        alert

                    }
                }

                httpObject.send(null);
            }
        }

    </script>

    <a href="#" onclick="passarPHP()">Envio de teste</a>

    <!-- Este link gera o evento que chama o Ajax -->

        </body>
    </head>
</html>