<html>

<head>

    <script>
        // criar o objeto AJAX para carregar ficheiros do servidor
        function getHTTPObject() {
            if (window.ActiveXObject) {
                return new ActiveXObject("Microsoft.XMLHTTP");
            } else if (window.XMLHttpRequest) {
                return new XMLHttpRequest();
            } else {
                alert("O seu navegador não suporta AJAX");
                return null;
            }
        }

        function validate() {
            let p = document.forms["pessoal"];
            let JSONObject = {};

            JSONObject.firstname = p["nome"].value;
            JSONObject.email = p["email"].value;
            JSONObject.passatempo = [];

            let checkboxes = document.getElementsByName("passatempo");
            for (let i = 0; i < checkboxes.length; i++) {
                JSONObject.passatempo.push({
                    passatempo: checkboxes[i].value,
                    marcado: checkboxes[i].checked
                });
            }

            let JSONString = JSON.stringify(JSONObject);
            runAjax(JSONString);
        }

        let request;

        function runAjax(JSONString) {
            request = getHTTPObject();
            // chamar sendData quando o ficheiro AJAX é carregado
            request.onreadystatechange = sendData;
            request.open("POST", "ex_13_json_compilador.php", true);
            request.setRequestHeader("Content-Type", "application/json");
            request.send(JSONString);
        }

        function sendData() {
            if (request.readyState == 4) {
                let JSONtext = request.responseText;
                // esta função JAVASCRIPT converte uma string em JSON
                let JSONObject = JSON.parse(JSONtext);

                let msg = "Erros: " + JSONObject.errorsNum +
                    "\n- " + JSONObject.erros[0] +
                    "\n- " + JSONObject.erros[1];

                // mostrar os dados depois de carregá-los em JSON
                alert(msg);
            }
        }
    </script>

</head>

<body>

    <form name="pessoal" action="" method="POST">

        Nome <input type="text" name="nome" /><br>
        Email <input type="text" name="email" /><br>
        Passatempo
        <input type="checkbox" name="passatempo" value="desporto">desporto</input>
        <input type="checkbox" name="passatempo" value="ler">ler</input>
        <input type="button" name="valid" value="Validar" onclick="validate()"></input>
    </form>

</body>

</html>