<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Alunos - Aprendo do Meu Jeito</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <h1>Alunos Cadastrados</h1>
    <a href="cadastro.html">Voltar para o Cadastro</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Nascimento</th>
                <th>Estrelinhas</th>
                <th>Registro</th>
                <th>Ações</th> 
                <th>Excluir</th> 
            </tr>
        </thead>
        <tbody>
            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "aprendo_db";

            $conn = new mysqli($servername, $username, $password, $dbname);

            if ($conn->connect_error) {
                die("Falha na conexão: " . $conn->connect_error);
            }

            $sql = "SELECT id, nome, email, data_nascimento, estrelinhas, data_registro FROM alunos ORDER BY nome ASC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["id"]. "</td>";
                    echo "<td>" . $row["nome"]. "</td>";
                    echo "<td>" . $row["email"]. "</td>";
                    echo "<td>" . ($row["data_nascimento"] ? date('d/m/Y', strtotime($row["data_nascimento"])) : 'N/A') . "</td>";
                    echo "<td>" . $row["estrelinhas"]. "</td>";
                    echo "<td>" . $row["data_registro"]. "</td>";
                    echo "<td><a href='editar_aluno.php?id=" . $row["id"] . "'>Editar</a></td>";
                    echo "<td><a href='excluir_aluno.php?id=" . $row["id"] . "' onclick=\"return confirm('Tem certeza que deseja excluir este aluno?');\">Excluir</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8'>Nenhum aluno cadastrado ainda.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>

</body>
</html>
