<html>
    <body>
        <p>
            <?php

            //utilizar PHP ????????????????????

            $hostname = "localhost";
            $username = "root";
            $password = "[a senha definida na instação]";
            $database = "exmysql";

            $conn = @mysqli_connect($hostname, $username, $password);
            

           if($conn){
            //selectionar a base de dados

            if(mysqli_select_db($conn, $database) === TRUE){

                //inserir registos
                $sql = "INSERT INTO tbl_exercicios(numContribuinte, nome, apelidos)
                VALUES ('999999999', 'Aluno1', 'Apelidos1'), 
                ('988888888', 'Aluno2', 'Apelidos'), 
                ('977777777', 'Aluno3', 'Apelidos3')";

                if(mysqli_query($conn, $sql)) {
                    echo "Registos inseridos com sucesso!<br><br/>";
                }

                $sql = "SELECT * FROM tbl_exercicios";
                $result = mysqli_query($conn, $sql);

                if($result){
                    // se houver registos
                    if(mysqli_num_rows($result) !== 0){
                        ?>

                        <strong>Mosrrar os dados após inserir os registos:</strong>
                        <table cellpadding="4" cellspacing="1" border="1">

                        <tr>
                            <th>Número de contribuinte</th>
                            <th>Nome</th>
                            <th>Apelidos</th>
                    </tr>

                    <?php
                    
                    while ($row=mysqli_fetch_array($result)){
                        ?>

                        <tr>
                            <td><?php echo $row['IDaluno']; ?></td>
                            <td><?php echo $row['numContribuinte']; ?></td>
                            <td><?php echo $row['nome']; ?></td>
                            <td><?php echo $row['apelidos']; ?></td>
                    </tr>

                    <?php
                    }

                    ?>

                    </table>

                    <?php


                    }
                }

                //mudar o registo com ID igual a 1

                $sql = "UPDATE tbl_exercicios SET nome = 'Nome alterado'
                WHERE IDaluno = 1";

                mysqli_query($conn, $sql);

                echo "Eu atualizei o registo 1<br />";

                //eliminar o registo 2

                $sql = "DELETE FROM tbl_exercicios WHERE IDaluno = 2";

                mysqli_query($conn, $sql);
                echo "Eu apaguei o registo 2<br />";

                $sql = "SELECT * FROM tbl_exercicios";
                $result = mysqli_query($conn, $sql);
                
                if($result){
                    //se houver registos
                    if(mysqli_num_rows($result) !== 0) {
                        ?>

                        <strong>Mostrar novamente após as mudanças feitas:</strong>
                        <table cellpadding="4" cellspacing="1" border="1">
                            <tr>
                                <th>ID</th>
                                <th>Número de contribuinte</th>
                                <th>Nome</th>
                                <th>Apelidos</th>
                            </tr>

                            <?php

                            while($row=mysqli_fetch_array($result)){
                                ?>

                                <tr>
                                    <td><?php echo $row['IDaluno']; ?></td>
                                    <td><?php echo $row['numContribuinte']; ?></td>
                                    <td><?php echo $row['nome']; ?></td>
                                    <td><?php echo $row['apelidos']; ?></td>
                                </tr>

                                <?php
                            }

                            ?>

                        </table>

                        <?php
                    } else {
                        echo "Falha ao recolher o registo <br />";
                    }

                } else {

                    echo "Falha ao recolher o registo <br />";
                }
               
           } else {
            echo "Erro: a ação não pode ser realizada.<br />";
           }
        }  else {
        echo "Falha ao conectar à base de dados.<br />";
    }

        mysqli_close($conn);



            
            ?>
        </p>
    </body>
</html>