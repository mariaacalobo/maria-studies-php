<html>

<head>

    <meta charset="UTF-8">

    <script>
        function getHTTPObject() {
            if (window.ActiveXObject) {
                return new ActiveXObject("Microsoft.XMLHTTP");
            } else if (window.XMLHttpRequest) {
                return new XMLHttpRequest();
            } else {
                alert("Não suportado");
                return null;
            }
        }

        function devolverProvincias() {
            let pais = document.getElementbyId("pais").value;
            httpObject = getHTTPObject();
            if (httpObject != null) {
                httpObject.open("GET", "ex_14_provincias.php?pais=" + pais, true);
                httpObject.onreadystatechange = function() {

                    if (httpObject.readyState == 4) {
                        document.getElementById("provincias").innerHTML = httpObject.responseText;
                    }
                };
                httpObject.send(null);
            } else {
                alert("Erro ao criar o objeto HTTP");
            }
        }
    </script>

</head>

<body>
    <form action="" name="" method="post">
        País:<select name="pais" id="pais" onchange="devolverProvincias()">
            <option value="">Selecione um país</option>
            <option value="PT">Portugal</option>
            <option value="ES">Espanha</option>
        </select><br>

        <div id="provincias"></div>

    </form>
</body>

</html>