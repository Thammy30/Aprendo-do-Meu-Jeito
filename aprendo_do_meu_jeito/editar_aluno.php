<?php
// Configurações do Banco de Dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aprendo_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$aluno = null;
$mensagem = "";
$erro = "";

// --- Lógica para processar a ATUALIZAÇÃO (quando o formulário é enviado) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_aluno'])) {
    $id_aluno = $_POST['id_aluno'];
    $nome_novo = htmlspecialchars($_POST['nome']);
    $email_novo = htmlspecialchars($_POST['email']);
    $estrelinhas_novas = (int)$_POST['estrelinhas'];

    $sql_update = "UPDATE alunos SET nome=?, email=?, estrelinhas=? WHERE id=?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ssii", $nome_novo, $email_novo, $estrelinhas_novas, $id_aluno); // s=string, i=integer

    if ($stmt_update->execute()) {
        $mensagem = "Dados do aluno atualizados com sucesso!";
    } else {
        $erro = "Erro ao atualizar: " . $stmt_update->error;
    }
    $stmt_update->close();

} 
// --- Lógica para CARREGAR os dados iniciais (quando a página é acessada via link) ---
if (isset($_GET['id']) || isset($id_aluno)) {
    $id_para_carregar = $_GET['id'] ?? $id_aluno;
    $sql_select = "SELECT id, nome, email, data_nascimento, estrelinhas FROM alunos WHERE id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $id_para_carregar);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    if ($result->num_rows > 0) {
        $aluno = $result->fetch_assoc();
    } else {
        $erro = "Aluno não encontrado.";
    }
    $stmt_select->close();
} else {
    $erro = "ID do aluno não especificado.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar Aluno</h1>
    <a href="visualizar_alunos.php">Voltar para a Lista</a>

    <?php if ($mensagem): ?>
        <p style="color: green;"><strong><?php echo $mensagem; ?></strong></p>
    <?php endif; ?>

    <?php if ($erro): ?>
        <p style="color: red;"><strong><?php echo $erro; ?></strong></p>
    <?php elseif ($aluno): ?>
        <form action="editar_aluno.php" method="POST">
            <!-- Campo oculto para passar o ID de volta para o PHP quando salvar -->
            <input type="hidden" name="id_aluno" value="<?php echo $aluno['id']; ?>">
            
            <div>
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?php echo $aluno['nome']; ?>" required>
            </div>
            <br>
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo $aluno['email']; ?>" required>
            </div>
            <br>
            <div>
                <label for="estrelinhas">Estrelinhas:</label>
                <!-- Campo para editar as estrelinhas -->
                <input type="number" id="estrelinhas" name="estrelinhas" value="<?php echo $aluno['estrelinhas']; ?>" min="0">
            </div>
            <br>
            <button type="submit">Salvar Alterações</button>
        </form>
    <?php endif; ?>

</body>
</html>
