<?php

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: cadastro.html");
    exit();
}

session_start();
$servername = "localhost";
$username = "root";      
$password = "";          
$dbname = "aprendo_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Falha na conexão: " . $conn->connect_error); }

$nome = htmlspecialchars($_POST['nome'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$senha_pura = $_POST['senha'] ?? '';
$data_nascimento = $_POST['data_nascimento'] ?? NULL;

if (empty($nome) || empty($email) || empty($senha_pura)) {
    die("Nome, Email e Senha são obrigatórios.");
}

$senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);

$sql = "INSERT INTO alunos (nome, email, senha, data_nascimento) VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if ($stmt === false) { die("Erro na preparação da query: " . $conn->error); }

$stmt->bind_param("ssss", $nome, $email, $senha_hash, $data_nascimento);


?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Processando Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php

if ($stmt->execute()) {
    echo "<h1>Sucesso!</h1>";
    echo "<p class='success'>Aluno <strong>$nome</strong> cadastrado com sucesso.</p>";
    echo "<a href='cadastro.html'>Cadastrar outro aluno</a>";
    echo "<p><a href='visualizar_alunos.php'>Visualizar Alunos</a></p>";
} else {
    echo "<h1>Erro ao cadastrar</h1>";
    echo "<p class='error'>Detalhes do erro: " . $stmt->error . "</p>";
    echo "<a href='cadastro.html'>Tentar novamente</a>";
}

$stmt->close();
$conn->close();
?>
</body>
</html>
