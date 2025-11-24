<?php
// Inicia a sessão PHP (necessário para manter o usuário logado)
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aprendo_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$email = $_POST['email'] ?? '';
$senha_pura = $_POST['senha'] ?? '';

if (empty($email) || empty($senha_pura)) {
    die("Email e senha são obrigatórios.");
}

// 1. Buscar o usuário pelo email
$sql = "SELECT id, nome, senha, estrelinhas FROM alunos WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // 2. Verificar se a senha fornecida corresponde ao HASH armazenado
    if (password_verify($senha_pura, $row['senha'])) {
        // Senha correta! Iniciar a sessão e redirecionar.
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['nome'];
        $_SESSION['estrelinhas'] = $row['estrelinhas'];
        
        // Redirecionar o usuário para uma página inicial (que criaremos a seguir)
        header("Location: painel_aluno.php");
        exit();
    } else {
        // Senha incorreta
        $error_message = "Senha incorreta.";
    }
} else {
    // Email não encontrado
    $error_message = "Usuário não encontrado.";
}

$stmt->close();
$conn->close();
?>

<!-- Caso o login falhe, exibe o erro com estilo -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Erro de Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Erro de Login</h1>
    <p class='error'><?php echo $error_message; ?></p>
    <a href="login.html">Tentar novamente</a>
</body>
</html>
